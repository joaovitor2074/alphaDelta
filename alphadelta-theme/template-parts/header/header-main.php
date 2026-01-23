<?php
// template-parts/header/header-main.php

// Definir URLs fixas para evitar erros
$home_url = esc_url(home_url('/'));
$portfolio_url = get_permalink(get_page_by_path('portfolio'));
$solucoes_url = get_permalink(get_page_by_path('solucoes'));
$chatbots_url = get_permalink(get_page_by_path('chatbots-ia'));
$precos_url = get_permalink(get_page_by_path('precos'));
$contato_url = get_permalink(get_page_by_path('contato'));

// Se páginas não existirem, usar URLs padrão
if (!$portfolio_url) $portfolio_url = home_url('/portfolio');
if (!$solucoes_url) $solucoes_url = home_url('/solucoes');
if (!$chatbots_url) $chatbots_url = home_url('/chatbots-ia');
if (!$precos_url_url) $precos_url = home_url('/precos');
if (!$contato_url) $contato_url = home_url('/contato');
?>

<!-- Top Bar - Informações de contato OTIMIZADA -->
<div class="alphadelta-topbar bg-gradient-to-r from-orange-500 to-blue-600 text-white py-2 md:py-2.5 text-xs md:text-sm">
    <div class="container">
        <div class="flex justify-between items-center px-2 md:px-0">
            <div class="flex items-center space-x-2 md:space-x-4 overflow-hidden">
                <a href="https://wa.me/5586994529292" target="_blank" class="flex items-center space-x-1 md:space-x-2 hover:text-orange-200 transition-colors duration-300 group flex-shrink-0">
                    <i class="fab fa-whatsapp text-sm md:text-lg group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs md:text-sm font-medium truncate">(86) 99452-9292</span>
                </a>
                <span class="text-white/30 hidden md:inline">|</span>
                <a href="mailto:contato@deltasolucao.com" class="hidden md:flex items-center space-x-2 hover:text-blue-200 transition-colors duration-300 group">
                    <i class="fas fa-envelope text-sm md:text-base group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm font-medium truncate">contato@deltasolucao.com</span>
                </a>
            </div>
            <div class="flex items-center">
                <a href="mailto:contato@deltasolucao.com" class="text-xs md:text-sm font-medium hover:text-orange-200 transition-colors duration-300 flex items-center space-x-1">
                    <i class="fas fa-envelope text-sm md:hidden"></i>
                    <span class="hidden md:inline truncate">contato@deltasolucao.com</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Header OTIMIZADO -->
