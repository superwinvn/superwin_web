<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CachedHomeController extends Controller
{
    public function index()
    {
        // Lấy sản phẩm nổi bật với cache
        $featuredProducts = CacheService::remember('featured_products', function () {
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('is_featured', true)
                ->where('status', true)
                ->latest()
                ->take(8)
                ->get();
        });

        // Lấy sản phẩm bán chạy với cache
        $bestSellers = CacheService::remember('best_sellers', function () {
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->orderBy('sold_count', 'desc')
                ->take(8)
                ->get();
        });

        // Lấy sản phẩm mới với cache
        $newProducts = CacheService::remember('new_products', function () {
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->latest()
                ->take(8)
                ->get();
        });

        // Lấy sản phẩm khuyến mãi với cache
        $saleProducts = CacheService::getSaleProducts();

        // Lấy danh mục chính với cache
        $mainCategories = CacheService::getMainCategories();

        // Lấy thương hiệu với cache
        $brands = CacheService::getBrands();

        // Lấy sản phẩm theo từng category với cache
        $categoryProducts = [];
        foreach($mainCategories as $category) {
            $products = CacheService::getCategoryProducts($category->id);
            
            if($products->count() > 0) {
                $categoryProducts[$category->id] = [
                    'category' => $category,
                    'products' => $products
                ];
            }
        }

        // Lấy sản phẩm gợi ý với cache
        $suggestedProducts = CacheService::getSuggestedProducts();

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
    
    /**
     * Clear all cache
     */
    public function clearCache()
    {
        CacheService::flush();
        return response()->json(['message' => 'Cache cleared successfully']);
    }
    
    /**
     * Get cache statistics
     */
    public function cacheStats()
    {
        $stats = CacheService::getStats();
        return response()->json($stats);
    }
    
    /**
     * Warm up cache
     */
    public function warmCache()
    {
        try {
            // Warm up main categories
            CacheService::getMainCategories();
            
            // Warm up sale products
            CacheService::getSaleProducts();
            
            // Warm up brands
            CacheService::getBrands();
            
            // Warm up suggested products
            CacheService::getSuggestedProducts();
            
            return response()->json(['message' => 'Cache warmed up successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error warming cache: ' . $e->getMessage()], 500);
        }
    }
    
    /**
     * Clear product cache
     */
    public function clearProductCache()
    {
        CacheService::clearProductCache();
        return response()->json(['message' => 'Product cache cleared successfully']);
    }
    
    /**
     * Clear category cache
     */
    public function clearCategoryCache()
    {
        CacheService::clearCategoryCache();
        return response()->json(['message' => 'Category cache cleared successfully']);
    }
    
    /**
     * Clear brand cache
     */
    public function clearBrandCache()
    {
        CacheService::clearBrandCache();
        return response()->json(['message' => 'Brand cache cleared successfully']);
    }
}
