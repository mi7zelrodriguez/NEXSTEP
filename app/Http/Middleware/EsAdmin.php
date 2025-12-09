<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Validamos usando el helper del Modelo Usuario que creamos
        if (Auth::check() && Auth::user()->esAdmin()) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Acceso no autorizado.');
    }
}