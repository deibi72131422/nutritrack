<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaAlimento extends Model
{
    protected $table = 'categoria_alimento';
    protected $primaryKey = 'id_categoria';
    public $timestamps = false;
    protected $fillable = ['nombre_categoria', 'descripcion'];

    public function alimentos()
    {
        return $this->hasMany(Alimento::class, 'id_categoria', 'id_categoria');
    }
}
