<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class PerformanceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Prevent N+1 queries in development
        if ($this->app->environment('local')) {
            Model::preventLazyLoading();
        }

        // Disable lazy loading prevention in production for safety
        if ($this->app->environment('production')) {
            Model::preventLazyLoading(false);
        }

        // Share cached data with all views
        $this->shareCachedData();

        // Optimize database queries
        $this->optimizeDatabase();
    }

    /**
     * Share frequently used data across all views (cached)
     */
    private function shareCachedData(): void
    {
        // Cache navigation menu items
        View::composer('*', function ($view) {
            try {
                // Cache post counts for 1 hour
                $postCounts = Cache::remember('nav_post_counts', 3600, function () {
                    return [
                        'announcements' => \App\Models\Post::where('type', 'announcement')
                            ->where('is_published', true)->count(),
                    ];
                });
                $view->with('cachedPostCounts', $postCounts);
            } catch (\Exception $e) {
                // If database error, provide default values
                $view->with('cachedPostCounts', ['announcements' => 0]);
            }
        });
    }

    /**
     * Optimize database settings
     */
    private function optimizeDatabase(): void
    {
        // Use strict mode for better performance and security
        if ($this->app->environment('production')) {
            // Enable query log only in development
            DB::disableQueryLog();
        }
    }
}
