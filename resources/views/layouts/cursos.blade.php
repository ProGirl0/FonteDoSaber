<!-- Popular Courses Section -->
<section class="py-16 px-6 text-center bg-white" id="cursos">
 <div class="text-center mb-16">
            <h2 class="text-5xl font-bold text-[rgb(11,182,185)] mb-4">
                <span class="inline-block transform transition hover:scale-110">
                    <i class="bi bi-gift"></i>Cursos Populares
                </span>
            </h2>
            <div class="w-24 h-1  bg-[rgb(11,182,185)] mx-auto mb-6"></div>
            
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 - Enfermagem -->
            <div class="course-card group relative h-96 overflow-hidden">
                <img src="/img/cursos/enfermagem.jpg" 
                     alt="Enfermagem" 
                     class="w-full h-full object-cover">
                
                <div class="absolute bottom-6 left-0 right-4  bg-[rgba(29,69,70,0.85)] border-r-2 border-[rgb(11,182,185)] p-4 transition-all duration-300 group-hover:h-[40%]">
                    <h3 class="text-xl font-bold text-[rgb(11,182,185)] mb-2">Enfermagem</h3>
                    
                    <div class="hidden group-hover:block text-left text-white">
                        <p class="text-sm mb-1"><strong>Nível:</strong> Ensino Médio</p>
                        <p class="text-sm mb-1"><strong>Duração:</strong> 4 anos</p>
                        <p class="text-sm mb-2"><strong>Área:</strong> Saúde</p>
                        <a href="#" class=" text-teal-500 hover:text-white text-sm font-semibold inline-flex items-center">
                            Ver detalhes <i class="bi bi-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 2 - Análises Clínicas -->
            <div class="course-card group relative h-96 overflow-hidden">
                <img src="/img/cursos/analises.jpg" 
                     alt="Análises Clínicas" 
                     class="w-full h-full object-cover">
                
                <div class="absolute bottom-6 left-0 right-4 bg-[rgba(29,69,70,0.85)] border-r-2 border-[rgb(11,182,185)] p-4 transition-all duration-300 group-hover:h-[40%]">
                    <h3 class="text-xl font-bold text-[rgb(11,182,185)] mb-2">Análises Clínicas</h3>
                    
                    <div class="hidden group-hover:block text-left text-white">
                        <p class="text-sm mb-1"><strong>Nível:</strong> Ensino Médio</p>
                        <p class="text-sm mb-1"><strong>Duração:</strong> 4 anos</p>
                        <p class="text-sm mb-2"><strong>Área:</strong> Saúde</p>
                        <a href="#" class="text-teal-500 hover:text-white text-sm font-semibold inline-flex items-center">
                            Ver detalhes <i class="bi bi-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 3 - Gestão de Sistemas Informáticos -->
            <div class="course-card group relative h-96 overflow-hidden">
                <img src="/img/cursos/gsi.jpg" 
                     alt="Gestão de Sistemas Informáticos" 
                     class="w-full h-full object-cover">
                
                <div class="absolute bottom-6 left-0 right-4 bg-[rgba(29,69,70,0.85)] border-r-2 border-[rgb(11,182,185)] p-4 transition-all duration-300 group-hover:h-[40%]">
                    <h3 class="text-xl font-bold text-[rgb(11,182,185)] mb-2">Gestão de Sistemas Informáticos</h3>
                    
                    <div class="hidden group-hover:block text-left text-white ">
                        <p class="text-sm mb-1"><strong>Nível:</strong> Ensino Médio</p>
                        <p class="text-sm mb-1"><strong>Duração:</strong> 4 anos</p>
                        <p class="text-sm mb-2"><strong>Área:</strong> Tecnologia</p>
                        <a href="#" class=" text-teal-500  hover:text-white text-sm font-semibold inline-flex items-center">
                            Ver detalhes <i class="bi bi-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Link "Ver mais cursos" -->
        <div class="mt-16 animate-pulse-horizontal">
            <a href="/cursos" class="inline-flex items-center text-lg font-semibold text-[rgb(11,182,185)] hover:text-[rgba(11,182,185,0.8)] transition-colors">
                Ver mais cursos
                <i class="bi bi-arrow-right ml-2 animate-bounce-horizontal"></i>
            </a>
        </div>
    </div>
</section>

<style>
    /* Animação do link */
    @keyframes pulse-horizontal {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(5px); }
    }
    
    .animate-pulse-horizontal {
        animation: pulse-horizontal 2s infinite;
    }
    
    @keyframes bounce-horizontal {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(3px); }
    }
    
    .animate-bounce-horizontal {
        animation: bounce-horizontal 1s infinite;
    }
    
    /* Efeito de zoom suave nos cards */
    .course-card img {
        transition: transform 0.3s ease;
    }
    
    .course-card:hover img {
        transform: scale(1.05);
    }
</style>