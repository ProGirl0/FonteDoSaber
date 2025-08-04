@extends('layouts.app')

@section('content')
<section class="py-28 px-4 sm:px-6 lg:px-8 bg-gradient-to-b from-white to-gray-50">
    <div class="max-w-7xl mx-auto">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="/" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-[rgb(11,182,185)] transition-colors">
                        <i class="bi bi-house-door mr-2"></i>
                        Início
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="bi bi-chevron-right text-gray-400"></i>
                        <a href="/cursos" class="ml-1 text-sm font-medium text-gray-500 hover:text-[rgb(11,182,185)] md:ml-2 transition-colors">Cursos</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="bi bi-chevron-right text-gray-400"></i>
                        <span class="ml-1 text-sm font-medium text-[rgb(11,182,185)] md:ml-2">{{ $curso->nome }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
            <!-- Imagem do curso com animação -->
            <div class="lg:w-1/2 relative group">
                <div class="overflow-hidden rounded-2xl shadow-2xl transform transition-all duration-500 group-hover:shadow-[0_20px_25px_-5px_rgba(11,182,185,0.1)]">
                    <img src="{{ asset('img/cursos/' . $curso->capa) }}" 
                         alt="{{ $curso->nome }}" 
                         class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                </div>
                
                <!-- Badge de destaque -->
                <div class="absolute -top-4 -right-4 bg-[rgb(11,182,185)] text-white px-4 py-2 rounded-lg shadow-lg transform rotate-6 hover:rotate-0 transition-transform">
                    <i class="bi bi-star-fill mr-2"></i>
                    Curso Popular
                </div>
            </div>
            
            <!-- Detalhes do curso -->
            <div class="lg:w-1/2">
                <h1 class="text-4xl font-bold text-teal-400 mb-4 animate-fadeIn">
                    {{ $curso->nome }}
                    <span class="text-[rgb(11,182,185)]">.</span>
                </h1>
                
                <!-- Meta informações -->
                <div class="flex flex-wrap gap-4 mb-8">
                    <div class="flex items-center bg-gray-100 px-4 py-2 rounded-full">
                        <i class="bi bi-clock-fill text-[rgb(11,182,185)] mr-2"></i>
                        <span class="text-gray-700">{{ $curso->duracao }}</span>
                    </div>
                    <div class="flex items-center bg-gray-100 px-4 py-2 rounded-full">
                        <i class="bi bi-bookmark-fill text-[rgb(11,182,185)] mr-2"></i>
                        <span class="text-gray-700">{{ $curso->area }}</span>
                    </div>
                    <div class="flex items-center bg-gray-100 px-4 py-2 rounded-full">
                        <i class="bi bi-mortarboard-fill text-[rgb(11,182,185)] mr-2"></i>
                        <span class="text-gray-700">Ensino médio</span>
                    </div>
                </div>
                
                <!-- Descrição -->
                <div class="prose max-w-none mb-8 transition-all duration-300 hover:bg-teal-50 p-4 rounded-xl text-justify">
                    <h3 class="text-xl font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="bi bi-file-text-fill text-[rgb(11,182,185)] mr-2"></i>
                        Descrição do Curso
                    </h3>
                    <p class="text-gray-700 leading-relaxed">{{ $curso->descricao }}</p>
                </div>
                
                <!-- Painel de preços -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8 transform transition-all hover:shadow-xl duration-300">
                    <div class="bg-[rgb(11,182,185)] px-6 py-4">
                        <h3 class="text-xl font-semibold text-white flex items-center">
                            <i class="bi bi-tags-fill mr-2"></i>
                            Investimento por Classe
                        </h3>
                    </div>
                    
                    <div class="p-6">
                        @if(count($precosPorNivel) > 0)
                            <div class="space-y-6">
                                @foreach($precosPorNivel as $nivel => $classes)
                                <div class="border-b border-gray-200 pb-4 last:border-0 last:pb-0">
                                    <h4 class="font-medium text-lg mb-3 text-gray-800 flex items-center">
                                        <i class="bi bi-arrow-right-circle-fill text-[rgb(11,182,185)] mr-2"></i>
                                        {{ $nivel }}
                                    </h4>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($classes as $classe => $preco)
                                        <div class="bg-gray-50 p-4 rounded-lg hover:bg-[rgb(11,182,185)] hover:bg-opacity-10 transition-colors border border-gray-200">
                                            <div class="flex justify-between items-center">
                                                <span class="font-medium text-gray-800">{{ $classe }}ª Classe</span>
                                                <span class="text-lg font-bold text-[rgb(11,182,185)]">
                                                    {{ number_format($preco, 2, ',', '.') }} kzs
                                                </span>
                                            </div>
                                            <div class="mt-2 text-sm text-gray-600 flex items-center">
                                                <i class="bi bi-calendar-check mr-1"></i>
                                                <span>Matrículas abertas</span>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <i class="bi bi-exclamation-circle text-4xl text-yellow-500 mb-3"></i>
                                <p class="text-gray-600">Preços em atualização. Entre em contato para mais informações.</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Saídas Profissionais -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8 transform transition-all hover:shadow-xl duration-300">
                    <div class="bg-[rgb(11,182,185)] px-6 py-4">
                        <h3 class="text-xl font-semibold text-white flex items-center">
                            <i class="bi bi-briefcase-fill mr-2"></i>
                            Oportunidades Profissionais
                        </h3>
                    </div>
                    
                    <div class="p-6">
                        @if($curso->saidas)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach(explode(',', $curso->saidas) as $saida)
                                <div class="flex items-start">
                                    <i class="bi bi-check-circle-fill text-[rgb(11,182,185)] mt-1 mr-2"></i>
                                    <span class="text-gray-700">{{ trim($saida) }}</span>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-600">Informações sobre oportunidades profissionais em breve.</p>
                        @endif
                    </div>
                </div>
                
                <!-- Botões de ação -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/cursos" class="flex-1 flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-3 px-6 rounded-lg transition-colors">
                        <i class="bi bi-arrow-left mr-2"></i>
                        Voltar para Cursos
                    </a>
                    <a href="/preInscricaoCurso/{{ $curso->id }}" class="flex-1 flex items-center justify-center bg-[rgb(11,182,185)] hover:bg-teal-600 text-white font-medium py-3 px-6 rounded-lg transition-colors shadow-lg hover:shadow-xl">
                        <i class="bi bi-pencil-square mr-2"></i>
                        Pré-inscrição
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Adicione isso ao seu arquivo CSS ou style tag -->
<style>
    .animate-fadeIn {
        animation: fadeIn 0.8s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .hover-scale {
        transition: transform 0.3s ease;
    }
    
    .hover-scale:hover {
        transform: scale(1.02);
    }
    
    .shadow-hover {
        transition: box-shadow 0.3s ease;
    }
    
    .shadow-hover:hover {
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
</style>