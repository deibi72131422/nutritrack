<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;
    protected $fillable = ['nombre', 'correo', 'contrasena', 'fecha_registro'];

    public function perfilNutricional()
    {
        return $this->hasOne(PerfilNutricional::class, 'id_usuario', 'id_usuario');
    }

    public function registrosConsumo()
    {
        return $this->hasMany(RegistroConsumo::class, 'id_usuario', 'id_usuario');
    }
}
