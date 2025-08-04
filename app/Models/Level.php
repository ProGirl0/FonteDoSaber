<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    //

    protected $fillable=[
        'nome',
    ];

     public function classes()
    {
        return $this->hasMany(Classe::class, 'id_nivel');
    }

}
