@extends('layouts.app')
@section('title','Reportes')
@section('content')
<div class="page-head"><h1>Reportes nutricionales</h1></div>
<form class="card" method="GET"><label>Fecha del reporte diario</label><div class="actions"><input type="date" name="fecha" value="{{ $fecha }}"><button class="btn">Consultar</button></div></form>
<div class="stats" style="margin-top:18px">
    <div class="stat"><span>Total calorias</span><strong>{{ number_format($diario->calorias,1) }}</strong></div>
    <div class="stat"><span>Proteinas</span><strong>{{ number_format($diario->proteinas,1) }} g</strong></div>
    <div class="stat"><span>Carbohidratos</span><strong>{{ number_format($diario->carbohidratos,1) }} g</strong></div>
    <div class="stat"><span>Grasas</span><strong>{{ number_format($diario->grasas,1) }} g</strong></div>
    <div class="stat"><span>Estado</span><strong>{{ $estado }}</strong></div>
</div>
<div class="grid" style="margin-top:18px">
    <div class="card"><h3>Registros del dia</h3>@forelse($registrosDia as $r)<p>{{ $r->tipo_comida }} - <strong>{{ $r->alimento->nombre_alimento }}</strong>, {{ $r->cantidad_gramos }} g</p>@empty<p class="muted">Sin registros para esta fecha.</p>@endforelse</div>
    <div class="card"><h3>Top 5 alimentos</h3>@forelse($topAlimentos as $a)<p>{{ $a->nombre_alimento }} - {{ $a->total_gramos }} g ({{ $a->veces }} veces)</p>@empty<p class="muted">Sin datos.</p>@endforelse</div>
</div>
<div class="card" style="margin-top:18px"><h3>Reporte semanal</h3><div class="table-wrap"><table><thead><tr><th>Fecha</th><th>Calorias</th><th>Proteinas</th><th>Carbohidratos</th><th>Grasas</th></tr></thead><tbody>@forelse($semanal as $d)<tr><td>{{ $d->fecha_consumo }}</td><td>{{ number_format($d->calorias,1) }}</td><td>{{ number_format($d->proteinas,1) }}</td><td>{{ number_format($d->carbohidratos,1) }}</td><td>{{ number_format($d->grasas,1) }}</td></tr>@empty<tr><td colspan="5">Sin datos.</td></tr>@endforelse</tbody></table></div><p><strong>Total semanal:</strong> {{ number_format($totalSemanal->calorias,1) }} kcal · <strong>Promedio diario:</strong> {{ number_format($totalSemanal->calorias/7,1) }} kcal</p></div>
<div class="card" style="margin-top:18px"><h3>Por tipo de comida</h3><div class="table-wrap"><table><thead><tr><th>Tipo</th><th>Calorias</th><th>Proteinas</th><th>Carbohidratos</th><th>Grasas</th></tr></thead><tbody>@forelse($porTipo as $t)<tr><td>{{ $t->tipo_comida }}</td><td>{{ number_format($t->calorias,1) }}</td><td>{{ number_format($t->proteinas,1) }}</td><td>{{ number_format($t->carbohidratos,1) }}</td><td>{{ number_format($t->grasas,1) }}</td></tr>@empty<tr><td colspan="5">Sin datos.</td></tr>@endforelse</tbody></table></div></div>
@endsection
