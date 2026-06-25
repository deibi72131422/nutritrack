<?php

namespace App\Http\Controllers;

use App\Models\Alimento;
use App\Models\RegistroConsumo;
use Illuminate\Http\Request;

class ConsumoController extends Controller
{
    public function index(Request $request)
    {
        $registros = RegistroConsumo::with('alimento')
            ->where('id_usuario', $request->session()->get('id_usuario'))
            ->when($request->fecha, fn ($q) => $q->whereDate('fecha_consumo', $request->fecha))
            ->when($request->tipo_comida, fn ($q) => $q->where('tipo_comida', $request->tipo_comida))
            ->orderByDesc('fecha_consumo')
            ->paginate(10)
            ->withQueryString();
        return view('consumo.index', compact('registros'));
    }

    public function create()
    {
        $alimentos = Alimento::orderBy('nombre_alimento')->get();
        return view('consumo.create', compact('alimentos'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        $data['id_usuario'] = $request->session()->get('id_usuario');
        RegistroConsumo::create($data);
        return redirect()->route('consumo.index')->with('success', 'Registro creado correctamente.');
    }

    public function show(Request $request, RegistroConsumo $consumo)
    {
        $this->autorizarPropietario($request, $consumo);
        $consumo->load('alimento');
        return view('consumo.show', compact('consumo'));
    }

    public function edit(Request $request, RegistroConsumo $consumo)
    {
        $this->autorizarPropietario($request, $consumo);
        $alimentos = Alimento::orderBy('nombre_alimento')->get();
        return view('consumo.edit', compact('consumo', 'alimentos'));
    }

    public function update(Request $request, RegistroConsumo $consumo)
    {
        $this->autorizarPropietario($request, $consumo);
        $consumo->update($this->validar($request));
        return redirect()->route('consumo.index')->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy(Request $request, RegistroConsumo $consumo)
    {
        $this->autorizarPropietario($request, $consumo);
        $consumo->delete();
        return redirect()->route('consumo.index')->with('success', 'Registro eliminado correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'id_alimento' => ['required', 'exists:alimento,id_alimento'],
            'fecha_consumo' => ['required', 'date'],
            'tipo_comida' => ['required', 'in:Desayuno,Almuerzo,Cena,Merienda'],
            'cantidad_gramos' => ['required', 'numeric', 'gt:0'],
            'observacion' => ['nullable', 'max:255'],
        ], ['required' => 'Completa los campos obligatorios.', 'gt' => 'La cantidad debe ser mayor a 0.']);
    }

    private function autorizarPropietario(Request $request, RegistroConsumo $consumo): void
    {
        abort_if($consumo->id_usuario != $request->session()->get('id_usuario'), 403);
    }
}
