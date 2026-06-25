@extends('layouts.app')
@section('title','Panel Ejecutivo')
@section('content')
<div class="page-head">
    <div>
        <h1>Panel ejecutivo</h1>
        <p class="muted">Indicadores globales del SaaS. Esta cuenta no gestiona alimentos, comidas ni datos personales de consumo.</p>
    </div>
</div>

<div class="stats">
    <div class="stat"><span>Usuarios registrados</span><strong>{{ $totalUsuarios }}</strong></div>
    <div class="stat"><span>Usuarios activos</span><strong>{{ $usuariosActivos }}</strong></div>
    <div class="stat"><span>Perfiles completos</span><strong>{{ $usuariosConPerfil }}</strong></div>
    <div class="stat"><span>% con perfil</span><strong>{{ $porcentajePerfiles }}%</strong></div>
    <div class="stat"><span>Registros de consumo</span><strong>{{ $totalRegistros }}</strong></div>
    <div class="stat"><span>Promedio kcal por usuario activo</span><strong>{{ number_format($promedioCalorias, 1) }}</strong></div>
    <div class="stat"><span>Alimentos en catalogo</span><strong>{{ $totalAlimentos }}</strong></div>
    <div class="stat"><span>Categorias</span><strong>{{ $totalCategorias }}</strong></div>
</div>

<div class="grid" style="margin-top:18px">
    <div class="card">
        <h3>Consumo nutricional global</h3>
        <p><strong>Calorias:</strong> {{ number_format($nutrientes->calorias, 1) }} kcal</p>
        <p><strong>Proteinas:</strong> {{ number_format($nutrientes->proteinas, 1) }} g</p>
        <p><strong>Carbohidratos:</strong> {{ number_format($nutrientes->carbohidratos, 1) }} g</p>
        <p><strong>Grasas:</strong> {{ number_format($nutrientes->grasas, 1) }} g</p>
    </div>
    <div class="card">
        <h3>Actividad de los ultimos dias</h3>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Fecha</th><th>Registros</th><th>Calorias globales</th></tr></thead>
                <tbody>
                @forelse($registrosPorDia as $dia)
                    <tr><td>{{ $dia->fecha_consumo }}</td><td>{{ $dia->registros }}</td><td>{{ number_format($dia->calorias, 1) }}</td></tr>
                @empty
                    <tr><td colspan="3">Sin actividad registrada.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
