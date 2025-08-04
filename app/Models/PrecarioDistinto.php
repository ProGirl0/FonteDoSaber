<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrecarioDistinto extends Model
{
    //
     public function classe()
    {
        return $this->belongsTo(Classe::class, 'id_classe');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso');
    }
}
