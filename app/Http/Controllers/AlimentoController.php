<?php

namespace App\Http\Controllers;

use App\Models\Alimento;
use App\Models\CategoriaAlimento;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class AlimentoController extends Controller
{
    public function index(Request $request)
    {
        $categorias = CategoriaAlimento::orderBy('nombre_categoria')->get();
        $alimentos = Alimento::with('categoria')
            ->when($request->buscar, fn ($q) => $q->where('nombre_alimento', 'like', '%'.$request->buscar.'%'))
            ->when($request->id_categoria, fn ($q) => $q->where('id_categoria', $request->id_categoria))
            ->orderBy('nombre_alimento')
            ->paginate(10)
            ->withQueryString();
        return view('alimentos.index', compact('alimentos', 'categorias'));
    }

    public function create()
    {
        $categorias = CategoriaAlimento::orderBy('nombre_categoria')->get();
        return view('alimentos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        Alimento::create($this->validar($request));
        return redirect()->route('alimentos.index')->with('success', 'Alimento creado correctamente.');
    }

    public function show(Alimento $alimento)
    {
        $alimento->load('categoria');
        return view('alimentos.show', compact('alimento'));
    }

    public function edit(Alimento $alimento)
    {
        $categorias = CategoriaAlimento::orderBy('nombre_categoria')->get();
        return view('alimentos.edit', compact('alimento', 'categorias'));
    }

    public function update(Request $request, Alimento $alimento)
    {
        $alimento->update($this->validar($request));
        return redirect()->route('alimentos.index')->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy(Alimento $alimento)
    {
        if ($alimento->registrosConsumo()->exists()) {
            return back()->with('error', 'No se puede eliminar porque tiene datos relacionados.');
        }
        try {
            $alimento->delete();
            return redirect()->route('alimentos.index')->with('success', 'Registro eliminado correctamente.');
        } catch (QueryException) {
            return back()->with('error', 'No se puede eliminar porque tiene datos relacionados.');
        }
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'id_categoria' => ['required', 'exists:categoria_alimento,id_categoria'],
            'nombre_alimento' => ['required', 'max:100'],
            'porcion_gramos' => ['required', 'numeric', 'gt:0'],
            'calorias' => ['required', 'numeric', 'gte:0'],
            'proteinas' => ['required', 'numeric', 'gte:0'],
            'carbohidratos' => ['required', 'numeric', 'gte:0'],
            'grasas' => ['required', 'numeric', 'gte:0'],
        ], ['required' => 'Completa los campos obligatorios.', 'gt' => 'La cantidad debe ser mayor a 0.']);
    }
}
