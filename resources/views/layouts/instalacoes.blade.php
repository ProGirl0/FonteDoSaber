<!-- Facilities Section -->
<section class="py-16 px-6 " id="instalacoes">
    <div class="max-w-7xl mx-auto">
 <div class="text-center mb-16">
            <h2 class="text-5xl font-bold text-[rgb(11,182,185)] mb-4">
                <span class="inline-block transform transition hover:scale-110">
                    <i class="bi bi-info-circle mr-3"></i>Nossas instalações
                </span>
            </h2>
            <div class="w-24 h-1  bg-[rgb(11,182,185)] mx-auto mb-6"></div>
            
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Laboratórios -->
            <div class="facility-card group">
                <div class="facility-image">
                    <img src="/img/instalacoes/grsi.jpg" 
                         alt="Laboratórios modernos" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="facility-info bg-white p-6 border-l-4 border-[rgb(11,182,185)]">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Laboratórios</h3>
                    <p class="text-gray-600 mb-4">Equipamentos modernos para aulas práticas de ciências e tecnologia.</p>
                    <a href="#" class="text-[rgb(11,182,185)] hover:text-[rgba(11,182,185,0.8)] font-medium inline-flex items-center">
                        Ver fotos <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Biblioteca -->
            <div class="facility-card group">
                <div class="facility-image">
                    <img src="/img/instalacoes/biblioteca.jpg" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="facility-info bg-white p-6 border-l-4 border-[rgb(11,182,185)]">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Biblioteca</h3>
                    <p class="text-gray-600 mb-4">Acervo com mais de 10.000 títulos e ambiente climatizado para estudos.</p>
                    <a href="#" class="text-[rgb(11,182,185)] hover:text-[rgba(11,182,185,0.8)] font-medium inline-flex items-center">
                        Ver fotos <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Refeitórios -->
            <div class="facility-card group">
                <div class="facility-image">
                    <img src="/img/instalacoes/refeitorio.jpeg" 
                         alt="Refeitórios espaçosos" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="facility-info bg-white p-6 border-l-4 border-[rgb(11,182,185)]">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Refeitórios</h3>
                    <p class="text-gray-600 mb-4">Ambientes higienizados com cardápio nutritivo supervisionado por nutricionista.</p>
                    <a href="#" class="text-[rgb(11,182,185)] hover:text-[rgba(11,182,185,0.8)] font-medium inline-flex items-center">
                        Ver fotos <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Sala do Psicólogo -->
            <div class="facility-card group">
                <div class="facility-image">
                    <img src="/img/instalacoes/psicologo.jpg" 
                         alt="Sala do psicólogo" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="facility-info bg-white p-6 border-l-4 border-[rgb(11,182,185)]">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Sala do Psicólogo</h3>
                    <p class="text-gray-600 mb-4">Acompanhamento profissional para desenvolvimento emocional dos alunos.</p>
                    <a href="#" class="text-[rgb(11,182,185)] hover:text-[rgba(11,182,185,0.8)] font-medium inline-flex items-center">
                        Ver fotos <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .facility-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .facility-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .facility-image {
        overflow: hidden;
    }
    
    .facility-card img {
        transition: transform 0.5s ease;
    }
    
    .facility-card:hover img {
        transform: scale(1.05);
    }
    
    .facility-info {
        transition: background-color 0.3s ease;
    }
    
    .facility-card:hover .facility-info {
        background-color: rgba(11, 182, 185, 0.05);
    }
</style>