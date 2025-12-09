<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegistroRequest;
use App\Models\Usuario;
use App\Models\Rol;
use App\Services\CarritoService; // Para fusionar carrito al entrar
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AutenticacionController extends Controller
{
    protected $carritoService;

    public function __construct(CarritoService $carritoService)
    {
        $this->carritoService = $carritoService;
    }

    public function mostrarRegistro()
    {
        return view('auth.registro');
    }

    public function procesarRegistro(RegistroRequest $request)
    {
        // Buscar rol 'cliente' o crear si no existe (Seeders deberían manejar esto)
        $rolCliente = Rol::firstOrCreate(['nombre' => 'cliente'], ['etiqueta' => 'Cliente Registrado']);

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol_id' => $rolCliente->id,
            'esta_activo' => true
        ]);

        Auth::login($usuario);
        
        // Fusión de carrito invitado -> usuario
        $this->carritoService->fusionarCarritoAlLogin($usuario->id);

        return redirect()->route('home')->with('success', '¡Bienvenido a Nexstep!');
    }

    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function procesarLogin(LoginRequest $request)
    {
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            // Fusión de carrito
            $this->carritoService->fusionarCarritoAlLogin(Auth::id());

            if (Auth::user()->esAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas.',
        ])->onlyInput('email');
    }

    public function cerrarSesion(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}