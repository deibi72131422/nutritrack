@extends('layouts.guest')
@section('title','NutriTrack')
@section('content')
<header class="hero">
    <div class="container">
        <h1>NutriTrack</h1>
        <p><strong>Controla tu alimentacion, mejora tu salud</strong></p>
        <p>Plataforma web SaaS para registrar alimentos, calcular calorias y macronutrientes, y crear habitos nutricionales informados con datos adaptados al contexto boliviano.</p>
        <div class="grid hero-plans">
            <div class="card">
                <span class="badge">Basico</span>
                <h3>Plan Personal</h3>
                <strong class="price">Bs 30 / mes</strong>
                <p class="muted">Registro diario de comidas, calorias y macronutrientes para uso individual.</p>
            </div>
            <div class="card">
                <span class="badge">Popular</span>
                <h3>Plan Pro</h3>
                <strong class="price">Bs 60 / mes</strong>
                <p class="muted">Perfil nutricional, reportes semanales y recomendaciones automaticas.</p>
            </div>
            <div class="card">
                <span class="badge">Ejecutivo</span>
                <h3>Plan Empresa</h3>
                <strong class="price">Bs 120 / mes</strong>
                <p class="muted">Metricas globales, usuarios activos y panel administrativo ejecutivo.</p>
            </div>
        </div>
        <div class="hero-actions">
            <a class="btn aqua" href="{{ route('login') }}">Iniciar Sesion</a>
            <a class="btn secondary" href="{{ route('register') }}">Registrarse</a>
        </div>
    </div>
</header>
<section class="section"><div class="container">
    <h2>Beneficios</h2>
    <div class="grid">
        @foreach(['Registro de consumo diario','Control de calorias','Seguimiento de macronutrientes','Perfil nutricional personalizado','Reportes diarios y semanales'] as $beneficio)
            <div class="card"><h3>{{ $beneficio }}</h3><p class="muted">Datos reales desde MySQL para acompanar decisiones alimenticias.</p></div>
        @endforeach
    </div>
</div></section>
<section class="section problem"><div class="container">
    <h2>Problema que resolvemos</h2>
    <div class="card"><h3>Problema central</h3><p>Una proporcion significativa de la poblacion boliviana no controla ni conoce su consumo calorico diario ni sus requerimientos nutricionales personalizados, generando desequilibrios alimenticios sostenidos con consecuencias directas para la salud publica.</p></div>
    <div class="grid" style="margin-top:18px">
        <div class="card"><h3>Causas</h3><p>Falta de herramientas digitales accesibles, desconocimiento de necesidades caloricas, bajo acceso a nutricionistas y poca educacion nutricional formal.</p></div>
        <div class="card"><h3>Efectos</h3><p>Sobrepeso, mayor gasto en salud, deterioro del rendimiento, abandono de dietas y desnutricion oculta.</p></div>
    </div>
</div></section>
<section class="section"><div class="container">
    <h2>Como funciona</h2>
    <div class="grid">
        @foreach(['Crea tu cuenta','Configura tu perfil nutricional','Registra tus alimentos','Revisa tus reportes'] as $i => $paso)
            <div class="card"><span class="badge">{{ $i + 1 }}</span><h3>{{ $paso }}</h3></div>
        @endforeach
    </div>
</div></section>
<footer class="footer"><div class="container">NutriTrack - Matias Ruiz, Deibi Cruz, Sebastian Eguez</div></footer>
@endsection
