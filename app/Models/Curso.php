<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    //
     protected $fillable=[
        'nome',
        'id_classe',
     ];

     public function precosDistintos()
    {
        return $this->hasMany(PrecarioDistinto::class, 'id_curso');
    }
      
}
