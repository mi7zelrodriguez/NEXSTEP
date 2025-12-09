<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\ProductoRepositoryInterface;
use App\Models\Categoria;
use App\Models\Marca;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    protected $productoRepo;

    public function __construct(ProductoRepositoryInterface $productoRepo)
    {
        $this->productoRepo = $productoRepo;
    }

    public function index(Request $request)
    {
        // Nota: El repositorio podría extenderse para aceptar filtros complejos
        // Por simplicidad en la migración, usamos el método básico o extendemos la consulta aquí
        // idealmente el repo debe tener un método `filtrar(array $criterios)`
        
        $query = \App\Models\Producto::with(['categoria', 'imagenes', 'variantes'])->where('esta_activo', true);

        if ($request->filled('q')) {
            $query->where('nombre', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('cat')) {
            $query->whereHas('categoria', fn($q) => $q->where('slug', $request->cat));
        }

        $productos = $query->paginate(12);
        
        return view('catalogo', compact('productos'));
    }

    public function show($id) // Cambiado a ID para mantener compatibilidad con tus rutas, idealmente Slug
    {
        // Eloquent directo o Repo. Usamos Eloquent con relaciones necesarias para la vista
        $producto = \App\Models\Producto::with(['variantes', 'imagenes', 'marca', 'categoria'])
                    ->findOrFail($id);
                    
        return view('producto', compact('producto'));
    }
}