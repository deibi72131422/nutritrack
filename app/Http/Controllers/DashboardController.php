<?php

namespace App\Http\Controllers;

use App\Models\PerfilNutricional;
use App\Models\RegistroConsumo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $idUsuario = $request->session()->get('id_usuario');
        $hoy = now()->toDateString();
        $perfil = PerfilNutricional::where('id_usuario', $idUsuario)->first();

        $totales = $this->totalesPorFecha($idUsuario, $hoy);
        $ultimosRegistros = RegistroConsumo::with('alimento')
            ->where('id_usuario', $idUsuario)
            ->orderByDesc('fecha_consumo')
            ->orderByDesc('id_registro')
            ->take(5)
            ->get();

        $masConsumidos = RegistroConsumo::select('alimento.nombre_alimento', DB::raw('SUM(registro_consumo.cantidad_gramos) as total_gramos'), DB::raw('COUNT(*) as veces'))
            ->join('alimento', 'registro_consumo.id_alimento', '=', 'alimento.id_alimento')
            ->where('registro_consumo.id_usuario', $idUsuario)
            ->groupBy('alimento.nombre_alimento')
            ->orderByDesc('veces')
            ->take(5)
            ->get();

        $objetivo = $perfil?->calorias_objetivo ?? 0;
        $avance = $objetivo > 0 ? min(100, round(($totales->calorias / $objetivo) * 100, 1)) : 0;

        return view('dashboard.index', compact('perfil', 'totales', 'ultimosRegistros', 'masConsumidos', 'objetivo', 'avance'));
    }

    private function totalesPorFecha(int $idUsuario, string $fecha)
    {
        return RegistroConsumo::selectRaw('
                COALESCE(SUM(alimento.calorias * registro_consumo.cantidad_gramos / alimento.porcion_gramos), 0) as calorias,
                COALESCE(SUM(alimento.proteinas * registro_consumo.cantidad_gramos / alimento.porcion_gramos), 0) as proteinas,
                COALESCE(SUM(alimento.carbohidratos * registro_consumo.cantidad_gramos / alimento.porcion_gramos), 0) as carbohidratos,
                COALESCE(SUM(alimento.grasas * registro_consumo.cantidad_gramos / alimento.porcion_gramos), 0) as grasas
            ')
            ->join('alimento', 'registro_consumo.id_alimento', '=', 'alimento.id_alimento')
            ->where('registro_consumo.id_usuario', $idUsuario)
            ->whereDate('registro_consumo.fecha_consumo', $fecha)
            ->first();
    }
}
