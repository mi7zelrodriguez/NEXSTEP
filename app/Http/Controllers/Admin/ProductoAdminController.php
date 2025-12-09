<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductoRequest;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Marca;
use App\Services\AdminProductoService;

class ProductoAdminController extends Controller
{
    protected $adminService;

    public function __construct(AdminProductoService $adminService)
    {
        $this->adminService = $adminService;
    }

    public function index()
    {
        $productos = Producto::with(['categoria', 'marca', 'variantes'])->latest()->paginate(10);
        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        $marcas = Marca::all();
        return view('admin.productos.crear', compact('categorias', 'marcas'));
    }

    public function store(ProductoRequest $request)
    {
        // Delegamos la complejidad al servicio (Crear producto, variante default e imagen)
        $this->adminService->crearProducto(
            $request->validated(), 
            $request->file('imagen')
        );

        return redirect()->route('admin.productos.index')->with('success', 'Producto creado correctamente');
    }

    public function edit($id)
    {
        $producto = Producto::with('variantes')->findOrFail($id);
        $categorias = Categoria::all();
        $marcas = Marca::all();
        // Helpers para la vista
        $stockActual = $producto->variantes->first()->stock_cantidad ?? 0;

        return view('admin.productos.editar', compact('producto', 'categorias', 'marcas', 'stockActual'));
    }

    public function update(ProductoRequest $request, $id)
    {
        $producto = Producto::findOrFail($id);
        
        $this->adminService->actualizarProducto(
            $producto,
            $request->validated(),
            $request->file('imagen')
        );

        return redirect()->route('admin.productos.index')->with('success', 'Producto actualizado');
    }

    public function destroy($id)
    {
        // Soft delete gracias al modelo
        $producto = Producto::findOrFail($id);
        $producto->delete();
        return back()->with('success', 'Producto eliminado (archivado)');
    }
}