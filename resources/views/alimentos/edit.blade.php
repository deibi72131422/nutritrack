@extends('layouts.app')
@section('title','Editar Alimento')
@section('content')
<form class="card" method="POST" action="{{ route('alimentos.update',$alimento) }}">@csrf @method('PUT') @include('alimentos.form')<div class="actions" style="margin-top:18px"><button class="btn">Actualizar</button><a class="btn secondary" href="{{ route('alimentos.index') }}">Cancelar</a></div></form>
@endsection
