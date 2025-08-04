<!-- Modern Auto Gallery Section -->
<section class="py-20 px-4 bg-white" id="galeria">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-16 opacity-0 animate-fadeIn">
            <h2 class="text-5xl font-bold text-[rgb(11,182,185)] mb-4">
                <i class="bi bi-images mr-3"></i>Nossa Galeria
            </h2>
            <div class="w-24 h-1 bg-[rgb(11,182,185)] mx-auto mb-6"></div>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Explore nossos espaços através de imagens que capturam a essência da nossa instituição.
            </p>
        </div>

        <!-- Gallery Layout Container -->
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Main Slide Container (Left) -->
            <div class="gallery-container relative h-[500px] lg:h-[600px] lg:w-2/3 overflow-hidden rounded-2xl shadow-xl">
                <!-- Navigation Arrows -->
                <button class="gallery-prev absolute left-4 top-1/2 z-10 -translate-y-1/2 bg-white/80 text-[rgb(11,182,185)] p-3 rounded-full shadow-lg hover:bg-[rgb(11,182,185)] hover:text-white transition-all duration-300">
                    <i class="bi bi-chevron-left text-2xl"></i>
                </button>
                <button class="gallery-next absolute right-4 top-1/2 z-10 -translate-y-1/2 bg-white/80 text-[rgb(11,182,185)] p-3 rounded-full shadow-lg hover:bg-[rgb(11,182,185)] hover:text-white transition-all duration-300">
                    <i class="bi bi-chevron-right text-2xl"></i>
                </button>

                <!-- Gallery Slides -->
                <div class="gallery-track flex h-full transition-transform duration-700 ease-in-out">
                    <!-- Slide 1 -->
                    <div class="gallery-slide min-w-full relative">
                        <img src="/img/galeria/1.jpg" 
                             alt="Laboratório de ciências" 
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-8">
                            <div class="text-white">
                                <h3 class="text-3xl font-bold mb-2">Laboratórios Modernos</h3>
                                <p class="text-lg max-w-2xl">Equipamentos de última geração para pesquisa e experimentação científica.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="gallery-slide min-w-full relative">
                        <img src="/img/galeria/2.jpg" 
                             alt="Biblioteca ampla" 
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-8">
                            <div class="text-white">
                                <h3 class="text-3xl font-bold mb-2">Biblioteca Completa</h3>
                                <p class="text-lg max-w-2xl">Ambiente silencioso e acolhedor com vasto acervo para estudos.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="gallery-slide min-w-full relative">
                        <img src="/img/galeria/3.jpg" 
                             alt="Refeitório espaçoso" 
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-8">
                            <div class="text-white">
                                <h3 class="text-3xl font-bold mb-2">Refeitórios Aconchegantes</h3>
                                <p class="text-lg max-w-2xl">Cardápio balanceado e espaços para convivência entre alunos.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 4 -->
                    <div class="gallery-slide min-w-full relative">
                        <img src="/img/galeria/4.jpg" 
                             alt="Sala de aconselhamento" 
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-8">
                            <div class="text-white">
                                <h3 class="text-3xl font-bold mb-2">Apoio Psicológico</h3>
                                <p class="text-lg max-w-2xl">Ambiente seguro para atendimento e orientação profissional.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gallery Dots -->
                <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-2 z-10">
                    <button class="gallery-dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all" data-index="0"></button>
                    <button class="gallery-dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all" data-index="1"></button>
                    <button class="gallery-dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all" data-index="2"></button>
                    <button class="gallery-dot w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all" data-index="3"></button>
                </div>
            </div>

            <!-- Thumbnail Container (Right) -->
            <div class="lg:w-1/3 flex flex-col gap-4">
                <!-- First Row -->
                <div class="flex gap-4">
                    <div class="gallery-thumb cursor-pointer overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-all flex-1">
                        <img src="/img/galeria/5.jpg" 
                             alt="Laboratório" 
                             class="w-full h-full max-h-40 object-cover hover:scale-105 transition-transform duration-300"
                             data-index="0">
                    </div>
                    <div class="gallery-thumb cursor-pointer overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-all flex-1">
                        <img src="/img/galeria/6.jpg" 
                             alt="Biblioteca" 
                             class="w-full h-full max-h-40 object-cover hover:scale-105 transition-transform duration-300"
                             data-index="1">
                    </div>
                </div>
                
                <!-- Second Row -->
                <div class="flex gap-4">
                    <div class="gallery-thumb cursor-pointer overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-all flex-1">
                        <img src="/img/galeria/7.jpg" 
                             alt="Refeitório" 
                             class="w-full h-full max-h-40 object-cover hover:scale-105 transition-transform duration-300"
                             data-index="2">
                    </div>
                    <div class="gallery-thumb cursor-pointer overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-all flex-1">
                        <img src="/img/galeria/8.jpg" 
                             alt="Aconselhamento" 
                             class="w-full h-full max-h-40 object-cover hover:scale-105 transition-transform duration-300"
                             data-index="3">
                    </div>
                </div>
                <!-- Second Row -->
                <div class="flex gap-4">
                    <div class="gallery-thumb cursor-pointer overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-all flex-1">
                        <img src="/img/galeria/8.jpg" 
                             alt="Refeitório" 
                             class="w-full h-full max-h-40 object-cover hover:scale-105 transition-transform duration-300"
                             data-index="2">
                    </div>
                    <div class="gallery-thumb cursor-pointer overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-all flex-1">
                        <img src="/img/galeria/9.jpg" 
                             alt="Aconselhamento" 
                             class="w-full h-full max-h-40 object-cover hover:scale-105 transition-transform duration-300"
                             data-index="3">
                    </div>
                </div>

                
                <!-- View More Button -->
                <div class="mt-4 text-center">
                    <a href="#Gallery" class="inline-block px-6 py-3 bg-[rgb(11,182,185)] text-white rounded-lg shadow-md hover:bg-[rgb(9,160,163)] transition-all duration-300">
                        Ver Mais Fotos <i class="bi bi-arrow-right ml-2"></i>
                    </a>
                </div>
                
            </div>
        </div>
    </div>
