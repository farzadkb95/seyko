<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\LiveChatMessage;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
        $this->app->singleton(CartService::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Header data for the storefront: menu categories + cart badge
        View::composer('layouts.front', function ($view) {
            $view->with([
                'menuCategories' => Category::active()->whereNull('parent_id')->orderBy('sort')->get(['id', 'name', 'slug']),
                'cartCount' => app(CartService::class)->count(),
            ]);
        });

        // Wishlist hearts on product cards: one query per page, shared with included partials
        View::composer('front.*', function ($view) {
            static $ids = null;
            $ids ??= auth()->check() ? auth()->user()->wishlist()->pluck('products.id')->all() : [];
            $view->with('wishlistIds', $ids);
        });

        // Sidebar badges for the admin
        View::composer('layouts.admin', function ($view) {
            $view->with([
                'pendingOrders' => Order::where('status', 'processing')->count(),
                'pendingWholesale' => User::where('wholesale_status', 'pending')->count(),
                'pendingReviews' => Review::where('is_approved', false)->count(),
                'pendingChats' => LiveChatMessage::where('sender', 'visitor')->whereNull('read_at')->count(),
                'newContactMessages' => ContactMessage::where('status', 'new')->count(),
            ]);
        });
    }
}
