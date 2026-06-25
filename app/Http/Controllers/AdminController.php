<?php

namespace App\Http\Controllers;

use App\Models\Alimento;
use App\Models\CategoriaAlimento;
use App\Models\PerfilNutricional;
use App\Models\RegistroConsumo;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $adminEmail = config('nutritrack.admin_email');
        $totalUsuarios = Usuario::where('correo', '!=', $adminEmail)->count();
        $usuariosConPerfil = PerfilNutricional::whereHas('usuario', fn ($q) => $q->where('correo', '!=', $adminEmail))->count();
        $totalRegistros = RegistroConsumo::whereHas('usuario', fn ($q) => $q->where('correo', '!=', $adminEmail))->count();
        $usuariosActivos = RegistroConsumo::whereHas('usuario', fn ($q) => $q->where('correo', '!=', $adminEmail))->distinct('id_usuario')->count('id_usuario');
        $totalAlimentos = Alimento::count();
        $totalCategorias = CategoriaAlimento::count();

        $nutrientes = RegistroConsumo::selectRaw('
                COALESCE(SUM(alimento.calorias * registro_consumo.cantidad_gramos / alimento.porcion_gramos), 0) as calorias,
                COALESCE(SUM(alimento.proteinas * registro_consumo.cantidad_gramos / alimento.porcion_gramos), 0) as proteinas,
                COALESCE(SUM(alimento.carbohidratos * registro_consumo.cantidad_gramos / alimento.porcion_gramos), 0) as carbohidratos,
                COALESCE(SUM(alimento.grasas * registro_consumo.cantidad_gramos / alimento.porcion_gramos), 0) as grasas
            ')
            ->join('alimento', 'registro_consumo.id_alimento', '=', 'alimento.id_alimento')
            ->join('usuario', 'registro_consumo.id_usuario', '=', 'usuario.id_usuario')
            ->where('usuario.correo', '!=', $adminEmail)
            ->first();

        $registrosPorDia = RegistroConsumo::selectRaw('fecha_consumo, COUNT(*) as registros, COALESCE(SUM(alimento.calorias * cantidad_gramos / porcion_gramos), 0) as calorias')
            ->join('alimento', 'registro_consumo.id_alimento', '=', 'alimento.id_alimento')
            ->join('usuario', 'registro_consumo.id_usuario', '=', 'usuario.id_usuario')
            ->where('usuario.correo', '!=', $adminEmail)
            ->groupBy('fecha_consumo')
            ->orderByDesc('fecha_consumo')
            ->take(7)
            ->get();

        $promedioCalorias = $usuariosActivos > 0 ? $nutrientes->calorias / $usuariosActivos : 0;
        $porcentajePerfiles = $totalUsuarios > 0 ? round(($usuariosConPerfil / $totalUsuarios) * 100, 1) : 0;

        return view('admin.dashboard', compact(
            'totalUsuarios',
            'usuariosConPerfil',
            'porcentajePerfiles',
            'totalRegistros',
            'usuariosActivos',
            'totalAlimentos',
            'totalCategorias',
            'nutrientes',
            'registrosPorDia',
            'promedioCalorias'
        ));
    }
}
