<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($category, Request $request)
    {
        // Resolve category by slug or id
        if (is_numeric($category)) {
            $category = Category::where('id', $category)->first();
        } else {
            $category = Category::where('slug', $category)->first();
        }
        
        if (!$category) {
            abort(404, 'Category not found');
        }
        
        // Ensure category is active
        if (!$category->is_active) {
            abort(404);
        }

        // Log for debugging (sẽ ghi vào storage/logs/laravel.log)
        \Log::info('CategoryController@show accessed', [
            'category_id' => $category->id,
            'category_name' => $category->name,
            'url' => $request->fullUrl(),
            'user_agent' => $request->userAgent()
        ]);

        // Load children and parent relationships
        $category->load(['children' => function($query) {
            $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
        }, 'parent']);

        // Lấy tất cả category IDs cần hiển thị sản phẩm
        $categoryIds = collect([$category->id]);
        
        // Nếu là danh mục cha, lấy thêm sản phẩm từ các danh mục con
        if ($category->children->isNotEmpty()) {
            $categoryIds = $categoryIds->merge($category->children->pluck('id'));
        }
        
        // Nếu là danh mục con, chỉ lấy sản phẩm của chính nó (trừ khi có filter category_id)
        // Logic này đảm bảo danh mục con hiển thị đúng sản phẩm của nó

        $perPage = request('per_page', 12);
        $sortBy = request('sort_by', 'newest');

        $products = Product::with(['category', 'brand', 'baseImage'])
            ->whereIn('category_id', $categoryIds)
            ->where('status', true);

        // Apply category filter (for subcategories)
        if ($request->filled('category_id')) {
            $products = $products->where('category_id', $request->category_id);
        }

        // Apply brand filter
        if ($request->filled('brand_id')) {
            $products = $products->where('brand_id', $request->brand_id);
        }

        // Apply price range filter
        if ($request->filled('price_range')) {
            $priceRange = $request->price_range;
            if ($priceRange !== '') {
                if (strpos($priceRange, '+') !== false) {
                    $minPrice = (int) str_replace('+', '', $priceRange);
                    $products = $products->where('price', '>=', $minPrice);
                } else {
                    [$minPrice, $maxPrice] = explode('-', $priceRange);
                    $products = $products->whereBetween('price', [(int) $minPrice, (int) $maxPrice]);
                }
            }
        }

        // Apply quick filters
        if ($request->filled('filter')) {
            switch ($request->filter) {
                case 'sale':
                    $products = $products->whereNotNull('sale_price')->where('sale_price', '>', 0);
                    break;
                case 'featured':
                    $products = $products->where('is_featured', true);
                    break;
                case 'bestseller':
                    $products = $products->where('sold_count', '>', 0);
                    break;
            }
        }

        // Apply sorting
        switch ($sortBy) {
            case 'newest':
                $products = $products->latest();
                break;
            case 'bestseller':
                $products = $products->orderBy('sold_count', 'desc');
                break;
            case 'price_low':
                $products = $products->orderByRaw('COALESCE(sale_price, price) ASC');
                break;
            case 'price_high':
                $products = $products->orderByRaw('COALESCE(sale_price, price) DESC');
                break;
            case 'name':
                $products = $products->orderBy('name', 'asc');
                break;
            default:
                $products = $products->latest();
                break;
        }
        
        // Always add sort_order as secondary sorting to maintain admin ordering
        $products = $products->orderBy('sort_order', 'asc');

        $products = $products->paginate($perPage)->appends($request->query());

        // Lấy tất cả categories cho filter
        $categories = collect();
        
        // Nếu là danh mục cha có con, hiển thị danh mục cha và các con
        if ($category->children->isNotEmpty()) {
            $categories = $categories->push($category)->merge($category->children);
        } 
        // Nếu là danh mục con, hiển thị danh mục cha và tất cả anh em
        elseif ($category->parent) {
            $siblings = Category::where('parent_id', $category->parent_id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
            $categories = $categories->push($category->parent)->merge($siblings);
        }
        // Nếu là danh mục gốc không có con, chỉ hiển thị chính nó
        else {
            $categories = $categories->push($category);
        }

        // Lấy brands trong category này
        $brands = Brand::whereHas('products', function($query) use ($categoryIds) {
            $query->whereIn('category_id', $categoryIds)
                  ->where('status', true);
        })->where('is_active', true)->get();

        // Lấy sản phẩm gợi ý (tương tự home page)
        $suggestedProducts = Product::with(['category', 'brand', 'baseImage'])
            ->where('status', true)
            ->where(function($query) {
                $query->where('is_featured', true)
                      ->orWhereNotNull('sale_price')
                      ->orWhere('sold_count', '>', 0);
            })
            ->whereNotIn('id', $products->pluck('id')) // Loại trừ products đã hiển thị
            ->orderByRaw('RAND()')
            ->take(10)
            ->get();

        // Debug info (chỉ hiển thị khi có query parameter ?debug=1)
        if ($request->get('debug') === '1') {
            $debugInfo = [
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'parent_id' => $category->parent_id,
                    'is_active' => $category->is_active,
                    'has_children' => $category->children->count(),
                    'parent_name' => $category->parent ? $category->parent->name : null
                ],
                'category_ids_for_products' => $categoryIds->toArray(),
                'total_products_found' => $products->total(),
                'products_per_page' => $perPage,
                'current_page' => $products->currentPage(),
                'categories_for_filter' => $categories->map(function($cat) {
                    return ['id' => $cat->id, 'name' => $cat->name, 'parent_id' => $cat->parent_id ?? null];
                })->toArray(),
                'request_params' => $request->all(),
                'sql_query' => \DB::getQueryLog()
            ];
            
            return response()->json($debugInfo, 200, [], JSON_PRETTY_PRINT);
        }

        return view('categories.show', compact('category', 'categories', 'products', 'brands', 'suggestedProducts'));
    }

    public function mayBomNuoc()
    {
        $category = Category::where('name', 'LIKE', '%Máy bơm nước%')
            ->where('is_active', true)
            ->first();

        if (!$category) {
            abort(404, 'Category not found');
        }

        $products = Product::with(['category', 'brand', 'baseImage'])
            ->where('category_id', $category->id)
            ->where('status', true)
            ->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }

    public function quatCongNghiep()
    {
        $category = Category::where('name', 'LIKE', '%Quạt công nghiệp%')
            ->where('is_active', true)
            ->first();

        if (!$category) {
            abort(404, 'Category not found');
        }

        $products = Product::with(['category', 'brand', 'baseImage'])
            ->where('category_id', $category->id)
            ->where('status', true)
            ->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }

    public function quatThongGio()
    {
        $category = Category::where('name', 'LIKE', '%Quạt thông gió%')
            ->where('is_active', true)
            ->first();

        if (!$category) {
            abort(404, 'Category not found');
        }

        $products = Product::with(['category', 'brand', 'baseImage'])
            ->where('category_id', $category->id)
            ->where('status', true)
            ->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }

    public function quatDacBiet()
    {
        $category = Category::where('name', 'LIKE', '%Quạt đặc biệt%')
            ->where('is_active', true)
            ->first();

        if (!$category) {
            abort(404, 'Category not found');
        }

        $products = Product::with(['category', 'brand', 'baseImage'])
            ->where('category_id', $category->id)
            ->where('status', true)
            ->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }

    public function tamLamMat()
    {
        $category = Category::where('name', 'LIKE', '%Tấm làm mát%')
            ->where('is_active', true)
            ->first();

        if (!$category) {
            abort(404, 'Category not found');
        }

        $products = Product::with(['category', 'brand', 'baseImage'])
            ->where('category_id', $category->id)
            ->where('status', true)
            ->paginate(12);

        return view('categories.show', compact('category', 'products'));
    }
}
