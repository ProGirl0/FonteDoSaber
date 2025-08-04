<!-- News Section -->
<section class="py-16 px-6 bg-white" id="noticias">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-[rgb(11,182,185)] mb-3 animate-fade-in">Notícias do Colégio</h2>
            <div class="w-24 h-1 bg-[rgb(11,182,185)] mx-auto mb-4"></div>
            <p class="text-lg text-gray-600">Fique por dentro das últimas novidades e acontecimentos</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main News -->
            <div class="lg:col-span-2">
                <div class="news-card-main group relative overflow-hidden rounded-lg">
                    <img src="/img/noticias/1.jpg" 
                         alt="Evento escolar" 
                         class="w-full h-96 object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 text-white">
                        <span class="inline-block px-3 py-1 bg-[rgb(11,182,185)] text-sm font-semibold mb-3">Evento</span>
                        <h3 class="text-2xl font-bold mb-2">Tarde Cultural 2023</h3>
                        <p class="mb-4">Um evento que visa propagar o abraço a cultura nacional.</p>
                        <div class="flex items-center text-sm">
                            <i class="bi bi-calendar mr-2"></i> 15 Nov • <i class="bi bi-clock ml-3 mr-2"></i> 14h-18h
                        </div>
                    </div>
                </div>
                        <!-- View All Button -->
        <div class="text-center mt-12">
            <a href="#" class="inline-flex items-center px-6 py-3 border-2 border-[rgb(11,182,185)] text-[rgb(11,182,185)] font-semibold rounded-full hover:bg-[rgb(11,182,185)] hover:text-white transition-all duration-300 group">
                Ver todas notícias
                <i class="bi bi-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
            </div>

            

            <!-- Secondary News -->
            <div class="space-y-6 border-l-2 border-[rgb(11,182,185,0.2)] pl-6">
                <!-- News 1 -->
                <div class="news-card group border-b border-gray-200 pb-6">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-32 h-32 overflow-hidden rounded-lg">
                            <img src="/img/noticias/2.jpg" 
                                 alt="Olimpíada" 
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                        </div>
                        <div>
                            <span class="inline-block px-2 py-1 bg-[rgb(11,182,185,0.1)] text-[rgb(11,182,185)] text-xs font-semibold mb-2">Campanha</span>
                            <h4 class="font-bold text-lg mb-1 group-hover:text-[rgb(11,182,185)] transition-colors">Solidariedade...</h4>
                            <p class="text-sm text-gray-600 mb-2">Estudantes do Fonte de Saber visitam o centro para entrega de donativos.</p>
                            <span class="text-xs text-gray-500"><i class="bi bi-clock mr-1"></i> 3 anos atrás</span>
                        </div>
                    </div>
                </div>

                <!-- News 2 -->
                <div class="news-card group border-b border-gray-200 pb-6">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-32 h-32 overflow-hidden rounded-lg">
                            <img src="/img/noticias/3.jpg" 
                                 alt="Evento" 
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                        </div>
                        <div>
                            <span class="inline-block px-2 py-1 bg-[rgb(11,182,185,0.1)] text-[rgb(11,182,185)] text-xs font-semibold mb-2">Evento</span>
                            <h4 class="font-bold text-lg mb-1 group-hover:text-[rgb(11,182,185)] transition-colors">Baptismo dos caloiros</h4>
                            <p class="text-sm text-gray-600 mb-2">Evento dedicado a dar às boas vindas aos novos estudantes do ensino médio</p>
                            <span class="text-xs text-gray-500"><i class="bi bi-clock mr-1"></i> 3 anos atrás</span>
                        </div>
                    </div>
                </div>

                <!-- News 3 -->
                <div class="news-card group">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-32 h-32 overflow-hidden rounded-lg">
                            <img src="/img/noticias/4.jpg" 
                                 alt="Palestra" 
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                        </div>
                        <div>
                            <span class="inline-block px-2 py-1 bg-[rgb(11,182,185,0.1)] text-[rgb(11,182,185)] text-xs font-semibold mb-2">Evento</span>
                            <h4 class="font-bold text-lg mb-1 group-hover:text-[rgb(11,182,185)] transition-colors">Novembro azul</h4>
                            <p class="text-sm text-gray-600 mb-2">Fonte de Saber dá boas vindas ao mês de Novembro, realizando um campanha sobre conscientização e prevenção contra câncer da próstata.</p>
                            <span class="text-xs text-gray-500"><i class="bi bi-clock mr-1"></i> 1 ano atrás</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</section>

<style>
    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fade-in {
        animation: fadeIn 1s ease-out;
    }
    
    /* News Card Hover Effects */
    .news-card-main:hover .news-card-main img {
        transform: scale(1.05);
    }
    
    .news-card:hover h4 {
        color: rgb(11, 182, 185);
    }
    
    /* Custom Dividers */
    .news-divider {
        border-top: 1px solid rgba(11, 182, 185, 0.2);
        margin: 1.5rem 0;
    }
</style>