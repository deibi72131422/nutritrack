@extends('layouts.app')
@section('title','Recomendaciones')
@section('content')
<div class="page-head"><h1>Recomendaciones automaticas</h1><a class="btn secondary" href="{{ route('perfil.index') }}">Perfil</a></div>
<div class="stats">
    <div class="stat"><span>Calorias hoy</span><strong>{{ number_format($totales->calorias,1) }}</strong></div>
    <div class="stat"><span>Proteinas</span><strong>{{ number_format($totales->proteinas,1) }} g</strong></div>
    <div class="stat"><span>Carbohidratos</span><strong>{{ number_format($totales->carbohidratos,1) }} g</strong></div>
    <div class="stat"><span>Grasas</span><strong>{{ number_format($totales->grasas,1) }} g</strong></div>
</div>
<div class="grid" style="margin-top:18px">
@foreach($recomendaciones as $rec)
    <div class="card"><h3>{{ $rec['titulo'] }}</h3><p>{{ $rec['texto'] }}</p></div>
@endforeach
</div>
@endsection
