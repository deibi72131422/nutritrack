<?php

namespace App\Http\Controllers;

use App\Models\CategoriaAlimento;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = CategoriaAlimento::withCount('alimentos')->orderBy('nombre_categoria')->paginate(10);
        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nombre_categoria' => ['required', 'max:100'], 'descripcion' => ['nullable', 'max:255']], ['required' => 'Completa los campos obligatorios.']);
        CategoriaAlimento::create($data);
        return redirect()->route('categorias.index')->with('success', 'Registro creado correctamente.');
    }

    public function show(CategoriaAlimento $categoria)
    {
        $categoria->load('alimentos');
        return view('categorias.show', compact('categoria'));
    }

    public function edit(CategoriaAlimento $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, CategoriaAlimento $categoria)
    {
        $data = $request->validate(['nombre_categoria' => ['required', 'max:100'], 'descripcion' => ['nullable', 'max:255']], ['required' => 'Completa los campos obligatorios.']);
        $categoria->update($data);
        return redirect()->route('categorias.index')->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy(CategoriaAlimento $categoria)
    {
        if ($categoria->alimentos()->exists()) {
            return back()->with('error', 'No se puede eliminar porque tiene datos relacionados.');
        }
        try {
            $categoria->delete();
            return redirect()->route('categorias.index')->with('success', 'Registro eliminado correctamente.');
        } catch (QueryException) {
            return back()->with('error', 'No se puede eliminar porque tiene datos relacionados.');
        }
    }
}
