@extends('layouts.app')
@section('title','Registro de Consumo')
@section('content')
<div class="page-head"><h1>Mis registros de consumo</h1><a class="btn" href="{{ route('consumo.create') }}">Nuevo registro</a></div>
<form class="card" method="GET"><div class="form-grid"><div><label>Fecha</label><input type="date" name="fecha" value="{{ request('fecha') }}"></div><div><label>Tipo de comida</label><select name="tipo_comida"><option value="">Todos</option>@foreach(['Desayuno','Almuerzo','Cena','Merienda'] as $t)<option @selected(request('tipo_comida')==$t)>{{ $t }}</option>@endforeach</select></div></div><button class="btn" style="margin-top:14px">Filtrar</button></form>
<div class="table-wrap" style="margin-top:18px"><table><thead><tr><th>Fecha</th><th>Tipo</th><th>Alimento</th><th>Cantidad</th><th>Observacion</th><th>Acciones</th></tr></thead><tbody>
@forelse($registros as $registro)<tr><td>{{ $registro->fecha_consumo }}</td><td>{{ $registro->tipo_comida }}</td><td>{{ $registro->alimento->nombre_alimento }}</td><td>{{ $registro->cantidad_gramos }} g</td><td>{{ $registro->observacion }}</td><td class="actions"><a class="btn secondary" href="{{ route('consumo.show',$registro) }}">Ver</a><a class="btn" href="{{ route('consumo.edit',$registro) }}">Editar</a><form method="POST" action="{{ route('consumo.destroy',$registro) }}">@csrf @method('DELETE')<button class="btn danger">Eliminar</button></form></td></tr>@empty<tr><td colspan="6">No tiene registros de consumo.</td></tr>@endforelse
</tbody></table></div>{{ $registros->links() }}
@endsection
