<!-- Adicione esta seção após o hero -->
<section class=" bg-transparent">
  <div class="max-w-7xl mx-0 ">

    
    <!-- Container do Ticker -->
    <div class="relative overflow-hidden h-24 rounded-lg shadow-inner">
      <!-- Faixa de Rolagem -->
      <div class="absolute inset-y-0 left-0 flex items-center animate-ticker whitespace-nowrap">
        <!-- Stickers - Gerados via JavaScript -->
      </div>
    </div>
  </div>
</section>

<style>
  /* Animação do ticker */
  @keyframes ticker {
    0% { transform: translateX(0); }
    100% { transform: translateX(-100%); }
  }
  
  .animate-ticker {
    animation: ticker 80s linear infinite;
    display: inline-flex;
  }
  
  /* Estilo dos stickers */
  .sticker {
    display: inline-flex;
    align-items: center;
    height: 80px;
    margin: 0 15px;
    padding: 0 20px;
    background: linear-gradient(135deg, rgb(11, 182, 185), rgb(8, 145, 148));
    color: white;
    border-radius: 8px;
    font-weight: bold;
    font-size: 1.1rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    white-space: nowrap;
    transform: skewX(-10deg);
    transition: all 0.3s ease;
  }
  
  .sticker:hover {
    transform: skewX(-10deg) scale(1.05);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
  }
  
  .sticker-level {
    display: inline-block;
    padding: 3px 8px;
    background-color: rgba(255, 255, 255, 0.2);
    border-radius: 4px;
    font-size: 0.8rem;
    margin-right: 10px;
    transform: skewX(10deg);
  }
  
  .sticker-text {
    transform: skewX(10deg);
  }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const ticker = document.querySelector('.animate-ticker');
  const courses = [
    { level: 'Ensino médio', name: 'Análises Clínicas' },
    { level: 'Ensino médio', name: 'Farmácia' },
    { level: 'Ensino médio', name: 'Enfermagem' },
    { level: 'Ensino médio', name: 'Gestão de Sistemas Informáticos' },
    { level: 'Ensino médio', name: 'Energias e Instalações Elétricas' },
    { level: 'Ensino médio', name: 'Gestão Empresarial' },
    { level: 'Iniciação', name: 'Pré-classe' },
    { level: 'Ensino primário', name: '1ª à 6ª classe' },
    { level: 'IIº ciclo', name: '7ª à 9ª classe' }
  ];
  
  // Duplica os itens para efeito de rolagem contínua
  const duplicatedCourses = [...courses, ...courses];
  
  // Cria os stickers
  duplicatedCourses.forEach(course => {
    const sticker = document.createElement('div');
    sticker.className = 'sticker';
    sticker.innerHTML = `
      <span class="sticker-level">${course.level}</span>
      <span class="sticker-text">${course.name}</span>
    `;
    ticker.appendChild(sticker);
  });
  
  // Pausa animação no hover
  ticker.addEventListener('mouseenter', () => {
    ticker.style.animationPlayState = 'paused';
  });
  
  ticker.addEventListener('mouseleave', () => {
    ticker.style.animationPlayState = 'running';
  });
});
</script>