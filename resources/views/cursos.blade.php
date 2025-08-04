@extends('layouts.app')

<!-- Popular Courses Section -->
<section class="py-32 px-6 text-center bg-white" id="cursos">
    <div class="text-center mb-16">
        <h2 class="text-5xl font-bold text-[rgb(11,182,185)] mb-4">
            <span class="inline-block transform transition hover:scale-110">
                <i class="bi bi-gift"></i> Cursos
            </span>
        </h2>
        <div class="w-24 h-1 bg-[rgb(11,182,185)] mx-auto mb-6"></div>
    </div>
    
    <!-- Primeira linha de cursos -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
        @foreach($cursos->take(3) as $curso)
        <div class="course-card group relative h-96 overflow-hidden">
            <img src="{{ asset('img/cursos/' . $curso->capa) }}" 
                 alt="{{ $curso->nome }}" 
                 class="w-full h-full object-cover">
            
            <div class="absolute bottom-6 left-0 right-4 bg-[rgba(29,69,70,0.85)] border-r-2 border-[rgb(11,182,185)] p-4 transition-all duration-300 group-hover:h-[40%]">
                <h3 class="text-xl font-bold text-[rgb(11,182,185)] mb-2">{{ $curso->nome }}</h3>
                
                <div class="hidden group-hover:block text-left text-white">
                    <p class="text-sm mb-1"><strong>Nível:</strong> {{ $curso->nivel }}</p>
                    <p class="text-sm mb-1"><strong>Duração:</strong> {{ $curso->duracao }}</p>
                    <p class="text-sm mb-2"><strong>Área:</strong> {{ $curso->area }}</p>
                    <a href="{{ route('curso.show', $curso->id) }}" class="text-teal-500 hover:text-white text-sm font-semibold inline-flex items-center">
                        Ver detalhes <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Segunda linha de cursos -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($cursos->slice(3) as $curso)
        <div class="course-card group relative h-96 overflow-hidden">
            <img src="{{ asset('img/cursos/' . $curso->capa) }}" 
                 alt="{{ $curso->nome }}" 
                 class="w-full h-full object-cover">
            
            <div class="absolute bottom-6 left-0 right-4 bg-[rgba(29,69,70,0.85)] border-r-2 border-[rgb(11,182,185)] p-4 transition-all duration-300 group-hover:h-[40%]">
                <h3 class="text-xl font-bold text-[rgb(11,182,185)] mb-2">{{ $curso->nome }}</h3>
                
                <div class="hidden group-hover:block text-left text-white">
                    <p class="text-sm mb-1"><strong>Nível:</strong> {{ $curso->nivel }}</p>
                    <p class="text-sm mb-1"><strong>Duração:</strong> {{ $curso->duracao }}</p>
                    <p class="text-sm mb-2"><strong>Área:</strong> {{ $curso->area }}</p>
                    <a href="{{ route('curso.show', $curso->id) }}" class="text-teal-500 hover:text-white text-sm font-semibold inline-flex items-center">
                        Ver detalhes <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>