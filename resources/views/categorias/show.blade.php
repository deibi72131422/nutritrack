@extends('layouts.app')
@section('title','Detalle Categoria')
@section('content')
<div class="card"><h1>{{ $categoria->nombre_categoria }}</h1><p>{{ $categoria->descripcion }}</p><h3>Alimentos relacionados</h3>@forelse($categoria->alimentos as $alimento)<p>{{ $alimento->nombre_alimento }}</p>@empty<p class="muted">Sin alimentos relacionados.</p>@endforelse<div class="actions"><a class="btn" href="{{ route('categorias.edit',$categoria) }}">Editar</a><a class="btn secondary" href="{{ route('categorias.index') }}">Volver</a></div></div>
@endsection
