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
        /** @var \App\Models\Usuario $user */
        $user = Auth::user();

        // Ahora el editor sabe que $user es de tipo Usuario y reconocerá esAdmin()
        if ($user && $user->esAdmin()) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Acceso no autorizado.');
    }
}
