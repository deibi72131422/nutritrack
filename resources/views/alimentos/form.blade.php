<div class="form-grid">
    <div><label>Categoria</label><select name="id_categoria" required>@foreach($categorias as $c)<option value="{{ $c->id_categoria }}" @selected(old('id_categoria',$alimento->id_categoria ?? '')==$c->id_categoria)>{{ $c->nombre_categoria }}</option>@endforeach</select></div>
    <div><label>Nombre alimento</label><input name="nombre_alimento" value="{{ old('nombre_alimento',$alimento->nombre_alimento ?? '') }}" required></div>
    <div><label>Porcion gramos</label><input type="number" step="0.01" name="porcion_gramos" value="{{ old('porcion_gramos',$alimento->porcion_gramos ?? '') }}" required></div>
    <div><label>Calorias</label><input type="number" step="0.01" name="calorias" value="{{ old('calorias',$alimento->calorias ?? '') }}" required></div>
    <div><label>Proteinas</label><input type="number" step="0.01" name="proteinas" value="{{ old('proteinas',$alimento->proteinas ?? '') }}" required></div>
    <div><label>Carbohidratos</label><input type="number" step="0.01" name="carbohidratos" value="{{ old('carbohidratos',$alimento->carbohidratos ?? '') }}" required></div>
    <div><label>Grasas</label><input type="number" step="0.01" name="grasas" value="{{ old('grasas',$alimento->grasas ?? '') }}" required></div>
</div>
