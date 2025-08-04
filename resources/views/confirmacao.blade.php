<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Pré-Inscrição</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'status-pendente': '#F59E0B',
                        'status-validada': '#10B981',
                        'status-matriculada': '#3B82F6',
                        'status-rejeitada': '#EF4444',
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Cabeçalho com gradiente teal -->
        <div class="bg-gradient-to-r from-teal-500 to-teal-700 p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Confirmação de Pré-Inscrição</h1>
                    <p class="text-teal-100">Processo concluído com sucesso!</p>
                </div>
                <div class="bg-white text-teal-600 p-3 rounded-full">
                    <i class="fas fa-check-circle text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Mensagem de sucesso -->
        @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mx-6 mt-4 rounded">
            <div class="flex">
                <div class="flex-shrink-0 text-green-500">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Corpo do documento -->
        <div class="p-6">
            <!-- Cabeçalho com número e status -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <!-- Número da inscrição -->
                <div class="p-4 border border-teal-100 bg-teal-50 rounded-lg flex-1">
                    <p class="text-sm text-teal-600">Número de inscrição</p>
                    <p class="text-3xl font-bold text-teal-700">{{ $preInscricao->id }}</p>
                    <p class="text-xs text-teal-500 mt-1">Guarde este número para consultas futuras</p>
                </div>
                
                <!-- Status -->
                <div class="p-4 rounded-lg flex-1 bg-status-{{ strtolower($preInscricao->status) }}-50 border border-status-{{ strtolower($preInscricao->status) }}-200">
                    <p class="text-sm font-medium text-status-{{ strtolower($preInscricao->status) }}-800">Status</p>
                    <div class="flex items-center mt-1">
                        <span class="h-3 w-3 rounded-full bg-status-{{ strtolower($preInscricao->status) }} mr-2"></span>
                        <p class="text-xl font-bold text-status-{{ strtolower($preInscricao->status) }}-700 capitalize">{{ $preInscricao->status }}</p>
                    </div>
                    <p class="text-xs text-status-{{ strtolower($preInscricao->status) }}-600 mt-1">
                        @if($preInscricao->status == 'Pendente')
                            Aguardando análise
                        @elseif($preInscricao->status == 'Validada')
                            Pré-inscrição aprovada
                        @elseif($preInscricao->status == 'Matriculada')
                            Matrícula concluída
                        @else
                            Processo finalizado
                        @endif
                    </p>
                </div>
            </div>

            <!-- Seções de dados -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Dados Pessoais -->
                <div class="bg-white p-4 rounded-lg border border-gray-200">
                    <h3 class="text-lg font-semibold text-teal-700 mb-3 border-b border-teal-100 pb-2">
                        <i class="fas fa-user-circle mr-2"></i>Dados Pessoais
                    </h3>
                    <div class="space-y-2">
                        <p><span class="font-medium text-teal-600">Nome:</span> {{ $preInscricao->nome_completo }}</p>
                        <p><span class="font-medium text-teal-600">Data Nasc.:</span> 
                            {{ \Carbon\Carbon::parse($preInscricao->data_nascimento)->format('d/m/Y') }}
                            ({{ \Carbon\Carbon::parse($preInscricao->data_nascimento)->age }} anos)
                        </p>
                        @if($preInscricao->classe_id >= 1)
                            <p><span class="font-medium text-teal-600">BI/Passaporte:</span> {{ $preInscricao->numero_documento ?? 'N/A' }}</p>
                        @endif
                        <p><span class="font-medium text-teal-600">Informação adicional:</span> 
                            {{ $preInscricao->observacoes ?? 'Não há informações adicionais' }}</p>
                    </div>
                </div>

                <!-- Dados Acadêmicos -->
                <div class="bg-white p-4 rounded-lg border border-gray-200">
                    <h3 class="text-lg font-semibold text-teal-700 mb-3 border-b border-teal-100 pb-2">
                        <i class="fas fa-graduation-cap mr-2"></i>Dados Acadêmicos
                    </h3>
                    <div class="space-y-2">
                        <p><span class="font-medium text-teal-600">Nível:</span> 
                            {{ $preInscricao->classe_id == 1 ? 'Iniciação' : ($preInscricao->nivel->nome ?? 'N/A') }}
                        </p>
                        <p><span class="font-medium text-teal-600">Classe:</span> 
                            {{ $preInscricao->classe_id == 1 ? 'Iniciação' : ($preInscricao->classe->nome ?? 'N/A') }}
                        </p>
                        @if($preInscricao->classe_id >= 10)
                            <p><span class="font-medium text-teal-600">Curso:</span> {{ $preInscricao->curso->nome ?? 'N/A' }}</p>
                        @endif
                        <p><span class="font-medium text-teal-600">Data Inscrição:</span> 
                            {{ $preInscricao->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <!-- Dados dos Encarregados -->
                <div class="bg-white p-4 rounded-lg border border-gray-200 md:col-span-2">
                    <h3 class="text-lg font-semibold text-teal-700 mb-3 border-b border-teal-100 pb-2">
                        <i class="fas fa-users mr-2"></i>Dados dos Encarregados
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                             <p><span class="font-medium text-teal-600">Pai:</span> {{ $preInscricao->nome_pai ?? 'Não informado' }}</p>
    <p><span class="font-medium text-teal-600">Mãe:</span> {{ $preInscricao->nome_mae ?? 'Não informado' }}</p>
                        </div>
                        <div>
                            <p><span class="font-medium text-teal-600">Responsável:</span> {{ $preInscricao->encarregado_educacao }}</p>
                            <p><span class="font-medium text-teal-600">Telefone:</span> 
                                {{ $preInscricao->telefone_principal }}
                                @if($preInscricao->telefone_alternativo)
                                    / {{ $preInscricao->telefone_alternativo }}
                                @endif
                            </p>
                            <p><span class="font-medium text-teal-600">Endereço:</span> {{ $preInscricao->endereco_completo }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documentos -->
            @if($preInscricao->documento_cedula_path || $preInscricao->certificado_anterior_path)
            <div class="mb-8 bg-white p-4 rounded-lg border border-gray-200">
                <h3 class="text-lg font-semibold text-teal-700 mb-3 border-b border-teal-100 pb-2">
                    <i class="fas fa-file-alt mr-2"></i>Documentos Anexados
                </h3>
                <div class="space-y-2">
                    @if($preInscricao->documento_cedula_path)
                    <div class="flex items-center">
                        <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                        <a href="{{ asset('storage/'.$preInscricao->documento_cedula_path) }}" 
                           class="text-teal-600 hover:text-teal-800 hover:underline"
                           target="_blank">
                            Documento de Identificação
                        </a>
                    </div>
                    @endif
                    
                    @if($preInscricao->certificado_anterior_path)
                    <div class="flex items-center">
                        <i class="fas fa-file-pdf text-red-500 mr-2"></i>
                        <a href="{{ asset('storage/'.$preInscricao->certificado_anterior_path) }}" 
                           class="text-teal-600 hover:text-teal-800 hover:underline"
                           target="_blank">
                            Certificado Anterior
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Avisos importantes -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg mb-8">
                <h3 class="font-semibold text-blue-800 mb-2"><i class="fas fa-info-circle mr-2"></i>Informações Importantes</h3>
                <ul class="list-disc list-inside text-sm text-blue-700 space-y-1">
                    <li>Você receberá um e-mail de confirmação em breve</li>
                    <li>Mantenha seu número de inscrição para consultas futuras</li>
                    <li>Entre em contato caso não receba confirmação em 24 horas</li>
                    @if($preInscricao->status == 'Pendente')
                    <li>O tempo médio de análise é de 2 dias úteis</li>
                    @endif
                </ul>
            </div>

            <!-- Botões de ação -->
            <div class="flex flex-col sm:flex-row justify-end gap-3">
                <button onclick="window.print()" class="flex items-center justify-center px-4 py-2 border border-teal-500 text-teal-600 rounded-lg hover:bg-teal-50 transition">
                    <i class="fas fa-print mr-2"></i> Imprimir
                </button>
                <a href="{{ route('dashboard') }}" class="flex items-center justify-center px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition">
                    <i class="fas fa-home mr-2"></i> Voltar ao Início
                </a>
            </div>
        </div>

        <!-- Rodapé -->
        <div class="bg-teal-50 p-4 text-center text-sm text-teal-600">
            <p>© {{ date('Y') }} Fonte de Saber. Obrigado pela preferência.</p>
        </div>
    </div>

    <!-- Tratamento para erro 403 nos documentos -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const docLinks = document.querySelectorAll('a[href*="storage/"]');
            
            docLinks.forEach(link => {
                link.addEventListener('click', async function(e) {
                    e.preventDefault();
                    const url = this.href;
                    
                    try {
                        const response = await fetch(url, {
                            method: 'HEAD',
                            credentials: 'same-origin'
                        });
                        
                        if (response.ok) {
                            window.open(url, '_blank');
                        } else {
                            alert('Não foi possível acessar o documento no momento. Por favor, tente novamente mais tarde.');
                        }
                    } catch (error) {
                        alert('Erro ao verificar o documento: ' + error.message);
                    }
                });
            });
        });
    </script>
</body>
</html>