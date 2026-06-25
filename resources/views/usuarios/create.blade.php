@extends('layouts.app')
@section('title','Crear Usuario')
@section('content')
<form class="card" method="POST" action="{{ route('usuarios.store') }}">@csrf
    <div class="form-grid"><div><label>Nombre</label><input name="nombre" value="{{ old('nombre') }}" required></div><div><label>Correo</label><input type="email" name="correo" value="{{ old('correo') }}" required></div><div><label>Contrasena</label><input type="password" name="contrasena" required></div></div>
    <div class="actions" style="margin-top:18px"><button class="btn">Guardar</button><a class="btn secondary" href="{{ route('usuarios.index') }}">Cancelar</a></div>
</form>
@endsection
