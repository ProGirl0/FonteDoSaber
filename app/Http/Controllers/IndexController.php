<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;

class IndexController extends Controller
{
    //

    public function ShowCurso($id)
{
    // Busca o curso com os preços distintos e seus relacionamentos
    $curso = Curso::with(['precosDistintos.classe.nivel'])
                ->findOrFail($id);

    // Organiza os dados para a view
    $dadosOrganizados = [
        'curso' => $curso,
        'precosPorNivel' => $this->organizarPrecosPorNivel($curso),
        'niveisDisponiveis' => $this->extrairNiveisDisponiveis($curso)
    ];

    return view('curso', $dadosOrganizados);
}

// Método para organizar os preços por nível
protected function organizarPrecosPorNivel($curso)
{
    $precosPorNivel = [];

    foreach ($curso->precosDistintos as $preco) {
        $nivelNome = $preco->classe->nivel->nome;
        $classeNome = $preco->classe->nome;
        
        if (!isset($precosPorNivel[$nivelNome])) {
            $precosPorNivel[$nivelNome] = [];
        }
        
        $precosPorNivel[$nivelNome][$classeNome] = $preco->preco;
    }

    return $precosPorNivel;
}

// Método para extrair os níveis disponíveis
protected function extrairNiveisDisponiveis($curso)
{
    return $curso->precosDistintos
        ->map(function($preco) {
            return $preco->classe->nivel;
        })
        ->unique('id')
        ->sortBy('nome');
}
}
