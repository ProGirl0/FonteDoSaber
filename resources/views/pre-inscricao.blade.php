<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pré-Inscrição Escolar</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .form-radio:checked {
            background-color: rgb(11, 182, 185);
            border-color: rgb(11, 182, 185);
        }
        .error-message {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
</head>

<body class="bg-gray-100">
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-center mb-8">Pré-Inscrição Escolar</h1>
    
    <form id="preInscricaoForm" action="{{ route('pre-inscricao.store') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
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


        
        <!-- Seção 1: Seleção de Classe -->
        <div class="mb-8 border-b pb-6">
            <h2 class="text-xl font-semibold mb-4">1. Informações Acadêmicas</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Campo de Classe -->
<div>
    <label for="classe_id" class="block text-sm font-medium text-gray-700 mb-1">Classe *</label>
    <select id="classe_id" name="classe_id" required 
            class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
        <option value="">Selecione a classe</option>
        
        <!-- Opção de Iniciação -->
        <option value="0" data-nivel-id="1" data-ordem="0">Iniciação</option>
        
        <!-- Demais classes -->
        @foreach($classes as $classe)
            <option value="{{ $classe->id }}" 
                    data-nivel-id="{{ $classe->id_nivel }}"
                    data-ordem="{{ $classe->nome }}">
                {{ $classe->nome }}ª Classe
            </option>
        @endforeach
    </select>
    @error('classe_id')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
                
                <!-- Campo de Curso (só para 10ª classe ou superior) -->
                <div id="cursoField" class="hidden">
                    <label for="curso_id" class="block text-sm font-medium text-gray-700 mb-1">Curso *</label>
                    <select id="curso_id" name="curso_id" class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                        <option value="">Selecione o curso</option>
                        @foreach($cursos as $curso)
                            <option value="{{ $curso->id }}">{{ $curso->nome }}</option>
                        @endforeach
                    </select>
                    <p id="curso-error" class="error-message hidden"></p>
                </div>
                
                <!-- Turno -->
                <div>
                    <label for="turno" class="block text-sm font-medium text-gray-700 mb-1">Turno *</label>
                    <select id="turno" name="turno" required class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                        <option value="">Selecione o turno</option>
                        <option value="Manhã">Manhã</option>
                        <option value="Tarde">Tarde</option>
                        <option value="Noite">Noite</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Seção 2: Dados Pessoais (sempre visível) -->
        <div id="dadosPessoaisSection" class="mb-8 border-b pb-6">
            <h2 class="text-xl font-semibold mb-4">2. Dados Pessoais</h2>
            
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label for="nome_completo" class="block text-sm font-medium text-gray-700 mb-1">Nome Completo *</label>
                    <input type="text" id="nome_completo" name="nome_completo" required class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                </div>
                <div>
                    <label for="data_nascimento" class="block text-sm font-medium text-gray-700 mb-1">Data de Nascimento *</label>
                    <input type="date" id="data_nascimento" name="data_nascimento" required class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                    <p id="idade-error" class="error-message hidden"></p>
                </div>
                <div>
                    <label for="nome_mae" class="block text-sm font-medium text-gray-700 mb-1">Nome da Mãe *</label>
                    <input type="text" id="nome_mae" name="nome_mae" required class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                </div>
                <div>
                    <label for="nome_pai" class="block text-sm font-medium text-gray-700 mb-1">Nome do Pai</label>
                    <input type="text" id="nome_pai" name="nome_pai" class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                </div>
            </div>
        </div>
        
        <!-- Seção 3: Documentação (condicional) -->
        <div id="documentacaoSection" class="mb-8 border-b pb-6 hidden">
            <h2 class="text-xl font-semibold mb-4">3. Documentação</h2>
            
            <!-- BI/Cédula (condicional) -->
            <div id="documentoIdentidadeField">
                <div class="mb-4">
                    <p class="block text-sm font-medium text-gray-700 mb-2">Documento de Identificação *</p>
                    <div class="flex items-center space-x-4" id="tipoDocumentoContainer">
                        <!-- Opções de BI/Cédula serão alteradas dinamicamente -->
                    </div>
                </div>
                
                <!-- Campos para BI -->
                <div id="biFields" class="hidden">
                    <div class="mb-4">
                        <label for="numero_documento" class="block text-sm font-medium text-gray-700 mb-1">Número do BI *</label>
                        <input type="text" id="numero_documento" name="numero_documento" class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent" placeholder="Ex: 123456789LA123">
                        <button type="button" id="validarBiBtn" class="mt-2 bg-blue-500 text-white py-1 px-3 rounded text-sm">Validar BI</button>
                        <p id="bi-error" class="error-message hidden"></p>
                    </div>
                </div>
                
                <!-- Campos para Cédula -->
                <div id="cedulaFields" class="hidden">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Upload da Cédula *</label>
                        <input type="file" id="documento_cedula" name="documento_cedula" accept="image/*,.pdf" class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Formatos aceitos: JPG, PNG, PDF (até 2MB)</p>
                    </div>
                </div>
            </div>
            
            <!-- Certificado Anterior (condicional) -->
            <div id="certificadoField" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">Certificado da Classe Anterior *</label>
                <input type="file" id="certificado_anterior" name="certificado_anterior" accept="image/*,.pdf" class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Formatos aceitos: JPG, PNG, PDF (até 2MB)</p>
            </div>
        </div>
        
        <!-- Seção 4: Dados do Encarregado (sempre visível) -->
        <div id="encarregadoSection" class="mb-8">
            <h2 class="text-xl font-semibold mb-4">4. Dados do Encarregado de Educação</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="encarregado_educacao" class="block text-sm font-medium text-gray-700 mb-1">Nome Completo do Encarregado *</label>
                    <input type="text" id="encarregado_educacao" name="encarregado_educacao" required class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                </div>
                <div>
                    <label for="telefone_principal" class="block text-sm font-medium text-gray-700 mb-1">Telefone Principal *</label>
                    <input type="tel" id="telefone_principal" name="telefone_principal" required class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                </div>
                <div>
                    <label for="telefone_alternativo" class="block text-sm font-medium text-gray-700 mb-1">Telefone Alternativo *</label>
                    <input type="tel" id="telefone_alternativo" name="telefone_alternativo" required class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                </div>
                <div>
                    <label for="endereco_completo" class="block text-sm font-medium text-gray-700 mb-1">Endereço Completo *</label>
                    <input type="text" id="endereco_completo" name="endereco_completo" required class="w-full border border-gray-300 rounded-md py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[rgb(11,182,185)] focus:border-transparent">
                </div>
            </div>
        </div>
        
        <!-- Botão de Submissão -->
        <div class="text-center">
            <button type="submit" id="submitBtn" class="bg-[rgb(11,182,185)] hover:bg-teal-600 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-300">
                Concluir Pré-Inscrição
            </button>
        </div>
    </form>
</div>

<!-- Configuração das rotas e CSRF Token -->
<script>
    window.appRoutes = {
        validarBi: '{{ route("pre-inscricao.validar-bi") }}',
        store: '{{ route("pre-inscricao.store") }}'
    };
    window.csrfToken = '{{ csrf_token() }}';
</script>

<!-- Script JavaScript -->
<script>
$(document).ready(function() {
    // Configurações por classe
    const classesConfig = {
        '0': { // Iniciação
            mostraDocumentacao: false,
            mostraCertificadoAnterior: false,
            tipoDocumento: null,
            mostraCurso: false,
            idadeMinima: 4,
            turnoPadrao: 'Manhã'
        },
        '1': { // 1ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: false,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 5,
        },
        '2': { // 2ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 6,

        },
        '3': { // 3ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 7,

        },
        '4': { // 4ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 8,

        },
        '5': { // 5ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 9

        },
        '6': { // 6ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 10
        },
        '7': { // 7ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 11
        },
        '8': { // 8ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 12
        },
        '9': { // 9ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 13
        },
        '10': { // 10ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi'],
            mostraCurso: true,
            idadeMinima: 14
        },
        '11': { // 11ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi'],
            mostraCurso: true,
            idadeMinima: 15
        },
        '12': { // 12ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi'],
            mostraCurso: true,
            idadeMinima: 16
        },
        '13': { // 13ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi'],
            mostraCurso: true,
            idadeMinima: 17
        }
    };

    // INICIALIZAÇÃO - Garante o estado correto dos campos
    function inicializarCampos() {
        // Campos que devem SEMPRE estar visíveis
        $('#dadosPessoaisSection, #encarregadoSection').removeClass('hidden');
        
        // Campos de documento começam ocultos
        $('#biFields, #cedulaFields, #certificadoField').addClass('hidden');
    }

    // Atualiza o formulário quando a classe muda
    $('#classe_id').change(function() {
        const classeId = $(this).val();
        const config = classesConfig[classeId] || {};
        
        // Seção de documentação
        $('#documentacaoSection').toggleClass('hidden', !config.mostraDocumentacao);
        
        if (config.mostraDocumentacao) {
            const container = $('#tipoDocumentoContainer').empty();
            
            if (config.tipoDocumento) {
                if (config.tipoDocumento.includes('bi')) {
                    container.append(`
                        <label class="inline-flex items-center">
                            <input type="radio" name="tipo_documento" value="bi" class="form-radio h-4 w-4 text-[rgb(11,182,185)]"
                                   ${config.tipoDocumento.length === 1 ? 'checked' : ''}>
                            <span class="ml-2">Bilhete de Identidade (BI)</span>
                        </label>
                    `);
                }
                
                if (config.tipoDocumento.includes('cedula')) {
                    container.append(`
                        <label class="inline-flex items-center">
                            <input type="radio" name="tipo_documento" value="cedula" class="form-radio h-4 w-4 text-[rgb(11,182,185)]"
                                   ${config.tipoDocumento.includes('bi') ? '' : 'checked'}>
                            <span class="ml-2">Cédula</span>
                        </label>
                    `);
                }
                
                // Dispara change se só tiver uma opção
                if (config.tipoDocumento.length === 1) {
                    $(`input[name="tipo_documento"][value="${config.tipoDocumento[0]}"]`)
                        .prop('checked', true)
                        .trigger('change');
                }
            }
        }
        
        // Curso e Certificado
        $('#cursoField').toggleClass('hidden', !config.mostraCurso);
        $('#certificadoField').toggleClass('hidden', !config.mostraCertificadoAnterior);
        
        // Turno padrão
        if (config.turnoPadrao) {
            $('#turno').val(config.turnoPadrao);
        }
        
        // Valida idade se já tiver data
        if ($('#data_nascimento').val()) {
            validarIdade(classeId);
        }
    });

    // Mostrar campos específicos para BI ou Cédula
    $(document).on('change', 'input[name="tipo_documento"]', function() {
        $('#biFields, #cedulaFields').addClass('hidden');
        $(`#${$(this).val()}Fields`).removeClass('hidden');
    });

    // Validação do BI via API
    $('#validarBiBtn').click(function() {
        const biNumero = $('#numero_documento').val();
        
        if (!biNumero) {
            $('#bi-error').text('Por favor, insira o número do BI').removeClass('hidden');
            return;
        }

        // Mostrar loading
        $(this).html('<i class="fas fa-spinner fa-spin"></i> Validando...');
        $(this).prop('disabled', true);
        $('#bi-error').addClass('hidden');
        
        // Chamada AJAX para validar BI
        $.ajax({
            url: window.appRoutes.validarBi,
            method: 'POST',
            data: {
                _token: window.csrfToken,
                bi_numero: biNumero
            },
            success: function(response) {
                if (response.success) {
                    $('#nome_completo').val(response.data.nome);
                    $('#nome_mae').val(response.data.mae);
                    $('#nome_pai').val(response.data.pai || '');
                    
                    // Formatar data se necessário
                    if (response.data.data_nascimento) {
                        const dataParts = response.data.data_nascimento.split('-');
                        if (dataParts.length === 3) {
                            $('#data_nascimento').val(`${dataParts[0]}-${dataParts[1]}-${dataParts[2]}`);
                        } else {
                            $('#data_nascimento').val(response.data.data_nascimento);
                        }
                        
                        // Validar idade após preencher a data
                        const classeId = $('#classe_id').val();
                        validarIdade(classeId);
                    }
                } else {
                    $('#bi-error').text(response.message).removeClass('hidden');
                }
            },
            error: function(xhr) {
                let message = 'Erro ao conectar com o servidor';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                $('#bi-error').text(message).removeClass('hidden');
            },
            complete: function() {
                $('#validarBiBtn').html('Validar BI');
                $('#validarBiBtn').prop('disabled', false);
            }
        });
    });
    
    // Validar idade quando a data de nascimento mudar
    $('#data_nascimento').change(function() {
        const classeId = $('#classe_id').val();
        if (classeId) {
            validarIdade(classeId);
        }
    });

    // Função para validar idade conforme classe selecionada
    function validarIdade(classeId) {
        const dataNascimento = $('#data_nascimento').val();
        if (!dataNascimento || !classeId) return;

        const config = classesConfig[classeId] || {};
        
        if (!config.idadeMinima && !config.idadeMaxima) return;

        const hoje = new Date();
        const nascimento = new Date(dataNascimento);
        let idade = hoje.getFullYear() - nascimento.getFullYear();
        const m = hoje.getMonth() - nascimento.getMonth();
        
        if (m < 0 || (m === 0 && hoje.getDate() < nascimento.getDate())) {
            idade--;
        }

        $('#idade-error').addClass('hidden');

        if (idade < config.idadeMinima) {
            $('#idade-error').text(`Idade mínima para esta classe: ${config.idadeMinima} anos`).removeClass('hidden');
        } else if (idade > config.idadeMaxima) {
            $('#idade-error').text(`Idade máxima para esta classe: ${config.idadeMaxima} anos`).removeClass('hidden');
        }
    }

    // Validar formulário antes de enviar
    $('#preInscricaoForm').submit(function(e) {
        let isValid = true;
        const classeId = $('#classe_id').val();
        const config = classesConfig[classeId] || {};
        
        // Validar idade
        const dataNascimento = $('#data_nascimento').val();
        if (dataNascimento) {
            const hoje = new Date();
            const nascimento = new Date(dataNascimento);
            let idade = hoje.getFullYear() - nascimento.getFullYear();
            const m = hoje.getMonth() - nascimento.getMonth();
            
            if (m < 0 || (m === 0 && hoje.getDate() < nascimento.getDate())) {
                idade--;
            }

            if (idade < config.idadeMinima) {
                $('#idade-error').text(`Idade mínima para esta classe: ${config.idadeMinima} anos`).removeClass('hidden');
                isValid = false;
            } else if (idade > config.idadeMaxima) {
                $('#idade-error').text(`Idade máxima para esta classe: ${config.idadeMaxima} anos`).removeClass('hidden');
                isValid = false;
            }
        }

        // Validar BI se for selecionado e obrigatório
        if (config.mostraDocumentacao && config.tipoDocumento && config.tipoDocumento.includes('bi') && 
            $('input[name="tipo_documento"]:checked').val() === 'bi' && !$('#numero_documento').val()) {
            $('#bi-error').text('O número do BI é obrigatório').removeClass('hidden');
            isValid = false;
        }

        // Validar upload de cédula se for selecionado
        if (config.mostraDocumentacao && config.tipoDocumento && config.tipoDocumento.includes('cedula') && 
            $('input[name="tipo_documento"]:checked').val() === 'cedula' && !$('#documento_cedula').val()) {
            $('#bi-error').text('O upload da cédula é obrigatório').removeClass('hidden');
            isValid = false;
        }

        // Validar curso se for obrigatório
        if (config.mostraCurso && !$('#curso_id').val()) {
            $('#curso-error').text('Selecione um curso').removeClass('hidden');
            isValid = false;
        }

        // Validar certificado anterior se for obrigatório
        if (config.mostraCertificadoAnterior && !$('#certificado_anterior').val()) {
            $('#bi-error').text('O certificado da classe anterior é obrigatório').removeClass('hidden');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: $('.error-message:visible').first().offset().top - 100
            }, 500);
        }
    });

    // Inicializa o formulário
    inicializarCampos();
    $('#classe_id').trigger('change');
});
</script>
</body>
</html>