<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class SimpleCacheController extends Controller
{
    public function index()
    {
        // Lấy sản phẩm nổi bật với cache đơn giản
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

        // Lấy sản phẩm khuyến mãi với cache
        $saleProducts = \Illuminate\Support\Facades\Cache::remember('sale_products', 60 * 60, function () {
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->where('is_sale', true)
                ->orderByRaw('((price - sale_price) / price * 100) DESC')
                ->take(10)
                ->get();
        });

        // Lấy danh mục chính với cache
        $mainCategories = \Illuminate\Support\Facades\Cache::remember('main_categories', 60 * 60, function () {
            return Category::where('parent_id', null)
                ->where('is_active', true)
                ->with(['children' => function($query) {
                    $query->where('is_active', true)
                          ->orderBy('sort_order', 'asc')
                          ->orderBy('created_at', 'asc')
                          ->take(5);
                }])
                ->orderBy('sort_order', 'asc')
                ->orderBy('created_at', 'asc')
                ->take(8)
                ->get();
        });

        // Lấy thương hiệu với cache
        $brands = \Illuminate\Support\Facades\Cache::remember('brands', 60 * 60, function () {
            return Brand::withCount('products')
                ->where('is_active', 1)
                ->orderBy('sort_order', 'asc')
                ->orderBy('products_count', 'desc')
                ->take(8)
                ->get();
        });

        // Lấy sản phẩm theo từng category chính với cache
        $categoryProducts = [];
        foreach ($mainCategories as $category) {
            $products = \Illuminate\Support\Facades\Cache::remember("category_products_{$category->id}", 60 * 60, function () use ($category) {
                return Product::with(['category', 'brand', 'baseImage'])
                    ->where('status', true)
                    ->where(function($query) use ($category) {
                        $query->where('category_id', $category->id)
                              ->orWhereIn('category_id', $category->children->pluck('id'));
                    })
                    ->orderBy('sort_order', 'asc')
                    ->orderBy('created_at', 'desc')
                    ->take(10)
                    ->get();
            });
            
            if ($products->count() > 0) {
                $categoryProducts[$category->id] = [
                    'category' => $category,
                    'products' => $products
                ];
            }
        }

        // Lấy sản phẩm gợi ý với cache
        $suggestedProducts = \Illuminate\Support\Facades\Cache::remember('suggested_products', 60 * 60, function () use ($featuredProducts, $bestSellers, $saleProducts) {
            $featuredIds = $featuredProducts->pluck('id');
            $bestSellerIds = $bestSellers->pluck('id');
            $saleIds = $saleProducts->pluck('id');

            return Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->whereNotIn('id', $saleIds)
                ->where(function($query) use ($featuredIds, $bestSellerIds) {
                    $query->whereIn('id', $featuredIds)
                          ->orWhereIn('id', $bestSellerIds);
                })
                ->inRandomOrder()
                ->take(12)
                ->get();
        });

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
}
