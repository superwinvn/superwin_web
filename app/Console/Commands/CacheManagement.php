<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CacheService;

class CacheManagement extends Command
{
    protected $signature = 'cache:manage {action} {--key=} {--pattern=}';
    protected $description = 'Manage application cache (clear, stats, warm)';

    public function handle()
    {
        $action = $this->argument('action');
        
        switch ($action) {
            case 'clear':
                $this->clearCache();
                break;
            case 'stats':
                $this->showStats();
                break;
            case 'warm':
                $this->warmCache();
                break;
            case 'clear-pattern':
                $this->clearPattern();
                break;
            default:
                $this->error('Invalid action. Use: clear, stats, warm, clear-pattern');
                return 1;
        }
        
        return 0;
    }
    
    private function clearCache()
    {
        $this->info('Clearing all cache...');
        CacheService::flush();
        $this->info('Cache cleared successfully!');
    }
    
    private function showStats()
    {
        $this->info('Cache Statistics:');
        $stats = CacheService::getStats();
        
        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Keys', $stats['total_keys']],
                ['Memory Usage', $stats['memory_usage']],
            ]
        );
        
        if (!empty($stats['keys'])) {
            $this->info('Sample Keys:');
            foreach ($stats['keys'] as $key) {
                $this->line('- ' . $key);
            }
        }
    }
    
    private function warmCache()
    {
        $this->info('Warming up cache...');
        
        // Warm up main categories
        $this->info('Warming main categories...');
        CacheService::getMainCategories();
        
        // Warm up sale products
        $this->info('Warming sale products...');
        CacheService::getSaleProducts();
        
        // Warm up brands
        $this->info('Warming brands...');
        CacheService::getBrands();
        
        // Warm up suggested products
        $this->info('Warming suggested products...');
        CacheService::getSuggestedProducts();
        
        $this->info('Cache warmed up successfully!');
    }
    
    private function clearPattern()
    {
        $pattern = $this->option('pattern');
        if (!$pattern) {
            $this->error('Pattern is required for clear-pattern action');
            return 1;
        }
        
        $this->info("Clearing cache with pattern: {$pattern}");
        CacheService::forgetPattern($pattern);
        $this->info('Pattern cache cleared successfully!');
    }
}