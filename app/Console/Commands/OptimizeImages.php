<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize {--path=storage/app/public} {--quality=80} {--max-width=800}';
    protected $description = 'Optimize all images in storage for better performance';

    public function handle()
    {
        $path = $this->option('path');
        $quality = $this->option('quality');
        $maxWidth = $this->option('max-width');
        
        $this->info("Starting image optimization...");
        $this->info("Path: {$path}");
        $this->info("Quality: {$quality}%");
        $this->info("Max Width: {$maxWidth}px");
        
        $optimizedCount = 0;
        $totalSize = 0;
        $savedSize = 0;
        
        // Get all image files
        $files = $this->getImageFiles($path);
        
        $progressBar = $this->output->createProgressBar(count($files));
        $progressBar->start();
        
        foreach ($files as $file) {
            try {
                $originalSize = filesize($file);
                $totalSize += $originalSize;
                
                // Optimize image
                $optimized = $this->optimizeImage($file, $quality, $maxWidth);
                
                if ($optimized) {
                    $newSize = filesize($file);
                    $savedSize += ($originalSize - $newSize);
                    $optimizedCount++;
                }
                
            } catch (\Exception $e) {
                $this->error("Error optimizing {$file}: " . $e->getMessage());
            }
            
            $progressBar->advance();
        }
        
        $progressBar->finish();
        $this->newLine();
        
        $this->info("Optimization complete!");
        $this->info("Optimized: {$optimizedCount} images");
        $this->info("Total size before: " . $this->formatBytes($totalSize));
        $this->info("Total size after: " . $this->formatBytes($totalSize - $savedSize));
        $this->info("Space saved: " . $this->formatBytes($savedSize));
        
        return 0;
    }
    
    private function getImageFiles($path)
    {
        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path)
        );
        
        foreach ($iterator as $file) {
            if ($file->isFile() && $this->isImageFile($file->getPathname())) {
                $files[] = $file->getPathname();
            }
        }
        
        return $files;
    }
    
    private function isImageFile($file)
    {
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    }
    
    private function optimizeImage($file, $quality, $maxWidth)
    {
        try {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($file);
            
            $originalSize = filesize($file);
            $needsOptimization = false;
            
            // Check if image needs resizing
            if ($image->width() > $maxWidth) {
                $image->scale(width: $maxWidth);
                $needsOptimization = true;
            }
            
            // Always optimize quality for PNG files
            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if ($extension === 'png' || $needsOptimization) {
                $image->toJpeg((int)$quality)->save($file);
                $needsOptimization = true;
            }
            
            return $needsOptimization;
        } catch (\Exception $e) {
            $this->error("Error optimizing {$file}: " . $e->getMessage());
            return false;
        }
    }
    
    private function formatBytes($size, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, $precision) . ' ' . $units[$i];
    }
}