<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\ProductoRepositoryInterface;

class HomeController extends Controller
{
    protected $productoRepo;

    public function __construct(ProductoRepositoryInterface $productoRepo)
    {
        $this->productoRepo = $productoRepo;
    }

    public function index()
    {
        // Traemos destacados usando el patrón repositorio
        $destacados = $this->productoRepo->obtenerDestacados(4);
        return view('home', compact('destacados'));
    }
}