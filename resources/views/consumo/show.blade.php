@extends('layouts.app')
@section('title','Detalle Consumo')
@section('content')
@php($a=$consumo->alimento)
@php($factor=$consumo->cantidad_gramos / max(1,$a->porcion_gramos))
<div class="card"><h1>{{ $a->nombre_alimento }}</h1><p><strong>Fecha:</strong> {{ $consumo->fecha_consumo }} · <strong>Tipo:</strong> {{ $consumo->tipo_comida }} · <strong>Cantidad:</strong> {{ $consumo->cantidad_gramos }} g</p><p>{{ $consumo->observacion }}</p><h3>Resumen nutricional</h3><p>Calorias: {{ number_format($a->calorias*$factor,1) }} kcal · Proteinas: {{ number_format($a->proteinas*$factor,1) }} g · Carbohidratos: {{ number_format($a->carbohidratos*$factor,1) }} g · Grasas: {{ number_format($a->grasas*$factor,1) }} g</p><div class="actions"><a class="btn" href="{{ route('consumo.edit',$consumo) }}">Editar</a><a class="btn secondary" href="{{ route('consumo.index') }}">Volver</a></div></div>
@endsection
