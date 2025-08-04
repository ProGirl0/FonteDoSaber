<style>
    /* Animação dos Círculos Entrelaçados */
    @keyframes float-slow {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        25% { transform: translate(5vw, 7vh) rotate(5deg); }
        50% { transform: translate(-3vw, 10vh) rotate(-5deg); }
        75% { transform: translate(8vw, -5vh) rotate(5deg); }
    }
    
    @keyframes float-medium {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        25% { transform: translate(-8vw, 5vh) rotate(-3deg); }
        50% { transform: translate(6vw, -3vh) rotate(3deg); }
        75% { transform: translate(-5vw, 8vh) rotate(-3deg); }
    }
    
    @keyframes float-fast {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        25% { transform: translate(3vw, -6vh) rotate(2deg); }
        50% { transform: translate(-6vw, 3vh) rotate(-2deg); }
        75% { transform: translate(5vw, 5vh) rotate(2deg); }
    }
    
    @keyframes diagonal-move {
        0%, 100% { transform: translate(0, 0); }
        50% { transform: translate(10vw, -15vh); }
    }
    
    /* Animação das Bolhas Realistas */
    @keyframes bubble-float {
        0% { 
            transform: translateY(0) translateX(0) scale(0.3); 
            opacity: 0; 
        }
        10% { 
            opacity: 0.6; 
        }
        100% { 
            transform: translateY(-100vh) translateX(calc(var(--random-x) * 1vw)) scale(1); 
            opacity: 0; 
        }
    }
    
    .bubble {
        position: absolute;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: bubble-float calc(var(--duration) * 1s) infinite ease-in;
        bottom: -5%;
        left: calc(var(--random-pos) * 1%);
        width: calc(var(--size) * 1px);
        height: calc(var(--size) * 1px);
        filter: blur(0.5px);
        box-shadow: 
            0 0 2px rgba(255, 255, 255, 0.8),
            inset 0 0 5px rgba(255, 255, 255, 0.3);
    }
    
    /* Animação de Fade In */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Aplicando as animações */
    .animate-float-slow { animation: float-slow 18s infinite ease-in-out; }
    .animate-float-medium { animation: float-medium 14s infinite ease-in-out; }
    .animate-float-fast { animation: float-fast 10s infinite ease-in-out; }
    .animate-diagonal-move { animation: diagonal-move 16s infinite alternate ease-in-out; }
    .animate-fade-in { animation: fadeIn 1s ease-out forwards; }
    .animate-delay-100 { animation-delay: 0.1s; }
    .animate-delay-200 { animation-delay: 0.2s; }
    
    /* Efeito de reflexo nas bolhas */
    .bubble::after {
        content: '';
        position: absolute;
        top: 15%;
        left: 20%;
        width: 20%;
        height: 20%;
        background: rgba(255, 255, 255, 0.4);
        border-radius: 50%;
        filter: blur(1px);
    }
</style>


<section class="relative h-screen flex flex-col items-center justify-center text-white overflow-hidden" id="home">
    <!-- Background Image with Dark Overlay -->
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
             alt="Estudantes universitários em sala de aula" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-[rgba(10,45,45,0.89)] to-[rgba(24,112,113,0.88)]"></div>
    </div>

    <!-- Círculos Entrelaçados Complexos -->
    <div class="absolute inset-0 overflow-hidden">
        <!-- Círculo Principal -->
        <div class="absolute top-1/4 left-1/4 w-[30vw] h-[30vw] border-l border-teal-400 rounded-full animate-float-slow opacity-80 mix-blend-screen"></div>
        
        <!-- Círculo Secundário -->
        <div class="absolute top-1/3 right-1/4 w-[25vw] h-[25vw] border-r border-teal-300 rounded-full animate-float-medium opacity-80 mix-blend-screen"></div>
        
        <!-- Círculo Terciário -->
        <div class="absolute bottom-1/4 right-1/3 w-[20vw] h-[20vw] border-b border-teal-200 rounded-full animate-float-fast opacity-80 mix-blend-screen"></div>
        
        <!-- Círculo Quaternário -->
        <div class="absolute bottom-1/3 left-1/4 w-[22vw] h-[22vw] border-t border-teal-500 rounded-full animate-diagonal-move opacity-80 mix-blend-screen"></div>
    </div>
        <div class="absolute -top-1/2 left-1/2 w-[30vw] h-[30vw] border-l border-teal-400 rounded-full animate-float-slow opacity-80 mix-blend-screen"></div>
    <!-- Bolhas de Água Realistas (30 bolhas) -->
    <div class="absolute inset-0 overflow-hidden">
        <!-- Bolhas serão geradas via JavaScript abaixo -->
    </div>

    <!-- Conteúdo Principal -->
    <div class="relative z-10 text-center px-4">
        <h2 class="text-5xl md:text-6xl font-bold mb-4 animate-fade-in text-teal-400">Fonte de Saber</h2>
        <p class="text-xl md:text-2xl mb-8 animate-fade-in animate-delay-100">Juntos construímos um futuro melhor!</p>
        
        <button onclick=location.href="/pre-inscricao" class="bg-teal-500 hover:bg-teal-600 text-white px-8 py-3 rounded-full transition-all transform hover:scale-105 animate-fade-in animate-delay-200 shadow-lg shadow-teal-500/30">
            Inscrever-me
        </button>
    </div>


</section>


<script>
    // Gerador de bolhas realistas
    document.addEventListener('DOMContentLoaded', function() {
        const bubbleContainer = document.querySelector('#hero > div:nth-child(3)');
        const bubbleCount = 30;
        
        for (let i = 0; i < bubbleCount; i++) {
            const bubble = document.createElement('div');
            bubble.classList.add('bubble');
            
            // Variáveis aleatórias para cada bolha
            const size = Math.random() * 20 + 5; // 5-25px
            const duration = Math.random() * 10 + 8; // 8-18s
            const delay = Math.random() * 5; // 0-5s
            const randomPos = Math.random() * 100; // 0-100%
            const randomX = (Math.random() - 0.5) * 20; // -10 a 10vw
            
            bubble.style.setProperty('--size', size);
            bubble.style.setProperty('--duration', duration);
            bubble.style.setProperty('--delay', delay);
            bubble.style.setProperty('--random-pos', randomPos);
            bubble.style.setProperty('--random-x', randomX);
            bubble.style.animationDelay = `${delay}s`;
            
            bubbleContainer.appendChild(bubble);
        }
    });
</script>
