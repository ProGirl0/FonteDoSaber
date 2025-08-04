<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    //

        protected $fillable=[
        'nome',
        'bi',
        'dataDeNascimento',
        'pai',
        'mae',
        'encarregado',
        'id_usuario',
        'id_classe',
        'status',
    ];
}
