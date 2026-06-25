@extends('layouts.guest')
@section('title','Registrarse')
@section('content')
<main class="auth-page"><section class="auth-card">
    <h1>Crear cuenta</h1>
    @if($errors->any()) <div class="alert error">{{ $errors->first() }}</div> @endif
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <label>Nombre</label><input name="nombre" value="{{ old('nombre') }}" required>
        <label>Correo</label><input type="email" name="correo" value="{{ old('correo') }}" required>
        <label>Contrasena</label><input type="password" name="contrasena" required>
        <label>Confirmar contrasena</label><input type="password" name="contrasena_confirmation" required>
        <button class="btn" style="width:100%;justify-content:center;margin-top:18px">Registrarse</button>
    </form>
    <p><a href="{{ route('login') }}">Ya tengo cuenta</a> · <a href="{{ route('landing') }}">Volver al inicio</a></p>
</section></main>
@endsection
