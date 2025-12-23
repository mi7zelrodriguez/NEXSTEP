<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\ProductoRepositoryInterface;
use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\VarianteProducto;

class CatalogoController extends Controller
{
    protected $productoRepo;

    public function __construct(ProductoRepositoryInterface $productoRepo)
    {
        $this->productoRepo = $productoRepo;
    }

    public function index(Request $request)
    {
        // Consulta base con relaciones necesarias
        $query = \App\Models\Producto::with(['categoria', 'imagenes', 'variantes'])
            ->where('esta_activo', true);

        // Filtro de búsqueda por texto
        if ($request->filled('q')) {
            $searchTerm = $request->q;
            $query->where(function($q) use ($searchTerm) {
                $q->where('nombre', 'like', '%' . $searchTerm . '%')
                  ->orWhere('descripcion', 'like', '%' . $searchTerm . '%');
            });
        }

        // Filtro de categoría
        if ($request->filled('categoria')) {
            $query->whereHas('categoria', function($q) use ($request) {
                $q->where('slug', $request->categoria);
            });
        }

        // Filtro de precio mínimo
        if ($request->filled('precio_min')) {
            $query->where('precio_base', '>=', $request->precio_min);
        }

        // Filtro de precio máximo
        if ($request->filled('precio_max')) {
            $query->where('precio_base', '<=', $request->precio_max);
        }

        // Filtro de tallas
        if ($request->filled('tallas')) {
            $tallas = explode(',', $request->tallas);
            $query->whereHas('variantes', function($q) use ($tallas) {
                $q->whereIn('talla', $tallas)
                  ->where('stock_cantidad', '>', 0);
            });
        }

        // Ordenamiento
        $ordenamiento = $request->get('orden', 'reciente');
        switch ($ordenamiento) {
            case 'precio_asc':
                $query->orderBy('precio_base', 'asc');
                break;
            case 'precio_desc':
                $query->orderBy('precio_base', 'desc');
                break;
            case 'nombre':
                $query->orderBy('nombre', 'asc');
                break;
            case 'reciente':
            default:
                $query->latest();
                break;
        }

        // Paginación manteniendo query strings
        $productos = $query->paginate(12)->withQueryString();

        // Datos adicionales para los filtros
        $categorias = Categoria::whereHas('productos', function($q) {
            $q->where('esta_activo', true);
        })->withCount(['productos' => function($q) {
            $q->where('esta_activo', true);
        }])->get();

        // Obtener tallas disponibles (únicas y ordenadas)
        $tallasDisponibles = VarianteProducto::select('talla')
            ->whereHas('producto', function($q) {
                $q->where('esta_activo', true);
            })
            ->where('stock_cantidad', '>', 0)
            ->distinct()
            ->pluck('talla')
            ->sort()
            ->values();

        // Rango de precios
        $precioMin = \App\Models\Producto::where('esta_activo', true)->min('precio_base') ?? 0;
        $precioMax = \App\Models\Producto::where('esta_activo', true)->max('precio_base') ?? 1000;

        // IDs de productos en wishlist (para marcar corazones)
        $wishlistIds = [];
        if (auth()->check()) {
            $wishlistIds = auth()->user()->wishlist()->pluck('producto_id')->toArray();
        }

        return view('catalogo', compact(
            'productos',
            'categorias',
            'tallasDisponibles',
            'precioMin',
            'precioMax',
            'wishlistIds'
        ));
    }

    public function show($id)
    {
        $producto = \App\Models\Producto::with(['variantes', 'imagenes', 'marca', 'categoria'])
            ->findOrFail($id);

        $wishlistIds = [];
        if (auth()->check()) {
            $wishlistIds = auth()->user()->wishlist()->pluck('producto_id')->toArray();
        }

        return view('producto', compact('producto', 'wishlistIds'));
    }
}