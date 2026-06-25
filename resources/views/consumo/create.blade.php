@extends('layouts.app')
@section('title','Crear Consumo')
@section('content')
<form class="card" method="POST" action="{{ route('consumo.store') }}">@csrf @include('consumo.form')<div class="actions" style="margin-top:18px"><button class="btn">Guardar</button><a class="btn secondary" href="{{ route('consumo.index') }}">Cancelar</a></div></form>
@endsection
