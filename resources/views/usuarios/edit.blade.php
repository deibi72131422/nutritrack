@extends('layouts.app')
@section('title','Editar Usuario')
@section('content')
<form class="card" method="POST" action="{{ route('usuarios.update',$usuario) }}">@csrf @method('PUT')
    <div class="form-grid"><div><label>Nombre</label><input name="nombre" value="{{ old('nombre',$usuario->nombre) }}" required></div><div><label>Correo</label><input type="email" name="correo" value="{{ old('correo',$usuario->correo) }}" required></div><div><label>Nueva contrasena</label><input type="password" name="contrasena" placeholder="Dejar vacio para mantener"></div></div>
    <div class="actions" style="margin-top:18px"><button class="btn">Actualizar</button><a class="btn secondary" href="{{ route('usuarios.index') }}">Cancelar</a></div>
</form>
@endsection
