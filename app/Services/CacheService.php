<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class CacheService
{
    const CACHE_TTL = 3600; // 1 hour
    const CACHE_PREFIX = 'superwin_';
    
    /**
     * Get cached data or execute callback and cache result
     */
    public static function remember($key, $callback, $ttl = null)
    {
        $ttl = $ttl ?? self::CACHE_TTL;
        $fullKey = self::CACHE_PREFIX . $key;
        
        return Cache::remember($fullKey, $ttl, $callback);
    }
    
    /**
     * Clear specific cache key
     */
    public static function forget($key)
    {
        $fullKey = self::CACHE_PREFIX . $key;
        Cache::forget($fullKey);
    }
    
    /**
     * Clear all cache
     */
    public static function flush()
    {
        Cache::flush();
    }
    
    /**
     * Clear cache by pattern
     */
    public static function forgetPattern($pattern)
    {
        // For file cache, we'll clear all cache when pattern is used
        // In production, you might want to implement more sophisticated pattern matching
        Cache::flush();
    }
    
    /**
     * Get main categories with cache
     */
    public static function getMainCategories()
    {
        return self::remember('main_categories', function () {
            return Category::with(['children' => function($query) {
                $query->where('status', true)
                      ->orderBy('sort_order', 'asc')
                      ->orderBy('created_at', 'asc')
                      ->take(5);
            }])
            ->where('status', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'asc')
            ->take(8)
            ->get();
        });
    }
    
    /**
     * Get sale products with cache
     */
    public static function getSaleProducts()
    {
        return self::remember('sale_products', function () {
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->where('is_sale', true)
                ->where('sale_price', '>', 0)
                ->where('sale_price', '<', \DB::raw('price'))
                ->orderBy('sort_order', 'asc')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
        });
    }
    
    /**
     * Get brands with cache
     */
    public static function getBrands()
    {
        return self::remember('brands', function () {
            return Brand::withCount('products')
                ->where('is_active', 1)
                ->orderBy('sort_order', 'asc')
                ->orderBy('products_count', 'desc')
                ->take(8)
                ->get();
        });
    }
    
    /**
     * Get category products with cache
     */
    public static function getCategoryProducts($categoryId)
    {
        return self::remember("category_products_{$categoryId}", function () use ($categoryId) {
            $category = Category::with('children')->find($categoryId);
            if (!$category) return collect();
            
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->where(function($query) use ($category) {
                    $query->where('category_id', $category->id)
                          ->orWhereIn('category_id', $category->children->pluck('id'));
                })
                ->orderByRaw("CASE WHEN sort_order = 0 THEN 999999 ELSE sort_order END ASC")
                ->orderBy('created_at', 'desc')
                ->take(12)
                ->get();
        });
    }
    
    /**
     * Get suggested products with cache
     */
    public static function getSuggestedProducts()
    {
        return self::remember('suggested_products', function () {
            return Product::with(['category', 'brand', 'baseImage'])
                ->where('status', true)
                ->orderBy('sort_order', 'asc')
                ->orderBy('created_at', 'desc')
                ->take(12)
                ->get();
        });
    }
    
    /**
     * Clear product related cache
     */
    public static function clearProductCache()
    {
        self::forget('sale_products');
        self::forget('suggested_products');
        self::forgetPattern('category_products_*');
    }
    
    /**
     * Clear category related cache
     */
    public static function clearCategoryCache()
    {
        self::forget('main_categories');
        self::forgetPattern('category_products_*');
    }
    
    /**
     * Clear brand related cache
     */
    public static function clearBrandCache()
    {
        self::forget('brands');
    }
    
    /**
     * Get cache statistics
     */
    public static function getStats()
    {
        // For file cache, we'll provide basic stats
        $cacheDir = storage_path('framework/cache/data');
        $files = glob($cacheDir . '/*');
        $totalFiles = count($files);
        $totalSize = 0;
        
        foreach ($files as $file) {
            if (is_file($file)) {
                $totalSize += filesize($file);
            }
        }
        
        return [
            'total_keys' => $totalFiles,
            'memory_usage' => self::formatBytes($totalSize),
            'keys' => array_slice($files, 0, 10) // Show first 10 files
        ];
    }
    
    private static function formatBytes($size, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, $precision) . ' ' . $units[$i];
    }
}
