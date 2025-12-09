<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Lấy sản phẩm nổi bật với cache
        $featuredProducts = \Illuminate\Support\Facades\Cache::remember('featured_products', 60 * 60, function () {
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('is_featured', true)
                ->where('status', true)
                ->latest()
                ->take(8)
                ->get();
        });

        // Lấy sản phẩm bán chạy với cache
        $bestSellers = \Illuminate\Support\Facades\Cache::remember('best_sellers', 60 * 60, function () {
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->orderBy('sold_count', 'desc')
                ->take(8)
                ->get();
        });

        // Lấy sản phẩm mới với cache
        $newProducts = \Illuminate\Support\Facades\Cache::remember('new_products', 60 * 60, function () {
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->latest()
                ->take(8)
                ->get();
        });

        // Lấy sản phẩm khuyến mãi cho Flash Deals với cache
        $saleProducts = \Illuminate\Support\Facades\Cache::remember('sale_products', 60 * 60, function () {
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->where('is_sale', true) // Chỉ lấy sản phẩm có is_sale = true
                // ->whereNotNull('sale_price')
                // ->where('sale_price', '>', 0)
                // ->where('sale_price', '<', DB::raw('price')) // Đảm bảo sale_price < price
                ->orderByRaw('((price - sale_price) / price * 100) DESC') // Sắp xếp theo % giảm giá cao nhất
                ->take(10)
                ->get();
        });

        // Lấy danh mục chính - sắp xếp theo sort_order và created_at
        $mainCategories = Category::where('parent_id', null)
            ->where('is_active', true)
            ->with(['children' => function($query) {
                $query->where('is_active', true)
                      ->orderBy('sort_order', 'asc')
                      ->orderBy('created_at', 'asc')
                      ->take(5);
            }])
            ->orderBy('sort_order', 'asc')    // Sắp xếp theo sort_order trước
            ->orderBy('created_at', 'asc')    // Nếu sort_order giống nhau, sắp xếp theo thời gian tạo
            ->take(8) // 8 categories for 2 rows layout
            ->get();

        // Lấy thương hiệu
        $brands = Brand::withCount('products')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'asc')
            ->orderBy('products_count', 'desc')
            ->take(8)
            ->get();

        // Lấy sản phẩm theo từng category chính (limit 15 sản phẩm mỗi category)
        $categoryProducts = [];
        foreach($mainCategories as $category) {
            $products = Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->where(function($query) use ($category) {
                    $query->where('category_id', $category->id)
                          ->orWhereIn('category_id', $category->children->pluck('id'));
                })
                ->orderByRaw("CASE WHEN sort_order = 0 THEN 999999 ELSE sort_order END ASC")
                ->orderBy('created_at', 'desc')  // Sản phẩm mới tạo lên đầu nếu cùng sort_order
                ->take(12)
                ->get();

            if($products->count() > 0) {
                $categoryProducts[$category->id] = [
                    'category' => $category,
                    'products' => $products
                ];
            }
        }

        // Lấy sản phẩm gợi ý (mix của featured và best sellers) - loại trừ sản phẩm flash sale
        $suggestedProducts = Product::with(['category', 'brand', 'baseImage'])
            ->where('status', true) // Chỉ lấy sản phẩm đang hoạt động
            ->where('is_sale', false) // Loại trừ flash sale
            ->where(function($query) {
                $query->where('is_featured', true)
                    ->orWhere('sold_count', '>', 0);
            })
            ->inRandomOrder() // Random nhanh và nhẹ hơn RAND()
            ->take(12)        // Lấy 12 sản phẩm ngẫu nhiên
            ->get();

            // Nếu chưa đủ 12, lấy thêm sản phẩm khác để bù
        if ($suggestedProducts->count() < 12) {
            $extra = Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->where('is_sale', false)
                ->whereNotIn('id', $suggestedProducts->pluck('id'))
                ->inRandomOrder()
                ->take(12 - $suggestedProducts->count())
                ->get();

            $suggestedProducts = $suggestedProducts->merge($extra);
        }

            return view('home', compact(
                'featuredProducts',
                'bestSellers',
                'newProducts',
                'saleProducts',
                'mainCategories',
                'brands',
                'categoryProducts',
                'suggestedProducts'
            ));
    }
    public function indexV2()
    {
        // Lấy sản phẩm nổi bật
        $featuredProducts = Product::with(['category', 'brand', 'baseImage'])
            ->where('is_featured', true)
            ->where('status', true)
            ->latest()
            ->take(8)
            ->get();

        // Lấy sản phẩm bán chạy
        $bestSellers = Product::with(['category', 'brand', 'baseImage'])
            ->where('status', true)
            ->orderBy('sold_count', 'desc')
            ->take(8)
            ->get();

        // Lấy sản phẩm mới
        $newProducts = Product::with(['category', 'brand', 'baseImage'])
            ->where('status', true)
            ->latest()
            ->take(8)
            ->get();

        // Lấy sản phẩm khuyến mãi cho Flash Deals - chỉ lấy sản phẩm có is_sale = true
        $saleProducts = Product::with(['category', 'brand', 'baseImage'])
            ->where('status', true)
            ->where('is_sale', true) // Chỉ lấy sản phẩm có is_sale = true
            // ->whereNotNull('sale_price')
            // ->where('sale_price', '>', 0)
            // ->where('sale_price', '<', DB::raw('price')) // Đảm bảo sale_price < price
            ->orderByRaw('((price - sale_price) / price * 100) DESC') // Sắp xếp theo % giảm giá cao nhất
            ->take(10)
            ->get();

        // Lấy danh mục chính - sắp xếp theo sort_order và created_at
        $mainCategories = Category::where('parent_id', null)
            ->where('is_active', true)
            ->with(['children' => function($query) {
                $query->where('is_active', true)
                      ->orderBy('sort_order', 'asc')
                      ->orderBy('created_at', 'asc')
                      ->take(5);
            }])
            ->orderBy('sort_order', 'asc')    // Sắp xếp theo sort_order trước
            ->orderBy('created_at', 'asc')    // Nếu sort_order giống nhau, sắp xếp theo thời gian tạo
            ->take(8) // 8 categories for 2 rows layout
            ->get();

        // Lấy thương hiệu
        $brands = Brand::withCount('products')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'asc')
            ->orderBy('products_count', 'desc')
            ->take(8)
            ->get();

        // Lấy sản phẩm theo từng category chính (limit 15 sản phẩm mỗi category)
        $categoryProducts = [];
        foreach($mainCategories as $category) {
            $products = Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->where(function($query) use ($category) {
                    $query->where('category_id', $category->id)
                          ->orWhereIn('category_id', $category->children->pluck('id'));
                })
                ->orderByRaw("CASE WHEN sort_order = 0 THEN 999999 ELSE sort_order END ASC")
                ->orderBy('created_at', 'desc')  // Sản phẩm mới tạo lên đầu nếu cùng sort_order
                ->take(12)
                ->get();

            if($products->count() > 0) {
                $categoryProducts[$category->id] = [
                    'category' => $category,
                    'products' => $products
                ];
            }
        }

        // Lấy sản phẩm gợi ý (mix của featured và best sellers) - loại trừ sản phẩm flash sale
        $suggestedProducts = Product::with(['category', 'brand', 'baseImage'])
            ->where('status', true) // Chỉ lấy sản phẩm đang hoạt động
            ->where('is_sale', false) // Loại trừ flash sale
            ->where(function($query) {
                $query->where('is_featured', true)
                    ->orWhere('sold_count', '>', 0);
            })
            ->inRandomOrder() // Random nhanh và nhẹ hơn RAND()
            ->take(12)        // Lấy 12 sản phẩm ngẫu nhiên
            ->get();

            // Nếu chưa đủ 12, lấy thêm sản phẩm khác để bù
        if ($suggestedProducts->count() < 12) {
            $extra = Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->where('is_sale', false)
                ->whereNotIn('id', $suggestedProducts->pluck('id'))
                ->inRandomOrder()
                ->take(12 - $suggestedProducts->count())
                ->get();

            $suggestedProducts = $suggestedProducts->merge($extra);
        }

            return view('home_v2', compact(
                'featuredProducts',
                'bestSellers',
                'newProducts',
                'saleProducts',
                'mainCategories',
                'brands',
                'categoryProducts',
                'suggestedProducts'
            ));
    }
}
