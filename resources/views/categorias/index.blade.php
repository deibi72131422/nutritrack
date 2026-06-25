@extends('layouts.app')
@section('title','Categorias')
@section('content')
<div class="page-head"><h1>Categorias</h1><a class="btn" href="{{ route('categorias.create') }}">Nueva categoria</a></div>
<div class="table-wrap"><table><thead><tr><th>Nombre</th><th>Descripcion</th><th>Alimentos</th><th>Acciones</th></tr></thead><tbody>
@forelse($categorias as $categoria)<tr><td>{{ $categoria->nombre_categoria }}</td><td>{{ $categoria->descripcion }}</td><td>{{ $categoria->alimentos_count }}</td><td class="actions"><a class="btn secondary" href="{{ route('categorias.show',$categoria) }}">Ver</a><a class="btn" href="{{ route('categorias.edit',$categoria) }}">Editar</a><form method="POST" action="{{ route('categorias.destroy',$categoria) }}">@csrf @method('DELETE')<button class="btn danger">Eliminar</button></form></td></tr>@empty<tr><td colspan="4">Sin categorias.</td></tr>@endforelse
</tbody></table></div>{{ $categorias->links() }}
@endsection