<header class="alphadelta-header bg-white shadow-md sticky top-0 z-50 transition-all duration-300">
    <div class="container px-3 md:px-4">
        <div class="flex items-center justify-between py-2 md:py-3 lg:py-4">
            <!-- Logo OTIMIZADA -->
            <a href="<?php echo $home_url; ?>" class="flex items-center space-x-2 md:space-x-3 group z-20 flex-shrink-0">
                <div class="relative">
                    <img 
                        src="<?php echo get_template_directory_uri(); ?>/assets/img/deltalogo.png" 
                        alt="Alpha Delta - Sites & Chatbots IA" 
                        class="h-8 md:h-10 lg:h-12 w-auto transition-all duration-300 group-hover:scale-105 group-hover:rotate-2"
                        onerror="this.onerror=null; this.src='<?php echo get_template_directory_uri(); ?>/assets/images/Alpha_delta_2.png'"
                    />
                    <div class="absolute -bottom-1 -right-1 w-2 h-2 md:w-2.5 md:h-2.5 lg:w-3 lg:h-3 bg-gradient-to-r from-orange-500 to-blue-600 rounded-full animate-pulse"></div>
                </div>
                <div class="hidden sm:block border-l border-gray-200 pl-2 md:pl-3">
                    <div class="text-base md:text-lg lg:text-xl font-bold leading-tight bg-gradient-to-r from-orange-500 to-blue-600 bg-clip-text text-transparent">
                        AlphaDelta
                    </div>
                    <div class="text-xs text-gray-600 leading-tight font-medium">Sites & Chatbots IA</div>
                </div>
            </a>

            <!-- Desktop Navigation - CENTRALIZADA OTIMIZADA -->
            <nav class="hidden xl:flex items-center justify-center absolute left-1/2 transform -translate-x-1/2">
                <?php
                // Menu conforme solicitado: 6 itens
                $menu_items = [
                    'Início' => $home_url,
                    'Soluções' => $solucoes_url,
                    'Portfólio' => $portfolio_url,
                    'Chatbots IA' => $chatbots_url,
                    'Preços' => $precos_url,
                    'Contato' => $contato_url
                ];
                
                echo '<ul class="flex items-center space-x-0 lg:space-x-1">';
                foreach($menu_items as $label => $link) {
                    echo '<li class="relative group mx-0.5 lg:mx-1">';
                    echo '<a href="' . esc_url($link) . '" class="nav-link px-2 lg:px-4 py-2 text-gray-800 transition-all duration-300 text-xs lg:text-sm font-semibold relative block whitespace-nowrap">';
                    echo '<span class="relative z-10">' . $label . '</span>';
                    // Underline com gradiente da empresa (laranja → azul) - APENAS NO HOVER
                    echo '<span class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-orange-500 to-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-center rounded-full"></span>';
                    echo '</a>';
                    echo '</li>';
                }
                echo '</ul>';
                ?>
            </nav>

            <!-- Botão "Entrar em Contato" - OTIMIZADO PARA MOBILE -->
            <div class="hidden lg:flex items-center z-20">
                <a 
                    href="https://wa.me/5586994529292"
                    target="_blank"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 lg:px-5 lg:py-2.5 rounded-lg text-xs lg:text-sm font-semibold transition-all duration-300 hover:shadow-lg transform hover:-translate-y-0.5 flex items-center space-x-2 group shadow-md whitespace-nowrap"
                >
                    <i class="fab fa-whatsapp text-base lg:text-lg group-hover:scale-110 transition-transform"></i>
                    <span class="hidden sm:inline">Entrar em Contato</span>
                </a>
            </div>

            <!-- Mobile Menu Button OTIMIZADO -->
            <button 
                id="mobileMenuButton"
                class="lg:hidden text-gray-700 hover:text-orange-600 transition-colors duration-300 p-2 rounded-lg hover:bg-gray-100 z-20"
                aria-label="Abrir menu"
            >
                <div class="w-6 h-6 relative flex flex-col justify-center items-center">
                    <span class="block h-0.5 w-6 bg-gray-700 transform transition duration-300 ease-in-out absolute top-1/4"></span>
                    <span class="block h-0.5 w-6 bg-gray-700 transform transition duration-300 ease-in-out absolute top-1/2 -translate-y-1/2"></span>
                    <span class="block h-0.5 w-6 bg-gray-700 transform transition duration-300 ease-in-out absolute bottom-1/4"></span>
                </div>
            </button>

            <!-- Botão WhatsApp Mobile (apenas em telas pequenas) -->
            <a 
                href="https://wa.me/86994529292"
                target="_blank"
                class=" bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded-lg text-xs font-semibold transition-all duration-300 flex items-center space-x-1 group shadow-md ml-2 z-20"
            >
                <i class="fab fa-whatsapp text-sm group-hover:scale-110 transition-transform"></i>
                <span class="">WhatsApp</span>
                <span class="hidden sm:inline">Contato</span>
            </a>
        </div>

        <!-- Mobile Menu OTIMIZADO -->
        <div id="mobileMenu" class="lg:hidden hidden bg-white border-t border-gray-200 shadow-xl rounded-b-lg overflow-hidden absolute top-full left-0 right-0 z-50 mx-3 md:mx-4">
            <div class="flex flex-col py-2 bg-white max-h-[80vh] overflow-y-auto">
                <?php
                foreach($menu_items as $label => $link) {
                    echo '<a href="' . esc_url($link) . '" class="mobile-nav-link px-4 py-3 text-gray-800 hover:text-orange-600 hover:bg-orange-50 transition-all duration-300 border-b border-gray-100 last:border-b-0 flex items-center group relative overflow-hidden">';
                    echo '<div class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-orange-500 to-blue-600 mr-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex-shrink-0"></div>';
                    echo '<span class="font-medium text-sm md:text-base">' . $label . '</span>';
                    echo '<i class="fas fa-chevron-right text-gray-400 text-xs ml-auto group-hover:text-orange-600 group-hover:translate-x-1 transition-all duration-300 flex-shrink-0"></i>';
                    // Underline para mobile também
                    echo '<span class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-orange-500 to-blue-600 group-hover:w-full transition-all duration-300"></span>';
                    echo '</a>';
                }
                ?>
                <div class="px-4 py-3 border-t border-gray-100 mt-1">
                    <a 
                        href="https://wa.me/5586994529292"
                        target="_blank"
                        class="w-full text-center bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg text-sm font-semibold transition-all duration-300 hover:shadow-lg flex items-center justify-center space-x-2 group shadow-md"
                    >
                        <i class="fab fa-whatsapp text-lg group-hover:scale-110 transition-transform"></i>
                        <span>Entrar em Contato via WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Progress bar na scroll -->
    <div class="h-0.5 md:h-1 w-0 bg-gradient-to-r from-orange-500 via-blue-600 to-orange-500 absolute bottom-0 left-0 transition-all duration-300" id="scrollProgress"></div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');
    const scrollProgress = document.getElementById('scrollProgress');
    
    // Mobile menu toggle com animação melhorada
    if (mobileButton && mobileMenu) {
        mobileButton.addEventListener('click', function(e) {
            e.stopPropagation();
            const spans = mobileButton.querySelectorAll('span');
            
            if (mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.remove('hidden');
                mobileMenu.classList.remove('opacity-0', 'scale-95');
                mobileMenu.classList.add('opacity-100', 'scale-100');
                
                // Animação do botão hamburger para X
                spans[0].style.transform = 'rotate(45deg) translate(4px, 5px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(4px, -5px)';
                // Mudar cor para laranja
                spans.forEach(span => {
                    span.style.background = '#ea580c'; // orange-600
                });
            } else {
                mobileMenu.classList.remove('opacity-100', 'scale-100');
                mobileMenu.classList.add('opacity-0', 'scale-95');
                
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 300);
                
                // Voltar para hamburger
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
                // Voltar para cor cinza
                spans.forEach(span => {
                    span.style.background = '#374151'; // gray-700
                });
            }
        });
    }
    
    // Fechar menu ao clicar fora
    document.addEventListener('click', function(event) {
        if (mobileMenu && !mobileMenu.classList.contains('hidden') && 
            !mobileMenu.contains(event.target) && 
            !mobileButton.contains(event.target)) {
            mobileMenu.classList.remove('opacity-100', 'scale-100');
            mobileMenu.classList.add('opacity-0', 'scale-95');
            
            setTimeout(() => {
                mobileMenu.classList.add('hidden');
                const spans = mobileButton.querySelectorAll('span');
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
                spans.forEach(span => {
                    span.style.background = '#374151';
                });
            }, 300);
        }
    });
    
    // Fechar menu ao clicar em um link
    document.querySelectorAll('#mobileMenu a').forEach(link => {
        link.addEventListener('click', function() {
            mobileMenu.classList.remove('opacity-100', 'scale-100');
            mobileMenu.classList.add('opacity-0', 'scale-95');
            
            setTimeout(() => {
                mobileMenu.classList.add('hidden');
                const spans = mobileButton.querySelectorAll('span');
                spans[0].style.transform = 'none';
                spans[1].style.opacity = '1';
                spans[2].style.transform = 'none';
                spans.forEach(span => {
                    span.style.background = '#374151';
                });
            }, 300);
        });
    });
    
    // Scroll progress bar
    window.addEventListener('scroll', function() {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        
        if (scrollProgress) {
            scrollProgress.style.width = scrolled + '%';
        }
        
        // Header scroll effect
        const header = document.querySelector('.alphadelta-header');
        if (window.scrollY > 30) {
            header.classList.add('shadow-lg', 'bg-white/95', 'backdrop-blur-sm', 'py-1');
            header.querySelector('.container > div').classList.add('py-2');
        } else {
            header.classList.remove('shadow-lg', 'bg-white/95', 'backdrop-blur-sm', 'py-1');
            header.querySelector('.container > div').classList.remove('py-2');
        }
    });
    
    // Smooth scroll para links internos (âncoras)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#' || href === '#!') return;
            
            // Verificar se é um link âncora (começa com #)
            if (href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    const headerHeight = document.querySelector('.alphadelta-header').offsetHeight;
                    const targetPosition = target.offsetTop - headerHeight - 20;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Fechar menu mobile se aberto
                    if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                        mobileButton.click();
                    }
                }
            }
        });
    });
    
    // Adicionar classe ativa para link atual
    const currentPath = window.location.pathname;
    const currentHash = window.location.hash;
    
    document.querySelectorAll('.nav-link').forEach(link => {
        const linkHref = link.getAttribute('href');
        
        // Para links âncora na mesma página
        if (linkHref.startsWith('#') && currentHash === linkHref && currentPath === '/') {
            const underline = link.querySelector('span:last-child');
            if (underline) {
                underline.style.transform = 'scaleX(1)';
            }
        }
        
        // Para links de página completa
        if (!linkHref.startsWith('#') && !linkHref.startsWith('http')) {
            const linkPath = linkHref.replace(window.location.origin, '');
            if (currentPath === linkPath) {
                const underline = link.querySelector('span:last-child');
                if (underline) {
                    underline.style.transform = 'scaleX(1)';
                }
            }
        }
        
        // Para links externos (URL completa)
        if (linkHref.startsWith('http')) {
            try {
                const linkUrl = new URL(linkHref);
                if (window.location.origin === linkUrl.origin && currentPath === linkUrl.pathname) {
                    const underline = link.querySelector('span:last-child');
                    if (underline) {
                        underline.style.transform = 'scaleX(1)';
                    }
                }
            } catch (e) {
                // URL inválida, ignorar
            }
        }
    });
    
    // Ajustar altura do menu mobile baseado na viewport
    function adjustMobileMenuHeight() {
        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
            const viewportHeight = window.innerHeight;
            const menuTop = mobileMenu.getBoundingClientRect().top;
            const maxHeight = viewportHeight - menuTop - 20;
            mobileMenu.style.maxHeight = maxHeight + 'px';
        }
    }
    
    window.addEventListener('resize', adjustMobileMenuHeight);
});
</script>

