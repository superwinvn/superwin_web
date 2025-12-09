<?php

// Test cache system
Route::get('/test-cache', function () {
    try {
        // Test basic cache
        Cache::put('test_key', 'Hello Cache!', 60);
        $value = Cache::get('test_key');
        
        return response()->json([
            'status' => 'success',
            'message' => 'Cache is working!',
            'test_value' => $value,
            'cache_driver' => config('cache.default')
        ]);
    } catch (Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
});

// Test cache service
Route::get('/test-cache-service', function () {
    try {
        $stats = \App\Services\CacheService::getStats();
        
        return response()->json([
            'status' => 'success',
            'cache_stats' => $stats
        ]);
    } catch (Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
});
