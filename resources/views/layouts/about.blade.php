<!-- Modern About Section with FadeIn Effect -->
<section class="py-20 px-4 bg-white" id="sobre">
    <div class="max-w-6xl mx-auto opacity-0 animate-fadeIn">
        <!-- Header Section -->
        <div class="text-center mb-16">
            <h2 class="text-5xl font-bold text-[rgb(11,182,185)] mb-4">
                <span class="inline-block transform transition hover:scale-110">
                    <i class="bi bi-info-circle mr-3"></i>Sobre Nós
                </span>
            </h2>
            <div class="w-24 h-1  bg-[rgb(11,182,185)] mx-auto mb-6"></div>
            
        </div>

        <!-- Content Layout -->
        <div class="flex flex-col lg:flex-row items-center gap-12 ">
            <!-- Image Section -->
            <div class="lg:w-1/2 w-full ">
                <div class="relative rounded-xl overflow-hidden shadow-2xl transform transition hover:scale-[1.02]">
                    <img src="/img/nos.jpg" 
                         alt="Equipe Travel" 
                         class="w-full h-auto object-cover"
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-[rgba(11,182,185,0.7)] to-transparent"></div>
                </div>
            </div>

            <!-- Info Section -->
            <div class="lg:w-1/2 w-full space-y-8">
                                <!-- Mission -->
                <div class="transform transition hover:-translate-y-1">
                    <div class="flex items-start">
                        <div class="bg-[rgb(11,182,185)] bg-opacity-10 p-3 rounded-full mr-4">
                            <i class="bi bi-lightbulb-fill text-2xl text-[rgb(11,182,185)]"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-[rgb(11,182,185)] mb-2">Missão</h3>
                            <p class="text-gray-600 leading-relaxed text-justify">
                                Democratizar o acesso a transportes de qualidade, gerando oportunidades para motoristas e garantindo comodidade para passageiros, com transparência em cada jornada.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Values -->
                <div class="transform transition hover:-translate-y-1">
                    <div class="flex items-start">
                        <div class="bg-[rgb(11,182,185)] bg-opacity-10 p-3 rounded-full mr-4">
                            <i class="bi bi-heart-fill text-2xl text-[rgb(11,182,185)]"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-[rgb(11,182,185)] mb-2">Valores</h3>
                            <p class="text-gray-600 leading-relaxed text-justify">
                                Inovação contínua, respeito às pessoas, segurança inegociável, sustentabilidade ambiental e responsabilidade social.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Animation CSS -->
<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn {
        animation: fadeIn 1s ease-out forwards;
    }
</style>