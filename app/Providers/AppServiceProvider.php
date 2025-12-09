<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use App\Http\ViewComposers\CartComposer;
use App\Http\ViewComposers\CategoryComposer;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Observers\ProductObserver;
use App\Observers\CategoryObserver;
use App\Observers\BrandObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS in production - but safely without redirect loops
        if (env('APP_ENV') === 'production' && env('FORCE_HTTPS', false)) {
            // Only force URL scheme, don't force redirects
            URL::forceScheme('https');
            URL::forceRootUrl('https://superwin.vn');
            
            // Force secure cookies
            config(['session.secure' => true]);
            config(['session.same_site' => 'lax']);
        }

        // Set timezone to Vietnam
        date_default_timezone_set('Asia/Ho_Chi_Minh');

        // Register view composer for cart data
        View::composer(['layouts.header', 'layouts.app'], CartComposer::class);

        // Register view composer for category data
        View::composer(['layouts.header', 'layouts.app'], CategoryComposer::class);
        
        // Register model observers for cache management
        Product::observe(ProductObserver::class);
        Category::observe(CategoryObserver::class);
        Brand::observe(BrandObserver::class);
    }
}
