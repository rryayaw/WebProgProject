<?php

namespace App\Providers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\Review;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Render ->links() with Bootstrap 5 markup instead of Tailwind.
        Paginator::useBootstrapFive();

        // The admin overview is a Route::view, so its numbers come from here.
        View::composer('admin.index', function ($view) {
            $view->with('stats', [
                'games' => Game::count(),
                'genres' => Genre::count(),
                'platforms' => Platform::count(),
                'reviews' => Review::count(),
                'users' => User::count(),
                'missingCovers' => Game::whereNull('cover_image')->count(),
            ])->with('recentReviews', Review::with(['user', 'game'])->latest()->take(4)->get());
        });
    }
}
