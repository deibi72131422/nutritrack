@extends('layouts.app')
@section('title','Usuarios')
@section('content')
<div class="page-head"><h1>Usuarios</h1><a class="btn" href="{{ route('usuarios.create') }}">Nuevo usuario</a></div>
<div class="table-wrap"><table><thead><tr><th>Nombre</th><th>Correo</th><th>Fecha</th><th>Datos</th><th>Acciones</th></tr></thead><tbody>
@forelse($usuarios as $usuario)<tr><td>{{ $usuario->nombre }}</td><td>{{ $usuario->correo }}</td><td>{{ $usuario->fecha_registro }}</td><td>{{ $usuario->registros_consumo_count }} consumos</td><td class="actions"><a class="btn secondary" href="{{ route('usuarios.show',$usuario) }}">Ver</a><a class="btn" href="{{ route('usuarios.edit',$usuario) }}">Editar</a><form method="POST" action="{{ route('usuarios.destroy',$usuario) }}">@csrf @method('DELETE')<button class="btn danger">Eliminar</button></form></td></tr>@empty<tr><td colspan="5">Sin usuarios.</td></tr>@endforelse
</tbody></table></div>{{ $usuarios->links() }}
@endsection
