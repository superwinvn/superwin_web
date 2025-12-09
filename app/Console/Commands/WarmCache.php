<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CacheService;
use App\Models\Category;

class WarmCache extends Command
{
    protected $signature = 'cache:warm {--force : Force warm even if cache exists}';
    protected $description = 'Warm up application cache for better performance';

    public function handle()
    {
        $this->info('🔥 Warming up cache...');
        
        $startTime = microtime(true);
        $warmedItems = 0;
        
        try {
            // Warm up main categories
            $this->info('📁 Warming main categories...');
            $categories = CacheService::getMainCategories();
            $this->line("   ✅ Cached {$categories->count()} categories");
            $warmedItems++;
            
            // Warm up sale products
            $this->info('🏷️ Warming sale products...');
            $saleProducts = CacheService::getSaleProducts();
            $this->line("   ✅ Cached {$saleProducts->count()} sale products");
            $warmedItems++;
            
            // Warm up brands
            $this->info('🏢 Warming brands...');
            $brands = CacheService::getBrands();
            $this->line("   ✅ Cached {$brands->count()} brands");
            $warmedItems++;
            
            // Warm up suggested products
            $this->info('💡 Warming suggested products...');
            $suggestedProducts = CacheService::getSuggestedProducts();
            $this->line("   ✅ Cached {$suggestedProducts->count()} suggested products");
            $warmedItems++;
            
            // Warm up category products for each main category
            $this->info('📦 Warming category products...');
            foreach ($categories as $category) {
                $products = CacheService::getCategoryProducts($category->id);
                $this->line("   ✅ Cached {$products->count()} products for category: {$category->name}");
            }
            $warmedItems++;
            
            $endTime = microtime(true);
            $executionTime = round(($endTime - $startTime) * 1000, 2);
            
            $this->newLine();
            $this->info("🎉 Cache warming completed successfully!");
            $this->table(
                ['Metric', 'Value'],
                [
                    ['Items Cached', $warmedItems],
                    ['Execution Time', $executionTime . 'ms'],
                    ['Categories', $categories->count()],
                    ['Sale Products', $saleProducts->count()],
                    ['Brands', $brands->count()],
                    ['Suggested Products', $suggestedProducts->count()],
                ]
            );
            
            // Show cache stats
            $stats = CacheService::getStats();
            $this->info("📊 Cache Statistics:");
            $this->line("   Total Keys: {$stats['total_keys']}");
            $this->line("   Memory Usage: {$stats['memory_usage']}");
            
        } catch (\Exception $e) {
            $this->error("❌ Error warming cache: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}