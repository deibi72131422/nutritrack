<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo' => ['required', 'email'],
            'contrasena' => ['required'],
        ], [
            'required' => 'Completa los campos obligatorios.',
        ]);

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (! $usuario || $usuario->contrasena !== $request->contrasena) {
            return back()->withInput($request->only('correo'))->with('error', 'Credenciales incorrectas.');
        }

        $request->session()->put([
            'id_usuario' => $usuario->id_usuario,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
            'rol' => $usuario->correo === config('nutritrack.admin_email') ? 'admin' : 'usuario',
        ]);

        if ($request->session()->get('rol') === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => ['required', 'max:100'],
            'correo' => ['required', 'email', 'max:100', Rule::unique('usuario', 'correo')],
            'contrasena' => ['required', 'min:6', 'confirmed'],
        ], [
            'correo.unique' => 'El correo ya esta registrado.',
            'required' => 'Completa los campos obligatorios.',
            'confirmed' => 'La confirmacion de contrasena no coincide.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'contrasena' => $request->contrasena,
            'fecha_registro' => now()->toDateString(),
        ]);

        $request->session()->put([
            'id_usuario' => $usuario->id_usuario,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
            'rol' => 'usuario',
        ]);

        return redirect()->route('dashboard')->with('success', 'Registro creado correctamente.');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sesion cerrada correctamente.');
    }
}
