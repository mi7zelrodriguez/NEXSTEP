<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AutenticacionController extends Controller
{
    // Muestra la vista de Registro
    public function mostrarRegistro()
    {
        return view('auth.registro');
    }

    // Procesa el formulario de Registro
    public function procesarRegistro(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // Requiere campo password_confirmation
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', '¡Bienvenido a Sneakers Pro!');
    }

    // Muestra la vista de Login
    public function mostrarLogin()
    {
        return view('auth.login');
    }

    // Procesa el Login
    public function procesarLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            // 1. Si es Admin, mandarlo al Dashboard
            if (Auth::user()->es_admin) {
                return redirect()->route('admin.dashboard');
            }

            // 2. Si es usuario normal, intentar ir a donde quería ir (o al home)
            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    // Cerrar Sesión
    public function cerrarSesion(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
