<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Compartir la variable $wishlistIds con TODAS las vistas
        View::composer('*', function ($view) {
            $wishlistIds = [];
            
            if (Auth::check()) {
                // Obtenemos solo los IDs de los productos en wishlist
                $wishlistIds = Wishlist::where('user_id', Auth::id())
                                       ->pluck('producto_id')
                                       ->toArray();
            }
            
            $view->with('wishlistIds', $wishlistIds);
        });
    }
}