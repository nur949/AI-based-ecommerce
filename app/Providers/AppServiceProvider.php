<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Concern;
use App\Models\ContactMessage;
use App\Models\Ingredient;
use App\Models\ReturnRequest;
use App\Models\Review;
use App\Models\StockAlert;
use App\Models\StoreLocation;
use App\Support\Cart;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Model::preventLazyLoading(! $this->app->isProduction());

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.site', function ($view) {
            $navCategories = Category::active()->top()->orderBy('sort_order')->orderBy('name')->with('children:id,parent_id,name,slug')->get(['id', 'name', 'slug', 'icon', 'image']);
            // Header groups from the design: Makeup and Hair & Body get their own menus, every other top category sits under Skincare.
            $groupSlugs = ['makeup' => ['makeup'], 'hair-body' => ['hair-care', 'body-care']];
            $view->with([
                'navCategories' => $navCategories,
                'navGroups' => [
                    'skincare' => $navCategories->reject(fn ($c) => in_array($c->slug, array_merge(...array_values($groupSlugs)), true))->values(),
                    'makeup' => $navCategories->whereIn('slug', $groupSlugs['makeup'])->values(),
                    'hair-body' => $navCategories->whereIn('slug', $groupSlugs['hair-body'])->values(),
                ],
                'cartCount' => Cart::count(),
                'shopper' => auth('customer')->user(),
                'cartTotal' => Cart::count() ? money(Cart::lines()->sum('total')) : money(0),
                'hasStores' => StoreLocation::where('is_active', true)->exists(),
                // Header menus as plain arrays (cleared by the admin on every save, see ResourceController).
                'navMenu' => Cache::remember('nav_menu', 600, fn () => [
                    'brands' => Brand::active()->whereHas('products', fn ($q) => $q->active())->get(['name', 'slug'])->map->only(['name', 'slug'])->all(),
                    'concerns' => Concern::active()->get(['name', 'slug', 'icon'])->map->only(['name', 'slug', 'icon'])->all(),
                    'ingredients' => Ingredient::active()->get(['name', 'slug'])->map->only(['name', 'slug'])->all(),
                ]),
            ]);
        });

        View::composer('admin.layout', function ($view) {
            $view->with([
                'unreadMessages' => ContactMessage::where('is_read', false)->count(),
                'navBadges' => [
                    'return-requests' => ReturnRequest::where('status', 'new')->count(),
                    'reviews' => Review::where('is_approved', false)->count(),
                    'stock-alerts' => StockAlert::where('is_notified', false)->count(),
                ],
            ]);
        });
    }
}
