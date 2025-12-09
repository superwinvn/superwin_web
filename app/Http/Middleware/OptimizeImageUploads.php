<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Symfony\Component\HttpFoundation\Response;

class OptimizeImageUploads
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        
        // Only optimize on successful requests
        if ($response->getStatusCode() === 200) {
            $this->optimizeUploadedImages($request);
        }
        
        return $response;
    }
    
    private function optimizeUploadedImages(Request $request)
    {
        // Check if request has file uploads
        if (!$request->hasFile('image') && !$request->hasFile('images')) {
            return;
        }
        
        try {
            $manager = new ImageManager(new Driver());
            
            // Handle single image
            if ($request->hasFile('image')) {
                $this->optimizeFile($request->file('image'), $manager);
            }
            
            // Handle multiple images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $this->optimizeFile($file, $manager);
                }
            }
            
        } catch (\Exception $e) {
            // Log error but don't break the request
            \Log::error('Image optimization failed: ' . $e->getMessage());
        }
    }
    
    private function optimizeFile($file, $manager)
    {
        if (!$file || !$file->isValid()) {
            return;
        }
        
        $path = $file->getPathname();
        $extension = strtolower($file->getClientOriginalExtension());
        
        // Only optimize image files
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            return;
        }
        
        try {
            $image = $manager->read($path);
            
            // Resize if too large (max 1200px width)
            if ($image->width() > 1200) {
                $image->scale(width: 1200);
            }
            
            // Optimize quality (80% for good balance)
            $image->toJpeg(80)->save($path);
            
        } catch (\Exception $e) {
            \Log::error('Failed to optimize image: ' . $e->getMessage());
        }
    }
}