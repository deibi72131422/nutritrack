@extends('layouts.app')
@section('title','Editar Consumo')
@section('content')
<form class="card" method="POST" action="{{ route('consumo.update',$consumo) }}">@csrf @method('PUT') @include('consumo.form')<div class="actions" style="margin-top:18px"><button class="btn">Actualizar</button><a class="btn secondary" href="{{ route('consumo.index') }}">Cancelar</a></div></form>
@endsection
