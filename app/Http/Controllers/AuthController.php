<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Fix #16 + #17: redirigir por rol en lugar de siempre a /
            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->route('dashboard.index');
            }

            return redirect()->route('daily.index');
        }

        // Fix #4: mensaje en español
        return back()->with('error', 'Correo o contraseña incorrectos');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}