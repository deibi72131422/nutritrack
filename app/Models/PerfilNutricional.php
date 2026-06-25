<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerfilNutricional extends Model
{
    protected $table = 'perfil_nutricional';
    protected $primaryKey = 'id_perfil';
    public $timestamps = false;
    protected $fillable = ['id_usuario', 'edad', 'sexo', 'peso_kg', 'altura_cm', 'nivel_actividad', 'objetivo', 'calorias_objetivo'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
