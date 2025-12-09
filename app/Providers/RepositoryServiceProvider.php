<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\ProductoRepositoryInterface;
use App\Repositories\Eloquent\EloquentProductoRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    // app/Providers/RepositoryServiceProvider.php

    public function register(): void
    {
        // Productos (Ya estaba)
        $this->app->bind(
            \App\Repositories\Contracts\ProductoRepositoryInterface::class,
            \App\Repositories\Eloquent\EloquentProductoRepository::class
        );

        // Pedidos
        $this->app->bind(
            \App\Repositories\Contracts\PedidoRepositoryInterface::class,
            \App\Repositories\Eloquent\EloquentPedidoRepository::class
        );

        // Carritos
        $this->app->bind(
            \App\Repositories\Contracts\CarritoRepositoryInterface::class,
            \App\Repositories\Eloquent\EloquentCarritoRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
