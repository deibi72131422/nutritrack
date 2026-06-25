<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'NutriTrack')</title>
    <link rel="stylesheet" href="{{ asset('css/nutritrack.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="logo">NutriTrack</div>
        <div class="muted" style="color:#dbe9d0">SaaS nutricional</div>
        <div class="user-box">
            <strong>{{ session('nombre') }}</strong><br>
            <small>{{ session('correo') }}</small><br>
            <span class="badge">{{ session('rol') === 'admin' ? 'Administrador ejecutivo' : 'Usuario' }}</span>
        </div>
        <nav class="menu">
            @if(session('rol') === 'admin')
                <a href="{{ route('admin.dashboard') }}">Panel Ejecutivo</a>
                <a href="{{ route('usuarios.index') }}">Usuarios</a>
            @else
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('categorias.index') }}">Categorias</a>
                <a href="{{ route('alimentos.index') }}">Alimentos</a>
                <a href="{{ route('perfil.index') }}">Perfil Nutricional</a>
                <a href="{{ route('consumo.index') }}">Registro de Consumo</a>
                <a href="{{ route('reportes.index') }}">Reportes</a>
                <a href="{{ route('recomendaciones.index') }}">Recomendaciones</a>
                <a href="{{ route('about.index') }}">Informacion del Proyecto</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Cerrar Sesion</button></form>
        </nav>
    </aside>
    <main class="main">
        <header class="topbar">
            <strong>@yield('title', 'NutriTrack')</strong>
            <span class="badge">{{ now()->format('d/m/Y') }}</span>
        </header>
        <section class="content">
            @if(session('success')) <div class="alert success">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="alert error">{{ session('error') }}</div> @endif
            @if($errors->any()) <div class="alert error">{{ $errors->first() }}</div> @endif
            @yield('content')
        </section>
    </main>
</div>
@stack('scripts')
</body>
</html>
