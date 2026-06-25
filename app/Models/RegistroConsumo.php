<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroConsumo extends Model
{
    protected $table = 'registro_consumo';
    protected $primaryKey = 'id_registro';
    public $timestamps = false;
    protected $fillable = ['id_usuario', 'id_alimento', 'fecha_consumo', 'tipo_comida', 'cantidad_gramos', 'observacion'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function alimento()
    {
        return $this->belongsTo(Alimento::class, 'id_alimento', 'id_alimento');
    }
}