</section>

<!-- Gallery JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const track = document.querySelector('.gallery-track');
        const slides = Array.from(document.querySelectorAll('.gallery-slide'));
        const dots = Array.from(document.querySelectorAll('.gallery-dot'));
        const thumbs = Array.from(document.querySelectorAll('.gallery-thumb img'));
        const prevBtn = document.querySelector('.gallery-prev');
        const nextBtn = document.querySelector('.gallery-next');
        
        let currentIndex = 0;
        let autoSlideInterval;
        
        // Set up gallery
        const updateGallery = () => {
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
            
            // Update dots
            dots.forEach((dot, index) => {
                dot.classList.toggle('bg-white', index === currentIndex);
                dot.classList.toggle('w-3', index !== currentIndex);
                dot.classList.toggle('w-6', index === currentIndex);
            });
            
            // Reset auto slide timer
            resetAutoSlide();
        };
        
        // Auto slide function
        const autoSlide = () => {
            currentIndex = (currentIndex + 1) % slides.length;
            updateGallery();
        };
        
        // Reset auto slide timer
        const resetAutoSlide = () => {
            clearInterval(autoSlideInterval);
            autoSlideInterval = setInterval(autoSlide, 5000);
        };
        
        // Start auto slide
        resetAutoSlide();
        
        // Navigation events
        nextBtn.addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % slides.length;
            updateGallery();
        });
        
        prevBtn.addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            updateGallery();
        });
        
        // Dot navigation
        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                currentIndex = parseInt(dot.getAttribute('data-index'));
                updateGallery();
            });
        });
        
        // Thumbnail navigation
        thumbs.forEach(thumb => {
            thumb.addEventListener('click', () => {
                currentIndex = parseInt(thumb.getAttribute('data-index'));
                updateGallery();
            });
        });
        
        // Pause on hover
        const galleryContainer = document.querySelector('.gallery-container');
        galleryContainer.addEventListener('mouseenter', () => {
            clearInterval(autoSlideInterval);
        });
        
        galleryContainer.addEventListener('mouseleave', resetAutoSlide);
        
        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') {
                currentIndex = (currentIndex + 1) % slides.length;
                updateGallery();
            } else if (e.key === 'ArrowLeft') {
                currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                updateGallery();
            }
        });
    });
</script>

<!-- Animation CSS -->
<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn {
        animation: fadeIn 1s ease-out forwards;
    }
    
    .gallery-slide {
        transition: opacity 0.5s ease;
    }
    
    .gallery-track {
        will-change: transform;
    }
</style>