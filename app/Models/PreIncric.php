<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class PreIncric extends Model
{
    use HasFactory, SoftDeletes;

 protected $fillable = [
        'classe_id',
        'curso_id',
        'nivel_id',
        'turno',
        'nome_completo',
        'data_nascimento',
        'nome_mae',
        'nome_pai',
        'tipo_documento',
        'numero_documento',
        'documento_cedula_path',
        'certificado_anterior_path',
        'encarregado_educacao',
        'telefone_principal',
        'telefone_alternativo',
        'endereco_completo'
    ];

    protected $casts = [
        'data_nascimento' => 'date',
    ];

    // Relacionamentos
    public function nivel()
    {
        return $this->belongsTo(Level::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }
    public function getNomeFormatadoAttribute()
    {
        return $this->nome == 0 ? 'Iniciação' : $this->nome.'ª Classe';
    }
    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    // Métodos auxiliares
    public function requerDocumentoIdentidade()
    {
        return !in_array($this->nivel->nome, ['Iniciação', 'Ensino Primário']);
    }

    public function requerCertificadoAnterior()
    {
        if ($this->nivel->nome === 'Iniciação') return false;
        if ($this->nivel->nome === 'Ensino Fundamental' && $this->classe && $this->classe->ordem > 1) return true;
        return false;
    }
}