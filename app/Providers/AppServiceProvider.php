<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\ListaDeseo; // <--- Cambio importante: Modelo nuevo
//Politica
use App\Policies\PedidoPolicy;
use App\Models\Pedido;
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Compartir $wishlistIds con todas las vistas (header, catálogo, etc.)
        View::composer('*', function ($view) {
            $wishlistIds = [];

            if (Auth::check()) {
                // Usamos el modelo en español y las columnas correctas
                $wishlistIds = ListaDeseo::where('usuario_id', Auth::id())
                                         ->pluck('producto_id') // La columna en BD es 'producto_id'
                                         ->toArray();
            }

            $view->with('wishlistIds', $wishlistIds);
        });

        Gate::policy(Pedido::class, PedidoPolicy::class);
    }
}
