@extends('layouts.app')
@section('title','Perfil Nutricional')
@section('content')
<div class="page-head"><h1>{{ $perfil ? 'Editar perfil' : 'Crear perfil' }}</h1></div>
<form class="card" method="POST" action="{{ $perfil ? route('perfil.update') : route('perfil.store') }}">
    @csrf @if($perfil) @method('PUT') @endif
    <div class="form-grid">
        <div><label>Edad</label><input id="edad" type="number" name="edad" value="{{ old('edad',$perfil->edad ?? '') }}" required></div>
        <div><label>Sexo</label><select id="sexo" name="sexo" required>@foreach(['Masculino','Femenino'] as $o)<option @selected(old('sexo',$perfil->sexo ?? '')==$o)>{{ $o }}</option>@endforeach</select></div>
        <div><label>Peso kg</label><input id="peso_kg" type="number" step="0.01" name="peso_kg" value="{{ old('peso_kg',$perfil->peso_kg ?? '') }}" required></div>
        <div><label>Altura cm</label><input id="altura_cm" type="number" step="0.01" name="altura_cm" value="{{ old('altura_cm',$perfil->altura_cm ?? '') }}" required></div>
        <div><label>Nivel actividad</label><select id="nivel_actividad" name="nivel_actividad" required>@foreach(['Sedentario','Ligero','Moderado','Alto'] as $o)<option @selected(old('nivel_actividad',$perfil->nivel_actividad ?? '')==$o)>{{ $o }}</option>@endforeach</select></div>
        <div><label>Objetivo</label><select id="objetivo" name="objetivo" required>@foreach(['Bajar grasa corporal','Mantener peso','Ganar masa muscular','Mejorar alimentacion','Controlar calorias'] as $o)<option @selected(old('objetivo',$perfil->objetivo ?? '')==$o)>{{ $o }}</option>@endforeach</select></div>
        <div><label>Calorias objetivo</label><input id="calorias_objetivo" type="number" name="calorias_objetivo" value="{{ old('calorias_objetivo',$perfil->calorias_objetivo ?? '') }}" readonly></div>
    </div>
    <div class="actions" style="margin-top:18px"><button type="button" class="btn secondary" onclick="calcular()">Calcular calorias recomendadas</button><button class="btn">Guardar perfil</button></div>
</form>
@push('scripts')
<script>
function calcular(){
 const edad=+document.getElementById('edad').value,peso=+document.getElementById('peso_kg').value,altura=+document.getElementById('altura_cm').value,sexo=document.getElementById('sexo').value,act=document.getElementById('nivel_actividad').value,obj=document.getElementById('objetivo').value;
 const mult={Sedentario:1.2,Ligero:1.375,Moderado:1.55,Alto:1.725},aj={'Bajar grasa corporal':-400,'Ganar masa muscular':300};
 if(!edad||!peso||!altura)return;
 const tmb=10*peso+6.25*altura-5*edad+(sexo==='Masculino'?5:-161);
 document.getElementById('calorias_objetivo').value=Math.max(0,Math.round(tmb*mult[act]+(aj[obj]||0)));
}
</script>
@endpush
@endsection
