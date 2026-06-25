@extends('layouts.app')
@section('title','Crear Alimento')
@section('content')
<form class="card" method="POST" action="{{ route('alimentos.store') }}">@csrf @include('alimentos.form')<div class="actions" style="margin-top:18px"><button class="btn">Guardar</button><a class="btn secondary" href="{{ route('alimentos.index') }}">Cancelar</a></div></form>
@endsection
