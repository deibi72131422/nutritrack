<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alimento extends Model
{
    protected $table = 'alimento';
    protected $primaryKey = 'id_alimento';
    public $timestamps = false;
    protected $fillable = ['id_categoria', 'nombre_alimento', 'porcion_gramos', 'calorias', 'proteinas', 'carbohidratos', 'grasas'];

    public function categoria()
    {
        return $this->belongsTo(CategoriaAlimento::class, 'id_categoria', 'id_categoria');
    }

    public function registrosConsumo()
    {
        return $this->hasMany(RegistroConsumo::class, 'id_alimento', 'id_alimento');
    }
}
