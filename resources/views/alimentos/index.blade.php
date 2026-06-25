@extends('layouts.app')
@section('title','Alimentos')
@section('content')
<div class="page-head"><h1>Alimentos</h1><a class="btn" href="{{ route('alimentos.create') }}">Nuevo alimento</a></div>
<form class="card" method="GET"><div class="form-grid"><div><label>Buscar</label><input name="buscar" value="{{ request('buscar') }}" placeholder="Nombre"></div><div><label>Categoria</label><select name="id_categoria"><option value="">Todas</option>@foreach($categorias as $c)<option value="{{ $c->id_categoria }}" @selected(request('id_categoria')==$c->id_categoria)>{{ $c->nombre_categoria }}</option>@endforeach</select></div></div><button class="btn" style="margin-top:14px">Filtrar</button></form>
<div class="table-wrap" style="margin-top:18px"><table><thead><tr><th>Alimento</th><th>Categoria</th><th>Porcion</th><th>Calorias</th><th>Proteinas</th><th>Carbohidratos</th><th>Grasas</th><th>Acciones</th></tr></thead><tbody>
@forelse($alimentos as $alimento)<tr><td>{{ $alimento->nombre_alimento }}</td><td>{{ $alimento->categoria->nombre_categoria }}</td><td>{{ $alimento->porcion_gramos }} g</td><td>{{ $alimento->calorias }}</td><td>{{ $alimento->proteinas }}</td><td>{{ $alimento->carbohidratos }}</td><td>{{ $alimento->grasas }}</td><td class="actions"><a class="btn secondary" href="{{ route('alimentos.show',$alimento) }}">Ver</a><a class="btn" href="{{ route('alimentos.edit',$alimento) }}">Editar</a><form method="POST" action="{{ route('alimentos.destroy',$alimento) }}">@csrf @method('DELETE')<button class="btn danger">Eliminar</button></form></td></tr>@empty<tr><td colspan="8">Sin alimentos.</td></tr>@endforelse
</tbody></table></div>{{ $alimentos->links() }}
@endsection
