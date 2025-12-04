<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index(Request $request)
    {
        // Iniciamos la consulta
        $query = Producto::query()->where('activo', true);

        // 1. Filtro por Búsqueda (?q=nike)
        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->q . '%')
                  ->orWhere('descripcion', 'like', '%' . $request->q . '%');
            });
        }

        // 2. Filtro por Categoría (?cat=running)
        if ($request->filled('cat')) {
            // Usamos whereHas para filtrar por la relación 'categoria'
            $query->whereHas('categoria', function($q) use ($request) {
                $q->where('nombre', $request->cat);
            });
        }

        // Obtenemos los resultados
        $productos = $query->get();

        return view('catalogo', compact('productos'));
    }

    public function show($id)
    {
        // Busca el producto o lanza error 404 si no existe
        $producto = Producto::with('categoria')->findOrFail($id);

        return view('producto', compact('producto'));
    }
}