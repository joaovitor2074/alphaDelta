<?php
// template-parts/header/header-main.php - VERSÃO SIMPLIFICADA
?>

<!-- Top Bar -->
<div class="top-bar" style="background: linear-gradient(90deg, #ea580c 0%, #3b82f6 100%); color: white; padding: 8px 24px;">
    <div class="top-bar-container" style="max-width: 1280px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 8px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-phone" style="font-size: 12px;"></i>
                <span style="font-size: 14px;">(11) 99999-9999</span>
            </div>
            <div class="desktop-only" style="display: none; align-items: center; gap: 8px;">
                <i class="fas fa-envelope" style="font-size: 12px;"></i>
                <span style="font-size: 14px;">contato@alphadelta.com</span>
            </div>
        </div>
        <a 
            href="https://wa.me/5511999999999"
            target="_blank"
            rel="noopener noreferrer"
            style="background: rgba(255, 255, 255, 0.2); padding: 4px 16px; border-radius: 9999px; font-size: 14px; display: flex; align-items: center; gap: 8px; transition: all 0.3s;"
            onmouseover="this.style.background='rgba(255, 255, 255, 0.3)'"
            onmouseout="this.style.background='rgba(255, 255, 255, 0.2)'"
        >
            <i class="fab fa-whatsapp"></i>
            <span>Fale Conosco</span>
        </a>
    </div>
</div>

<!-- Main Header -->
<header class="main-header" style="position: sticky; top: 0; z-index: 50; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(8px); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
    <div class="header-container" style="max-width: 1280px; margin: 0 auto; padding: 16px 24px;">
        <div class="header-content" style="display: flex; align-items: center; justify-content: space-between;">
            <!-- Logo -->
            <div class="logo-section" style="display: flex; align-items: center; gap: 16px;">
                <div class="logo-wrapper" style="display: flex; align-items: center; gap: 12px;">
                    <?php if (has_custom_logo()) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <img 
                            src="<?php echo get_template_directory_uri(); ?>/assets/images/Alpha_delta_2.png" 
                            alt="Alpha Delta" 
                            style="height: 48px; width: auto;"
                            onerror="this.src='https://via.placeholder.com/150x60/FF6B00/ffffff?text=Alpha+Delta'"
                        />
                    <?php endif; ?>
                    <div class="logo-text desktop-only" style="display: none;">
                        <div style="font-size: 24px; font-weight: 700;">
                            <span style="color: #ea580c;">Alpha</span>
                            <span style="color: #2563eb;">Delta</span>
                        </div>
                        <div style="font-size: 12px; color: #4b5563;">Sistemas Inteligentes & IA</div>
                    </div>
                </div>
            </div>

            <!-- Desktop Navigation -->
            <nav class="desktop-nav" style="display: none; align-items: center; gap: 32px;">
                <?php
                if (has_nav_menu('primary_menu')) {
                    wp_nav_menu([
                        'theme_location' => 'primary_menu',
                        'container' => false,
                        'menu_class' => 'nav-menu',
                        'items_wrap' => '<ul style="display: flex; align-items: center; gap: 32px;">%3$s</ul>',
                    ]);
                } else {
                    echo '<ul style="display: flex; align-items: center; gap: 32px;">';
                    echo '<li><a href="#home" style="color: #374151; font-weight: 500; transition: color 0.3s;">Home</a></li>';
                    echo '<li><a href="#solutions" style="color: #374151; font-weight: 500; transition: color 0.3s;">Soluções</a></li>';
                    echo '<li><a href="#about" style="color: #374151; font-weight: 500; transition: color 0.3s;">Sobre</a></li>';
                    echo '<li><a href="#contact" style="color: #374151; font-weight: 500; transition: color 0.3s;">Contato</a></li>';
                    echo '</ul>';
                }
                ?>
                <button class="cta-button" style="background: linear-gradient(90deg, #ea580c 0%, #3b82f6 100%); color: white; font-weight: 600; padding: 12px 24px; border-radius: 12px; border: none; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                    Solicitar Orçamento
                </button>
            </nav>

            <!-- Mobile Menu Button -->
            <button 
                class="mobile-menu-button"
                style="display: block; color: #374151; background: none; border: none; cursor: pointer;"
                aria-label="Abrir menu"
                onclick="toggleMobileMenu()"
            >
                <i class="fas fa-bars" style="font-size: 24px;"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu" style="display: none; margin-top: 16px; padding-bottom: 16px;">
            <div class="mobile-nav" style="display: flex; flex-direction: column; gap: 16px;">
                <a href="#home" style="color: #374151; font-weight: 500; padding: 8px 0; border-bottom: 1px solid #f3f4f6;">Home</a>
                <a href="#solutions" style="color: #374151; font-weight: 500; padding: 8px 0; border-bottom: 1px solid #f3f4f6;">Soluções</a>
                <a href="#about" style="color: #374151; font-weight: 500; padding: 8px 0; border-bottom: 1px solid #f3f4f6;">Sobre</a>
                <a href="#contact" style="color: #374151; font-weight: 500; padding: 8px 0; border-bottom: 1px solid #f3f4f6;">Contato</a>
                <button style="background: linear-gradient(90deg, #ea580c 0%, #3b82f6 100%); color: white; font-weight: 600; padding: 12px; border-radius: 12px; border: none; cursor: pointer; margin-top: 8px;">
                    Solicitar Orçamento
                </button>
            </div>
        </div>
    </div>
</header>

<script>
// Funções JavaScript inline para evitar dependências
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    const menuButton = document.querySelector('.mobile-menu-button i');
    
    if (mobileMenu.style.display === 'none' || mobileMenu.style.display === '') {
        mobileMenu.style.display = 'block';
        menuButton.classList.remove('fa-bars');
        menuButton.classList.add('fa-times');
    } else {
        mobileMenu.style.display = 'none';
        menuButton.classList.remove('fa-times');
        menuButton.classList.add('fa-bars');
    }
}

// Mostrar/ocultar elementos baseado no tamanho da tela
function handleResponsive() {
    const width = window.innerWidth;
    const desktopOnly = document.querySelectorAll('.desktop-only');
    const desktopNav = document.querySelector('.desktop-nav');
    const mobileButton = document.querySelector('.mobile-menu-button');
    
    if (width >= 768) {
        // Desktop
        desktopOnly.forEach(el => el.style.display = 'flex');
        if (desktopNav) desktopNav.style.display = 'flex';
        if (mobileButton) mobileButton.style.display = 'none';
        document.getElementById('mobileMenu').style.display = 'none';
    } else {
        // Mobile
        desktopOnly.forEach(el => el.style.display = 'none');
        if (desktopNav) desktopNav.style.display = 'none';
        if (mobileButton) mobileButton.style.display = 'block';
    }
}

// Executar ao carregar e redimensionar
window.addEventListener('load', handleResponsive);
window.addEventListener('resize', handleResponsive);
</script>

<style>
/* Estilos adicionais para o header */
@media (min-width: 768px) {
    .top-bar-container {
        flex-direction: row !important;
    }
    
    .top-bar-container > div {
        margin-bottom: 0 !important;
    }
    
    .desktop-only {
        display: flex !important;
    }
    
    .desktop-nav {
        display: flex !important;
    }
    
    .mobile-menu-button {
        display: none !important;
    }
}

/* Estilos de hover */
.nav-menu a:hover {
    color: #ea580c !important;
}

.cta-button:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2) !important;
}
</style>