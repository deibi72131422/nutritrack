<?php

namespace App\Http\Controllers;

use App\Models\PerfilNutricional;
use App\Models\RegistroConsumo;
use Illuminate\Http\Request;

class RecomendacionController extends Controller
{
    public function index(Request $request)
    {
        $idUsuario = $request->session()->get('id_usuario');
        $perfil = PerfilNutricional::where('id_usuario', $idUsuario)->first();
        $totales = RegistroConsumo::selectRaw('
                COALESCE(SUM(alimento.calorias * cantidad_gramos / porcion_gramos), 0) as calorias,
                COALESCE(SUM(alimento.proteinas * cantidad_gramos / porcion_gramos), 0) as proteinas,
                COALESCE(SUM(alimento.carbohidratos * cantidad_gramos / porcion_gramos), 0) as carbohidratos,
                COALESCE(SUM(alimento.grasas * cantidad_gramos / porcion_gramos), 0) as grasas,
                COUNT(*) as registros
            ')
            ->join('alimento', 'registro_consumo.id_alimento', '=', 'alimento.id_alimento')
            ->where('registro_consumo.id_usuario', $idUsuario)
            ->whereDate('fecha_consumo', now()->toDateString())
            ->first();

        $recomendaciones = [];
        if (! $perfil) {
            $recomendaciones[] = ['titulo' => 'Crea tu perfil nutricional', 'texto' => 'Necesitamos tus datos para calcular objetivos personalizados.'];
        } elseif ($totales->registros == 0) {
            $recomendaciones[] = ['titulo' => 'Registra alimentos hoy', 'texto' => 'Agrega tus comidas para recibir recomendaciones reales.'];
        } else {
            $porcentaje = $totales->calorias / max(1, $perfil->calorias_objetivo);
            $recomendaciones[] = ['titulo' => 'Objetivo calorico', 'texto' => $porcentaje < 0.8 ? 'Tu consumo esta bajo, intenta agregar alimentos nutritivos.' : ($porcentaje <= 1.1 ? 'Vas bien con tu objetivo diario.' : 'Superaste tu objetivo calorico, revisa tus porciones.')];
            if ($totales->proteinas < 50) {
                $recomendaciones[] = ['titulo' => 'Proteinas', 'texto' => 'Tus proteinas estan bajas; puedes incluir huevos, pollo, yogurt natural o carne.'];
            }
            if ($totales->carbohidratos > 300) {
                $recomendaciones[] = ['titulo' => 'Carbohidratos', 'texto' => 'Tus carbohidratos estan altos; balancea con verduras y proteinas.'];
            }
            if ($totales->grasas > 80) {
                $recomendaciones[] = ['titulo' => 'Grasas', 'texto' => 'Tus grasas estan altas; reduce alimentos muy grasos y revisa porciones.'];
            }
        }

        return view('recomendaciones.index', compact('perfil', 'totales', 'recomendaciones'));
    }
}
