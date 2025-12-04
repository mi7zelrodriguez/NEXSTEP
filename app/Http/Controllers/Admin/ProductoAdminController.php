<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoAdminController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')->orderBy('id', 'desc')->paginate(10);
        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('admin.productos.crear', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|max:150',
            'categoria_id' => 'required|exists:categorias,id',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'descripcion' => 'nullable',
            'imagen' => 'nullable|image|max:2048'
        ]);

        // Subida de imagen
        if ($request->hasFile('imagen')) {
            $nombreArchivo = time() . '.' . $request->imagen->extension();
            $request->imagen->move(public_path('img'), $nombreArchivo);
            $data['imagen'] = $nombreArchivo;
        }

        Producto::create($data);
        return redirect()->route('admin.productos.index')->with('success', 'Producto creado correctamente');
    }

    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::all();
        return view('admin.productos.editar', compact('producto', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        
        $data = $request->validate([
            'nombre' => 'required|max:150',
            'categoria_id' => 'required',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'descripcion' => 'nullable',
            'activo' => 'boolean'
        ]);

        if ($request->hasFile('imagen')) {
            // Aquí podrías borrar la anterior si quisieras
            $nombreArchivo = time() . '.' . $request->imagen->extension();
            $request->imagen->move(public_path('img'), $nombreArchivo);
            $data['imagen'] = $nombreArchivo;
        }

        $producto->update($data);
        return redirect()->route('admin.productos.index')->with('success', 'Producto actualizado');
    }

    public function destroy($id)
    {
        Producto::destroy($id);
        return back()->with('success', 'Producto eliminado');
    }
}