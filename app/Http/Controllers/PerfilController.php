<?php

namespace App\Http\Controllers;

use App\Models\PerfilNutricional;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function index(Request $request)
    {
        $perfil = PerfilNutricional::where('id_usuario', $request->session()->get('id_usuario'))->first();
        return view('perfil.index', compact('perfil'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        $data['id_usuario'] = $request->session()->get('id_usuario');
        $data['calorias_objetivo'] = $this->calcularCalorias($data);
        PerfilNutricional::updateOrCreate(['id_usuario' => $data['id_usuario']], $data);
        return redirect()->route('perfil.index')->with('success', 'Perfil guardado correctamente.');
    }

    public function update(Request $request)
    {
        return $this->store($request);
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'edad' => ['required', 'integer', 'between:10,100'],
            'sexo' => ['required', 'in:Masculino,Femenino'],
            'peso_kg' => ['required', 'numeric', 'gt:0'],
            'altura_cm' => ['required', 'numeric', 'gt:0'],
            'nivel_actividad' => ['required', 'in:Sedentario,Ligero,Moderado,Alto'],
            'objetivo' => ['required', 'in:Bajar grasa corporal,Mantener peso,Ganar masa muscular,Mejorar alimentacion,Mejorar alimentación,Controlar calorias,Controlar calorías'],
            'calorias_objetivo' => ['nullable', 'integer', 'gte:0'],
        ], ['required' => 'Completa los campos obligatorios.', 'gt' => 'La cantidad debe ser mayor a 0.']);
    }

    private function calcularCalorias(array $data): int
    {
        $tmb = 10 * $data['peso_kg'] + 6.25 * $data['altura_cm'] - 5 * $data['edad'] + ($data['sexo'] === 'Masculino' ? 5 : -161);
        $multiplicadores = ['Sedentario' => 1.2, 'Ligero' => 1.375, 'Moderado' => 1.55, 'Alto' => 1.725];
        $ajustes = ['Bajar grasa corporal' => -400, 'Ganar masa muscular' => 300];
        return max(0, (int) round($tmb * $multiplicadores[$data['nivel_actividad']] + ($ajustes[$data['objetivo']] ?? 0)));
    }
}
