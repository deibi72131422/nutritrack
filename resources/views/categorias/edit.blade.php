@extends('layouts.app')
@section('title','Editar Categoria')
@section('content')
<form class="card" method="POST" action="{{ route('categorias.update',$categoria) }}">@csrf @method('PUT')
    <label>Nombre categoria</label><input name="nombre_categoria" value="{{ old('nombre_categoria',$categoria->nombre_categoria) }}" required>
    <label>Descripcion</label><textarea name="descripcion">{{ old('descripcion',$categoria->descripcion) }}</textarea>
    <div class="actions" style="margin-top:18px"><button class="btn">Actualizar</button><a class="btn secondary" href="{{ route('categorias.index') }}">Cancelar</a></div>
</form>
@endsection
