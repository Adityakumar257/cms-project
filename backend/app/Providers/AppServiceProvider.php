<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Post;
use App\Models\Page;
use App\Policies\PostPolicy;
use App\Policies\PagePolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Post::class => PostPolicy::class,
        Page::class => PagePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Share pages with all views for navigation menu
        View::composer('*', function ($view) {
            try {
                $menuPages = cache()->remember('menu_pages', 3600, function () {
                    return Page::where('published', true)
                              ->where('show_in_menu', true)
                              ->orderBy('menu_order', 'asc')
                              ->select('id', 'title', 'slug', 'menu_order')
                              ->get();
                });

                $view->with('menuPages', $menuPages);
            } catch (\Exception $e) {
                // If there's an error (like table doesn't exist during migration)
                $view->with('menuPages', collect());
            }
        });

        // Optional: Share recent posts for sidebar
        View::composer('*', function ($view) {
            try {
                $recentPosts = cache()->remember('recent_posts', 1800, function () {
                    return Post::where('published', true)
                              ->latest()
                              ->take(5)
                              ->select('id', 'title', 'slug', 'created_at')
                              ->get();
                });

                $view->with('recentPosts', $view->getName() === 'layouts.app' ? $recentPosts : null);
            } catch (\Exception $e) {
                // If there's an error
                $view->with('recentPosts', collect());
            }
        });
    }
}
