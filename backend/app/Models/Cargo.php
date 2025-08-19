<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    //
     protected $table = 'cargos';

    protected $fillable = [
        'codigo',
        'nombre',
        'activo',
        'idUsuarioCreacion'
    ];

    public function users() {
        return $this->hasMany(User::class, 'idCargo');
    }
}
