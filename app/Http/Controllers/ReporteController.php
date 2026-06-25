<?php

namespace App\Http\Controllers;

use App\Models\PerfilNutricional;
use App\Models\RegistroConsumo;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $idUsuario = $request->session()->get('id_usuario');
        $fecha = $request->get('fecha', now()->toDateString());
        $perfil = PerfilNutricional::where('id_usuario', $idUsuario)->first();
        $registrosDia = RegistroConsumo::with('alimento')->where('id_usuario', $idUsuario)->whereDate('fecha_consumo', $fecha)->get();
        $diario = $this->totales($idUsuario, $fecha, $fecha)->first();
        $objetivo = $perfil?->calorias_objetivo ?? 0;
        $estado = 'Bajo consumo';
        if ($objetivo > 0 && $diario->calorias >= $objetivo * 0.8 && $diario->calorias <= $objetivo * 1.1) {
            $estado = 'En rango';
        } elseif ($objetivo > 0 && $diario->calorias > $objetivo * 1.1) {
            $estado = 'Sobrepasado';
        }

        $inicio = Carbon::parse($fecha)->subDays(6)->toDateString();
        $semanal = $this->totalesBase($idUsuario, $inicio, $fecha)
            ->selectRaw('registro_consumo.fecha_consumo, COALESCE(SUM(alimento.calorias * cantidad_gramos / porcion_gramos), 0) as calorias, COALESCE(SUM(alimento.proteinas * cantidad_gramos / porcion_gramos), 0) as proteinas, COALESCE(SUM(alimento.carbohidratos * cantidad_gramos / porcion_gramos), 0) as carbohidratos, COALESCE(SUM(alimento.grasas * cantidad_gramos / porcion_gramos), 0) as grasas')
            ->groupBy('registro_consumo.fecha_consumo')
            ->orderBy('registro_consumo.fecha_consumo')
            ->get();
        $totalSemanal = (object) [
            'calorias' => $semanal->sum('calorias'),
            'proteinas' => $semanal->sum('proteinas'),
            'carbohidratos' => $semanal->sum('carbohidratos'),
            'grasas' => $semanal->sum('grasas'),
        ];
        $porTipo = $this->totalesBase($idUsuario, $inicio, $fecha)
            ->selectRaw('registro_consumo.tipo_comida, COALESCE(SUM(alimento.calorias * cantidad_gramos / porcion_gramos), 0) as calorias, COALESCE(SUM(alimento.proteinas * cantidad_gramos / porcion_gramos), 0) as proteinas, COALESCE(SUM(alimento.carbohidratos * cantidad_gramos / porcion_gramos), 0) as carbohidratos, COALESCE(SUM(alimento.grasas * cantidad_gramos / porcion_gramos), 0) as grasas')
            ->groupBy('registro_consumo.tipo_comida')
            ->get();
        $topAlimentos = RegistroConsumo::select('alimento.nombre_alimento', DB::raw('SUM(cantidad_gramos) as total_gramos'), DB::raw('COUNT(*) as veces'))
            ->join('alimento', 'registro_consumo.id_alimento', '=', 'alimento.id_alimento')
            ->where('id_usuario', $idUsuario)
            ->groupBy('alimento.nombre_alimento')
            ->orderByDesc('total_gramos')
            ->take(5)
            ->get();

        return view('reportes.index', compact('fecha', 'perfil', 'registrosDia', 'diario', 'estado', 'semanal', 'totalSemanal', 'porTipo', 'topAlimentos'));
    }

    private function totales(int $idUsuario, string $desde, string $hasta)
    {
        return $this->totalesBase($idUsuario, $desde, $hasta)
            ->selectRaw('
                COALESCE(SUM(alimento.calorias * cantidad_gramos / porcion_gramos), 0) as calorias,
                COALESCE(SUM(alimento.proteinas * cantidad_gramos / porcion_gramos), 0) as proteinas,
                COALESCE(SUM(alimento.carbohidratos * cantidad_gramos / porcion_gramos), 0) as carbohidratos,
                COALESCE(SUM(alimento.grasas * cantidad_gramos / porcion_gramos), 0) as grasas
            ');
    }

    private function totalesBase(int $idUsuario, string $desde, string $hasta)
    {
        return RegistroConsumo::query()
            ->join('alimento', 'registro_consumo.id_alimento', '=', 'alimento.id_alimento')
            ->where('registro_consumo.id_usuario', $idUsuario)
            ->whereBetween('registro_consumo.fecha_consumo', [$desde, $hasta]);
    }
}
