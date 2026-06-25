@extends('layouts.app')
@section('title','Detalle Usuario')
@section('content')
<div class="card"><h1>{{ $usuario->nombre }}</h1><p><strong>Correo:</strong> {{ $usuario->correo }}</p><p><strong>Fecha registro:</strong> {{ $usuario->fecha_registro }}</p><p><strong>Perfil:</strong> {{ $usuario->perfilNutricional ? 'Registrado' : 'Sin perfil' }}</p><p><strong>Consumos:</strong> {{ $usuario->registrosConsumo->count() }}</p><div class="actions"><a class="btn" href="{{ route('usuarios.edit',$usuario) }}">Editar</a><a class="btn secondary" href="{{ route('usuarios.index') }}">Volver</a></div></div>
@endsection
