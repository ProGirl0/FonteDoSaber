$(document).ready(function() {
    // Configurações por classe
    const classesConfig = {
        '0': { // Iniciação
            mostraDocumentacao: false,
            mostraCertificadoAnterior: false,
            tipoDocumento: null,
            mostraCurso: false,
            idadeMinima: 3,
            idadeMaxima: 5,
            turnoPadrao: 'Manhã'
        },
        '1': { // 1ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: false,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 5,
            idadeMaxima: 10
        },
        '2': { // 2ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 6,
            idadeMaxima: 11
        },
        '3': { // 3ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 7,
            idadeMaxima: 12
        },
        '4': { // 4ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 8,
            idadeMaxima: 13
        },
        '5': { // 5ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 9,
            idadeMaxima: 14
        },
        '6': { // 6ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 10,
            idadeMaxima: 15
        },
        '7': { // 7ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 11,
            idadeMaxima: 16
        },
        '8': { // 8ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 12,
            idadeMaxima: 17
        },
        '9': { // 9ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi', 'cedula'],
            mostraCurso: false,
            idadeMinima: 13,
            idadeMaxima: 18
        },
        '10': { // 10ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi'], // Força BI
            mostraCurso: true,
            idadeMinima: 14,
            idadeMaxima: 19
        },
        '11': { // 11ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi'], // Força BI
            mostraCurso: true,
            idadeMinima: 15,
            idadeMaxima: 20
        },
        '12': { // 12ª Classe
            mostraDocumentacao: true,
            mostraCertificadoAnterior: true,
            tipoDocumento: ['bi'], // Força BI
            mostraCurso: true,
            idadeMinima: 16,
            idadeMaxima: 21
        }
    };

    // Atu    // INICIALIZAÇÃO - Garante o estado correto dos campos
    function inicializarCampos() {
        // Campos que devem SEMPRE estar visíveis
        $('#dadosPessoaisSection').removeClass('hidden');
        $('#encarregadoSection').removeClass('hidden');
        
        // Campos de documento começam ocultos
        $('#biFields').addClass('hidden');
        $('#cedulaFields').addClass('hidden');
        $('#certificadoField').addClass('hidden');
    }

    // Atualiza o formulário quando a classe muda
    $('#classe_id').change(function() {
        const classeId = $(this).val();
        const config = classesConfig[classeId] || {};
        
        // 1. Seção de documentação
        if (config.mostraDocumentacao) {
            $('#documentacaoSection').removeClass('hidden');
            
            // Configura opções de documento
            const container = $('#tipoDocumentoContainer');
            container.empty();
            
            if (config.tipoDocumento) {
                // Adiciona opções de documento conforme config
                if (config.tipoDocumento.includes('bi')) {
                    container.append(`
                        <label class="inline-flex items-center">
                            <input type="radio" name="tipo_documento" value="bi" class="form-radio h-4 w-4 text-[rgb(11,182,185)]">
                            <span class="ml-2">Bilhete de Identidade (BI)</span>
                        </label>
                    `);
                }
                
                if (config.tipoDocumento.includes('cedula')) {
                    container.append(`
                        <label class="inline-flex items-center">
                            <input type="radio" name="tipo_documento" value="cedula" class="form-radio h-4 w-4 text-[rgb(11,182,185)]">
                            <span class="ml-2">Cédula</span>
                        </label>
                    `);
                }
                
                // Se só tem BI, seleciona automaticamente
                if (config.tipoDocumento.length === 1 && config.tipoDocumento[0] === 'bi') {
                    $('input[name="tipo_documento"][value="bi"]').prop('checked', true).trigger('change');
                }
            }
        } else {
            $('#documentacaoSection').addClass('hidden');
        }
        
        // 2. Curso (para classes 10+)
        if (config.mostraCurso) {
            $('#cursoField').removeClass('hidden');
        } else {
            $('#cursoField').addClass('hidden');
        }
        
        // 3. Certificado anterior (classes > 1)
        if (config.mostraCertificadoAnterior) {
            $('#certificadoField').removeClass('hidden');
        } else {
            $('#certificadoField').addClass('hidden');
        }
        
        // 4. Turno padrão
        if (config.turnoPadrao) {
            $('#turno').val(config.turnoPadrao);
        }
        
        // 5. Valida idade se já tiver data
        if ($('#data_nascimento').val()) {
            validarIdade(classeId);
        }
    });

    // Mostrar campos específicos para BI ou Cédula
    $(document).on('change', 'input[name="tipo_documento"]', function() {
        // Oculta ambos primeiro
        $('#biFields').addClass('hidden');
        $('#cedulaFields').addClass('hidden');
        
        // Mostra apenas o selecionado
        if ($(this).val() === 'bi') {
            $('#biFields').removeClass('hidden');
        } else if ($(this).val() === 'cedula') {
            $('#cedulaFields').removeClass('hidden');
        }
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

   inicializarCampos();
    if ($('#classe_id').val()) {
        $('#classe_id').trigger('change');
    }
});