@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="page-head"><div><h1>Bienvenido, {{ session('nombre') }}</h1><p class="muted">Resumen nutricional del dia actual.</p></div><a class="btn" href="{{ route('consumo.create') }}">Registrar consumo</a></div>
@if(!$perfil)<div class="alert error">Todavia no tienes perfil nutricional. <a href="{{ route('perfil.index') }}">Crealo aqui</a>.</div>@endif
<div class="stats">
    <div class="stat"><span>Calorias hoy</span><strong>{{ number_format($totales->calorias,1) }}</strong></div>
    <div class="stat"><span>Proteinas</span><strong>{{ number_format($totales->proteinas,1) }} g</strong></div>
    <div class="stat"><span>Carbohidratos</span><strong>{{ number_format($totales->carbohidratos,1) }} g</strong></div>
    <div class="stat"><span>Grasas</span><strong>{{ number_format($totales->grasas,1) }} g</strong></div>
    <div class="stat"><span>Objetivo</span><strong>{{ $objetivo ?: 'Sin perfil' }}</strong></div>
</div>
<div class="card" style="margin-top:18px"><h3>Avance del dia: {{ $avance }}%</h3><div class="progress"><span style="width:{{ $avance }}%"></span></div></div>
<div class="grid" style="margin-top:18px">
    <div class="card"><h3>Ultimos 5 registros</h3>
        @forelse($ultimosRegistros as $registro)
            <p><strong>{{ $registro->alimento->nombre_alimento }}</strong> - {{ $registro->cantidad_gramos }} g, {{ $registro->tipo_comida }} ({{ $registro->fecha_consumo }})</p>
        @empty <p class="muted">No tiene registros de consumo.</p> @endforelse
    </div>
    <div class="card"><h3>Alimentos mas consumidos</h3>
        @forelse($masConsumidos as $item)
            <p><strong>{{ $item->nombre_alimento }}</strong> - {{ $item->veces }} veces, {{ $item->total_gramos }} g</p>
        @empty <p class="muted">No hay datos suficientes.</p> @endforelse
    </div>
</div>
@endsection
