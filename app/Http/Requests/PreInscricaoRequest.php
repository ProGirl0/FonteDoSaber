<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Classe;

class PreInscricaoRequest extends FormRequest
{
    public function rules()
    {
        $classeId = $this->input('classe_id');
        $classe = $classeId ? Classe::with('nivel')->find($classeId) : null;
        $nivelNome = $classe ? $classe->nivel->nome : null;

        $rules = [
            'classe_id' => 'required|exists:classes,id',
            'turno' => 'required|in:Manhã,Tarde,Noite',
            'encarregado_educacao' => 'required|string|max:255',
            'telefone_principal' => 'required|string|max:20',
            'telefone_alternativo' => 'required|string|max:20',
            'endereco_completo' => 'required|string|max:500',
            'nome_completo' => 'required|string|max:255',
            'data_nascimento' => 'required|date',
            'tipo_documento' => 'nullable|in:bi,cedula',
            'numero_documento' => 'nullable|string|size:14|regex:/^\d{9}[A-Z]{2}\d{3}$/',
            'documento_cedula' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'certificado_anterior' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'nome_mae' => 'nullable|string|max:255',
            'nome_pai' => 'nullable|string|max:255',
            'curso_id' => 'nullable|exists:cursos,id'
        ];

        // Validações condicionais baseadas no nível
        if ($nivelNome) {
            // Documentação obrigatória exceto para Iniciação
            if (!in_array($nivelNome, ['Iniciação', 'Ensino Primário'])) {
                $rules['tipo_documento'] = 'required|in:bi,cedula';
                
                if ($this->input('tipo_documento') === 'bi') {
                    $rules['numero_documento'] = 'required|string|size:14|regex:/^\d{9}[A-Z]{2}\d{3}$/';
                    $rules['nome_mae'] = 'required|string|max:255';
                } else {
                    $rules['documento_cedula'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
                }
            }

            // Certificado anterior para classes acima da 1ª (exceto Iniciação)
            if ($classe->ordem > 1 && $nivelNome !== 'Iniciação') {
                $rules['certificado_anterior'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
            }

            // Curso obrigatório para 2º Ciclo
            if ($nivelNome === '2º Ciclo') {
                $rules['curso_id'] = 'required|exists:cursos,id';
            }
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'classe_id.required' => 'Selecione a classe',
            'classe_id.exists' => 'A classe selecionada é inválida',
            'tipo_documento.required' => 'Selecione o tipo de documento',
            'numero_documento.required' => 'O número do BI é obrigatório',
            'numero_documento.regex' => 'Formato do BI inválido (999999999AA999)',
            'documento_cedula.required' => 'O upload da cédula é obrigatório',
            'certificado_anterior.required' => 'O certificado da classe anterior é obrigatório',
            'curso_id.required' => 'Selecione um curso para o 2º ciclo',
            'nome_mae.required' => 'O nome da mãe é obrigatório para validação do BI'
        ];
    }

    public function attributes()
    {
        return [
            'classe_id' => 'classe',
            'curso_id' => 'curso',
            'numero_documento' => 'número do BI',
            'documento_cedula' => 'cédula',
            'certificado_anterior' => 'certificado anterior'
        ];
    }
}