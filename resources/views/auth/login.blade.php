@extends('layouts.guest')
@section('title','Iniciar Sesion')
@section('content')
<main class="auth-page"><section class="auth-card">
    <h1>Iniciar Sesion</h1>
    @if(session('success')) <div class="alert success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert error">{{ session('error') }}</div> @endif
    @if($errors->any()) <div class="alert error">{{ $errors->first() }}</div> @endif
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label>Correo</label><input type="email" name="correo" value="{{ old('correo') }}" required>
        <label>Contrasena</label><input type="password" name="contrasena" required>
        <button class="btn" style="width:100%;justify-content:center;margin-top:18px">Entrar</button>
    </form>
    <a href="{{ route('register') }}">Crear cuenta</a> · <a href="{{ route('landing') }}">Volver al inicio</a>
</section></main>
@endsection
