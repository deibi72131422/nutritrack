<div class="form-grid">
    <div><label>Alimento</label><select id="id_alimento" name="id_alimento" required>@foreach($alimentos as $a)<option value="{{ $a->id_alimento }}" data-porcion="{{ $a->porcion_gramos }}" data-calorias="{{ $a->calorias }}" data-proteinas="{{ $a->proteinas }}" data-carbohidratos="{{ $a->carbohidratos }}" data-grasas="{{ $a->grasas }}" @selected(old('id_alimento',$consumo->id_alimento ?? '')==$a->id_alimento)>{{ $a->nombre_alimento }}</option>@endforeach</select></div>
    <div><label>Fecha</label><input type="date" name="fecha_consumo" value="{{ old('fecha_consumo',$consumo->fecha_consumo ?? now()->toDateString()) }}" required></div>
    <div><label>Tipo comida</label><select name="tipo_comida" required>@foreach(['Desayuno','Almuerzo','Cena','Merienda'] as $t)<option @selected(old('tipo_comida',$consumo->tipo_comida ?? '')==$t)>{{ $t }}</option>@endforeach</select></div>
    <div><label>Cantidad gramos</label><input id="cantidad_gramos" type="number" step="0.01" name="cantidad_gramos" value="{{ old('cantidad_gramos',$consumo->cantidad_gramos ?? '') }}" required></div>
</div>
<label>Observacion</label><textarea name="observacion">{{ old('observacion',$consumo->observacion ?? '') }}</textarea>
<div class="card" style="margin-top:18px"><h3>Resumen nutricional estimado</h3><p id="resumen">Selecciona alimento y cantidad.</p></div>
@push('scripts')
<script>
function resumenConsumo(){
 const s=document.getElementById('id_alimento'),o=s.options[s.selectedIndex],g=+document.getElementById('cantidad_gramos').value,p=+o.dataset.porcion||1;
 if(!g){document.getElementById('resumen').textContent='Selecciona alimento y cantidad.';return}
 const calc=n=>((+o.dataset[n])*g/p).toFixed(1);
 document.getElementById('resumen').textContent=`Calorias: ${calc('calorias')} kcal | Proteinas: ${calc('proteinas')} g | Carbohidratos: ${calc('carbohidratos')} g | Grasas: ${calc('grasas')} g`;
}
document.getElementById('id_alimento').addEventListener('change',resumenConsumo);document.getElementById('cantidad_gramos').addEventListener('input',resumenConsumo);resumenConsumo();
</script>
@endpush
