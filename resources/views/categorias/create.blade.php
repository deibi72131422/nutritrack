@extends('layouts.app')
@section('title','Crear Categoria')
@section('content')
<form class="card" method="POST" action="{{ route('categorias.store') }}">@csrf
    <label>Nombre categoria</label><input name="nombre_categoria" value="{{ old('nombre_categoria') }}" required>
    <label>Descripcion</label><textarea name="descripcion">{{ old('descripcion') }}</textarea>
    <div class="actions" style="margin-top:18px"><button class="btn">Guardar</button><a class="btn secondary" href="{{ route('categorias.index') }}">Cancelar</a></div>
</form>
@endsection
