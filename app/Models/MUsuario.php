<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MUsuario extends Model
{
   use HasFactory;


    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'apellido',
        'numero_telefono',
    ];
}
