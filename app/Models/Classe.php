<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    //
    protected $fillable=[
        'nome',
        'inscricao',
        'matricula',
        'mensalidade',
        'id_nivel',
    ];

    public function nivel()
    {
        return $this->belongsTo(Level::class, 'id_nivel');
    }
    public function precosDistintos()
    {
        return $this->hasMany(PrecoDistinto::class, 'id_classe');
    }
}
