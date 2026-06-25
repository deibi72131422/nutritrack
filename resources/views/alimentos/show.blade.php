@extends('layouts.app')
@section('title','Detalle Alimento')
@section('content')
<div class="card"><h1>{{ $alimento->nombre_alimento }}</h1><p><strong>Categoria:</strong> {{ $alimento->categoria->nombre_categoria }}</p><p><strong>Porcion:</strong> {{ $alimento->porcion_gramos }} g</p><p><strong>Calorias:</strong> {{ $alimento->calorias }} · <strong>Proteinas:</strong> {{ $alimento->proteinas }} g · <strong>Carbohidratos:</strong> {{ $alimento->carbohidratos }} g · <strong>Grasas:</strong> {{ $alimento->grasas }} g</p><div class="actions"><a class="btn" href="{{ route('alimentos.edit',$alimento) }}">Editar</a><a class="btn secondary" href="{{ route('alimentos.index') }}">Volver</a></div></div>
@endsection
