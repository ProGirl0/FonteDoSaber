<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fatura extends Model
{
    //
        protected $fillable=[
        'id_inscricao',
        'status',
        'path',      
    ];
}