<style>
/* Reset para garantir visibilidade */
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    background-color: #f9fafb;
    overflow-x: hidden;
}

/* Container responsivo */
.container {
    width: 100%;
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 1rem;
}

@media (min-width: 640px) {
    .container {
        padding: 0 1.5rem;
    }
}

@media (min-width: 1024px) {
    .container {
        padding: 0 2rem;
    }
}

/* Animações personalizadas */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

#mobileMenu {
    animation: slideDown 0.2s ease-out forwards;
}

/* LINKS DA NAVBAR CENTRALIZADOS - UNDERLINE APENAS NO HOVER */
.nav-link {
    color: #1f2937 !important; /* gray-800 */
    text-decoration: none !important;
    position: relative;
    display: block;
}

.nav-link:hover {
    color: #1f2937 !important; /* Mantém a mesma cor no hover */
}

/* Underline gradiente - APENAS NO HOVER (animação de escala) */
.nav-link span:last-child {
    display: block !important;
    visibility: visible !important;
    background: linear-gradient(to right, #f97316, #3b82f6) !important; /* orange-500 to blue-600 */
    transform: scaleX(0);
    transform-origin: center;
    transition: transform 0.3s ease;
    height: 2px !important;
    bottom: 0 !important;
    border-radius: 1px;
}

.nav-link:hover span:last-child {
    transform: scaleX(1) !important;
}

/* Botão "Entrar em Contato" - LARANJA COM HOVER LARANJA MAIS ESCURO */
.bg-orange-500 {
    background-color: #f97316 !important; /* orange-500 */
    color: white !important;
}

.bg-orange-500:hover {
    background-color: #ea580c !important; /* orange-600 - um pouco mais escuro */
    transform: translateY(-2px) !important;
    box-shadow: 0 10px 25px -5px rgba(249, 115, 22, 0.4) !important;
}

/* Efeito de onda no hover dos links mobile */
.mobile-nav-link {
    position: relative;
    overflow: hidden;
}

.mobile-nav-link:hover {
    color: #ea580c !important; /* laranja-600 no hover do mobile */
}

.mobile-nav-link:hover span:last-child {
    background: linear-gradient(to right, #f97316, #3b82f6) !important;
}

/* Estilo para links ativos no desktop */
.nav-link.active span:last-child {
    transform: scaleX(1) !important;
}

/* Garantir que a navbar seja visível */
.alphadelta-header {
    background-color: white !important;
}

@media (min-width: 1280px) {
    .alphadelta-header nav {
        display: flex !important;
        visibility: visible !important;
        opacity: 1 !important;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
    }
    
    /* Ajuste para centralizar a navegação */
    .alphadelta-header .container > div {
        position: relative;
    }
}

/* Melhorar contraste e visibilidade */
.alphadelta-topbar {
    background: linear-gradient(90deg, #f97316, #3b82f6) !important;
}

.alphadelta-header {
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

/* Corrigir cores de hover dos botões */
.hover\:text-orange-200:hover {
    color: #fed7aa !important;
}

.hover\:text-blue-200:hover {
    color: #bfdbfe !important;
}

.hover\:text-orange-600:hover {
    color: #ea580c !important;
}

/* Garantir que os links não herdem cores incorretas */
a {
    text-decoration: none;
    color: inherit;
}

/* Melhorar visibilidade do menu mobile */
#mobileMenu {
    background-color: white !important;
    border: 1px solid #e5e7eb;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
}

.mobile-nav-link {
    background-color: white !important;
}

.mobile-nav-link:hover {
    background-color: #fff7ed !important; /* orange-50 */
}

/* Ajuste de z-index para garantir que elementos fiquem acima */
.alphadelta-header {
    z-index: 50;
}

/* Animação suave para o botão */
.bg-orange-500 {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

/* Ícone do WhatsApp com animação */
.fa-whatsapp {
    transition: transform 0.3s ease !important;
}

/* Botão mobile ajustado */
#mobileMenu .bg-orange-500 {
    margin: 0 auto;
    max-width: 100%;
}

/* Otimizações para telas pequenas */
@media (max-width: 640px) {
    .alphadelta-topbar {
        font-size: 0.75rem;
    }
    
    .alphadelta-header .container > div {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
    
    #mobileMenu {
        margin-left: 0.5rem;
        margin-right: 0.5rem;
    }
}

/* Otimizações para telas médias */
@media (min-width: 640px) and (max-width: 1024px) {
    .nav-link {
        font-size: 0.875rem;
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
}

/* Evitar quebra de texto nos botões */
.whitespace-nowrap {
    white-space: nowrap;
}

/* Truncar texto muito longo */
.truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Evitar que o menu mobile ultrapasse a tela */
#mobileMenu {
    max-height: calc(100vh - 80px);
    overflow-y: auto;
}

/* Scrollbar personalizada para o menu mobile */
#mobileMenu::-webkit-scrollbar {
    width: 4px;
}

#mobileMenu::-webkit-scrollbar-track {
    background: #f1f1f1;
}

#mobileMenu::-webkit-scrollbar-thumb {
    background: #f97316;
    border-radius: 2px;
}

#mobileMenu::-webkit-scrollbar-thumb:hover {
    background: #ea580c;
}
</style>