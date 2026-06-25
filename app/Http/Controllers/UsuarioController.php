<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::where('correo', '!=', config('nutritrack.admin_email'))
            ->withCount(['registrosConsumo'])
            ->with('perfilNutricional')
            ->orderBy('nombre')
            ->paginate(10);
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'max:100'],
            'correo' => ['required', 'email', Rule::unique('usuario', 'correo')],
            'contrasena' => ['required', 'min:6'],
        ], ['required' => 'Completa los campos obligatorios.', 'correo.unique' => 'El correo ya esta registrado.']);
        $data['fecha_registro'] = now()->toDateString();
        Usuario::create($data);
        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function show(Usuario $usuario)
    {
        $this->bloquearAdmin($usuario);
        $usuario->load(['perfilNutricional', 'registrosConsumo.alimento']);
        return view('usuarios.show', compact('usuario'));
    }

    public function edit(Usuario $usuario)
    {
        $this->bloquearAdmin($usuario);
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $this->bloquearAdmin($usuario);
        $data = $request->validate([
            'nombre' => ['required', 'max:100'],
            'correo' => ['required', 'email', Rule::unique('usuario', 'correo')->ignore($usuario->id_usuario, 'id_usuario')],
            'contrasena' => ['nullable', 'min:6'],
        ], ['required' => 'Completa los campos obligatorios.', 'correo.unique' => 'El correo ya esta registrado.']);
        if (! $data['contrasena']) {
            unset($data['contrasena']);
        }
        $usuario->update($data);
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(Request $request, Usuario $usuario)
    {
        $this->bloquearAdmin($usuario);
        if ($usuario->id_usuario == $request->session()->get('id_usuario')) {
            return back()->with('error', 'No puedes eliminar el usuario logueado.');
        }
        if ($usuario->registrosConsumo()->exists() || $usuario->perfilNutricional()->exists()) {
            return back()->with('error', 'No se puede eliminar este usuario porque tiene datos relacionados.');
        }
        try {
            $usuario->delete();
            return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
        } catch (QueryException) {
            return back()->with('error', 'No se puede eliminar este usuario porque tiene datos relacionados.');
        }
    }

    private function bloquearAdmin(Usuario $usuario): void
    {
        abort_if($usuario->correo === config('nutritrack.admin_email'), 403);
    }
}
