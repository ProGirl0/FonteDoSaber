@extends('layouts.app')

@section('content')
<section class="py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-b from-white to-gray-50">
    <div class="max-w-3xl mx-auto">
        <!-- Cabeçalho -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-teal-600 mb-2">Pré-Inscrição</h1>
            <p class="text-gray-600">Complete os dados para a pré-inscrição no curso {{ $curso->nome }}</p>
        </div>

        <!-- Formulário -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Progresso -->
            <div class="bg-teal-50 px-6 py-4 border-b border-teal-100">
                <div class="flex items-center">
                    <div class="flex-1">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-teal-600 flex items-center justify-center text-white font-bold">1</div>
                            <div>
                                <h3 class="text-lg font-medium text-teal-800">Dados Pessoais</h3>
                                <p class="text-sm text-teal-600">Informações do candidato</p>
                            </div>
                        </div>
                    </div>
                    <div class="text-teal-600">
                        <i class="fas fa-lock-open"></i>
                    </div>
                </div>
            </div>

            <form action="{{ route('pre-inscricao.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                        {{-- Container para erros gerais --}}
@if($errors->any())
<div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
    <div class="flex items-center">
        <svg class="h-5 w-5 text-red-500 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
        </svg>
        <div>
            <h3 class="text-sm font-medium text-red-800">
                Ocorreu um erro no processamento
            </h3>
            <div class="mt-2 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endif
                @csrf

                <!-- Dados fixos (hidden) -->
                <input type="hidden" name="curso_id" value="{{ $curso->id }}">
                <input type="hidden" name="nivel_id" value="4"> <!-- Nível fixo para ensino médio -->
                <input type="hidden" name="tipo_documento" value="{{ $curso->id }}">

                <!-- Seção de Dados Pessoais -->
                <div class="space-y-6">
                    <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Informações Pessoais</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nome_completo" class="block text-sm font-medium text-gray-700">Nome Completo *</label>
                            <input type="text" name="nome_completo" id="nome_completo" required
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                        </div>
                        
                        <div>
                            <label for="data_nascimento" class="block text-sm font-medium text-gray-700">Data de Nascimento *</label>
                            <input type="date" name="data_nascimento" id="data_nascimento" required
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                            <p id="idade-error" class="mt-1 text-sm text-red-600 hidden"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="numero_documento" class="block text-sm font-medium text-gray-700">Número do BI/Passaporte *</label>
                            <input type="text" name="numero_documento" id="bi_numero" required
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                            <button type="button" id="validarBiBtn" class="mt-2 text-sm text-teal-600 hover:text-teal-800">
                                <i class="fas fa-id-card mr-1"></i> Validar BI
                            </button>
                            <p id="bi-error" class="mt-1 text-sm text-red-600 hidden"></p>
                        </div>
                    <div>
                        <label for="classe_id" class="block text-sm font-medium text-gray-700">Turno *</label>
                        <select name="classe_id" id="classe_id" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                            <option value="">Selecione a classe</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" data-idade-min="{{ $classe->idade_minima ?? 10 }}" data-idade-max="{{ $classe->idade_maxima ?? 18 }}">
                                    {{ $classe->nome }}ª Classe
                                </option>
                            @endforeach
                        </select>
                    </div>                        

                    </div>
                </div>

                <!-- Seção de Dados Acadêmicos -->
                <div class="space-y-6">
                    <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Informações Acadêmicas</h3>
                    
                    <div>
                        <label for="classe_id" class="block text-sm font-medium text-gray-700">Classe *</label>
                        <select name="classe_id" id="classe_id" required
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                            <option value="">Selecione a classe</option>
                            @foreach($classes as $classe)
                                <option value="{{ $classe->id }}" data-idade-min="{{ $classe->idade_minima ?? 10 }}" data-idade-max="{{ $classe->idade_maxima ?? 18 }}">
                                    {{ $classe->nome }}ª Classe
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="certificado_anterior" class="block text-sm font-medium text-gray-700">Certificado da Classe Anterior *</label>
                        <input type="file" name="certificado_anterior" id="certificado_anterior" required accept=".pdf,.jpg,.jpeg,.png"
                               class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                        <p class="mt-1 text-sm text-gray-500">Anexe o certificado da classe anterior (formato PDF ou imagem)</p>
                    </div>
                </div>

                <!-- Seção de Dados dos Encarregados -->
                <div class="space-y-6">
                    <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Dados do Encarregado de Educação</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nome_pai" class="block text-sm font-medium text-gray-700">Nome do Pai</label>
                            <input type="text" name="nome_pai" id="nome_pai"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                        </div>
                        
                        <div>
                            <label for="nome_mae" class="block text-sm font-medium text-gray-700">Nome da Mãe</label>
                            <input type="text" name="nome_mae" id="nome_mae"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                        </div>
                    </div>

                    <div>
                        <label for="encarregado_educacao" class="block text-sm font-medium text-gray-700">Nome do Responsável *</label>
                        <input type="text" name="encarregado_educacao" id="encarregado_educacao" required
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="telefone_principal" class="block text-sm font-medium text-gray-700">Telefone Principal *</label>
                            <input type="tel" name="telefone_principal" id="telefone_principal" required
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                        </div>
                        
                        <div>
                            <label for="telefone_alternativo" class="block text-sm font-medium text-gray-700">Telefone Alternativo</label>
                            <input type="tel" name="telefone_alternativo" id="telefone_alternativo"
                                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                        </div>
                    </div>

                    <div>
                        <label for="endereco_completo" class="block text-sm font-medium text-gray-700">Endereço Completo *</label>
                        <textarea name="endereco_completo" id="endereco_completo" rows="3" required
                                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-teal-500 focus:border-teal-500"></textarea>
                    </div>
                </div>



                <!-- Termos e Submissão -->
                <div class="pt-6 border-t border-gray-200">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="termos" name="termos" type="checkbox" required
                                   class="focus:ring-teal-500 h-4 w-4 text-teal-600 border-gray-300 rounded">
                        </div>
                        <div class="ml-3">
                            <label for="termos" class="block text-sm text-gray-700">
                                Concordo com os termos de tratamento de dados e confirmo que as informações fornecidas são verdadeiras.
                            </label>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                            Submeter Pré-Inscrição
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Script para validação de BI e idade -->
<script>
$(document).ready(function() {
    // Validação do BI via API
    $('#validarBiBtn').click(function() {
        const biNumero = $('#bi_numero').val().trim();
        const btnValidar = $(this);
        
        if (!biNumero) {
            $('#bi-error').text('Por favor, insira o número do BI').removeClass('hidden');
            return;
        }

        // Mostrar loading
        btnValidar.html('<i class="fas fa-spinner fa-spin mr-1"></i> Validando...');
        btnValidar.prop('disabled', true);
        $('#bi-error').addClass('hidden');
        
        // Chamada AJAX para validar BI
        $.ajax({
            url: '{{ route("pre-inscricao.validar-bi") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                bi_numero: biNumero
            },
            success: function(response) {
                if (response.success) {
                    // Preencher campos automaticamente
                    $('#nome_completo').val(response.data.nome || '');
                    $('#nome_mae').val(response.data.mae || '');
                    $('#nome_pai').val(response.data.pai || '');
                    
                    // Formatar data de nascimento
                    if (response.data.data_nascimento) {
                        const dataNasc = formatarData(response.data.data_nascimento);
                        $('#data_nascimento').val(dataNasc);
                        
                        // Validar idade após preencher a data
                        const classeId = $('#classe_id').val();
                        if (classeId) validarIdade(classeId);
                    }
                    
                    $('#bi-error').addClass('hidden');
                } else {
                    $('#bi-error').text(response.message || 'Erro na validação do BI').removeClass('hidden');
                }
            },
            error: function(xhr) {
                let message = 'Erro ao conectar com o serviço de validação';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                $('#bi-error').text(message).removeClass('hidden');
            },
            complete: function() {
                btnValidar.html('<i class="fas fa-id-card mr-1"></i> Validar BI');
                btnValidar.prop('disabled', false);
            }
        });
    });
    
    // Validar idade quando a data de nascimento ou classe mudar
    $('#data_nascimento, #classe_id').change(function() {
        const classeId = $('#classe_id').val();
        const dataNascimento = $('#data_nascimento').val();
        
        if (classeId && dataNascimento) {
            validarIdade(classeId);
        }
    });

    // Função para formatar data (YYYY-MM-DD)
    function formatarData(dataString) {
        if (!dataString) return '';
        
        // Se já estiver no formato YYYY-MM-DD
        if (/^\d{4}-\d{2}-\d{2}$/.test(dataString)) {
            return dataString;
        }
        
        // Tentar converter de outros formatos
        const date = new Date(dataString);
        if (!isNaN(date.getTime())) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }
        
        return dataString; // Retorna original se não conseguir converter
    }

    // Função para validar idade conforme classe selecionada
    function validarIdade(classeId) {
        const dataNascimento = $('#data_nascimento').val();
        if (!dataNascimento || !classeId) return;

        const selectedOption = $('#classe_id option:selected');
        const idadeMinima = selectedOption.data('idade-min') || 14;


        const hoje = new Date();
        const nascimento = new Date(dataNascimento);
        let idade = hoje.getFullYear() - nascimento.getFullYear();
        const m = hoje.getMonth() - nascimento.getMonth();
        
        if (m < 0 || (m === 0 && hoje.getDate() < nascimento.getDate())) {
            idade--;
        }

        $('#idade-error').addClass('hidden');

        if (idade < idadeMinima) {
            $('#idade-error').text(`Idade mínima para esta classe: ${idadeMinima} anos`).removeClass('hidden');
        } 
    }
});
</script>
@endsection