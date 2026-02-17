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
if (!$precos_url) $precos_url = home_url('/precos');
if (!$contato_url) $contato_url = home_url('/contato');

// Menu items
$menu_items = [
    'Início' => $home_url,
    'Soluções' => $solucoes_url,
    'Portfólio' => $portfolio_url,
    'Chatbots IA' => $chatbots_url,
    'Preços' => $precos_url,
    'Contato' => $contato_url
];

// Função para verificar se o link está ativo
function is_menu_item_active($item_url, $home_url) {
    $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    
    // Para a página inicial
    if ($item_url === $home_url) {
        return is_front_page() || is_home();
    }
    
    // Para outras páginas
    $item_path = parse_url($item_url, PHP_URL_PATH);
    $current_path = parse_url($current_url, PHP_URL_PATH);
    
    // Remove a barra final para comparação
    $item_path = rtrim($item_path, '/');
    $current_path = rtrim($current_path, '/');
    
    // Se o caminho atual começar com o caminho do item (para páginas filhas)
    return ($item_path && $current_path && strpos($current_path, $item_path) === 0);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* RESET BÁSICO */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        /* CORES DA EMPRESA */
        :root {
            --orange: #f97316;
            --orange-dark: #ea580c;
            --blue: #3b82f6;
            --blue-dark: #2563eb;
            --dark-bg: #0a0f2b;
            --dark-light: #121836;
            --white: #ffffff;
            --gray-light: #f3f4f6;
            --gray: #9ca3af;
            --gray-dark: #4b5563;
        }

        /* CONTAINER */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px;
            width: 100%;
        }

        /* TOP BAR */
        .top-bar {
            background: linear-gradient(90deg, var(--orange), var(--blue));
            color: var(--white);
            padding: 10px 0;
            font-size: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .contact-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .contact-link {
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .contact-link:hover {
            color: #ffedd5;
            transform: translateY(-1px);
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-link {
            color: var(--white);
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            color: #ffedd5;
            transform: scale(1.1);
        }

        /* HEADER PRINCIPAL */
        .main-header {
            background: var(--dark-bg);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 0;
            position: relative;
        }

        /* LOGO */
        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 15px;
        }

        .logo-img-container {
            position: relative;
            width: 140px;
            height: 55px;
        }

        .logo-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            position: relative;
            z-index: 2;
        }

        .logo-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, var(--orange), var(--blue));
            border-radius: 50%;
            filter: blur(10px);
            opacity: 0.2;
            z-index: 1;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .logo-title {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(90deg, var(--white), var(--orange), var(--blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }

        .logo-subtitle {
            font-size: 12px;
            color: var(--gray);
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 600;
            margin-top: 2px;
        }

        /* NAVEGAÇÃO DESKTOP */
        .desktop-nav {
            display: none;
        }

        @media (min-width: 1024px) {
            .desktop-nav {
                display: block;
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
            }
        }

        .nav-menu {
            display: flex;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 8px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            gap: 2px;
        }

        .nav-item {
            list-style: none;
        }

        .nav-link {
            display: block;
            padding: 12px 20px;
            color: #d1d5db;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--white);
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-link.active {
            color: var(--white);
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.2), rgba(59, 130, 246, 0.2));
        }

        .nav-indicator {
            position: absolute;
            bottom: 4px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: linear-gradient(90deg, var(--orange), var(--blue));
            border-radius: 2px;
        }

        /* BOTÕES DE AÇÃO */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* BOTÃO WHATSAPP DESKTOP */
        .cta-button-desktop {
            display: none;
        }

        @media (min-width: 768px) {
            .cta-button-desktop {
                display: flex;
                align-items: center;
                gap: 10px;
                background: linear-gradient(90deg, var(--orange), var(--blue));
                color: var(--white);
                text-decoration: none;
                padding: 12px 24px;
                border-radius: 10px;
                font-weight: 600;
                font-size: 14px;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }
        }

        .cta-button-desktop:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.4);
        }

        .cta-button-desktop:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .cta-button-desktop:hover:before {
            left: 100%;
        }

        /* BOTÃO WHATSAPP MOBILE */
        .cta-button-mobile {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: linear-gradient(90deg, var(--orange), var(--blue));
            color: var(--white);
            border-radius: 50%;
            text-decoration: none;
            position: relative;
            transition: all 0.3s ease;
        }

        @media (min-width: 768px) {
            .cta-button-mobile {
                display: none;
            }
        }

        .cta-button-mobile:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.4);
        }

        .whatsapp-dot {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 8px;
            height: 8px;
            background: #25D366;
            border-radius: 50%;
            animation: ping 1.5s infinite;
        }

        @keyframes ping {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            100% {
                transform: scale(2);
                opacity: 0;
            }
        }

        /* BOTÃO MENU MOBILE */
        .menu-toggle {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            width: 30px;
            height: 24px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        @media (min-width: 1024px) {
            .menu-toggle {
                display: none;
            }
        }

        .menu-toggle span {
            display: block;
            height: 3px;
            width: 100%;
            background: var(--white);
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
            background: var(--orange);
        }

        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
            background: var(--blue);
        }

        /* MENU MOBILE */
        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 300px;
            height: 100vh;
            background: var(--dark-bg);
            box-shadow: -5px 0 30px rgba(0, 0, 0, 0.3);
            z-index: 1001;
            transition: right 0.4s ease;
            padding: 100px 20px 30px;
            overflow-y: auto;
        }

        .mobile-menu.active {
            right: 0;
        }

        .mobile-menu-content {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .mobile-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 16px 20px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .mobile-link:hover,
        .mobile-link.active {
            color: var(--white);
            background: rgba(255, 255, 255, 0.1);
        }

        .mobile-dot {
            width: 8px;
            height: 8px;
            background: var(--gray);
            border-radius: 50%;
        }

        .mobile-link.active .mobile-dot {
            background: linear-gradient(90deg, var(--orange), var(--blue));
        }

        .mobile-link i {
            margin-left: auto;
            font-size: 12px;
        }

        .mobile-cta {
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px;
            background: linear-gradient(90deg, var(--orange), var(--blue));
            color: var(--white);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .mobile-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(249, 115, 22, 0.3);
        }

        /* OVERLAY DO MENU MOBILE */
        .menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(3px);
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .menu-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* SCROLL PROGRESS */
        .scroll-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, var(--orange), var(--blue));
            transition: width 0.1s;
            z-index: 1002;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 768px) {
            .top-bar .container {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .contact-info {
                flex-direction: column;
                gap: 10px;
            }
            
            .social-links {
                display: none;
            }
            
            .logo-title {
                font-size: 20px;
            }
            
            .logo-subtitle {
                font-size: 10px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }
            
            .mobile-menu {
                width: 280px;
            }
        }

        /* UTILITÁRIOS */
        .hidden {
            display: none !important;
        }

        .text-white {
            color: var(--white) !important;
        }

        .bg-dark {
            background: var(--dark-bg) !important;
        }
    </style>
</head>
<body>
    <!-- TOP BAR -->
    <div class="top-bar">
        <div class="container">
            <div class="contact-info">
                <a href="https://wa.me/558632230619?text=Olá%21%20Vim%20pelo%20site%20e%20gostaria%20de%20mais%20informações%20😊"
   onclick="return gtag_report_conversion('https://wa.me/558632230619?text=Olá%21%20Vim%20pelo%20site%20e%20gostaria%20de%20mais%20informações%20😊');"
   target="_blank"
   class="contact-link">
    <i class="fab fa-whatsapp"></i>
    <span>(86) 3223-0619</span>
</a>
                
            </div>
            <div class="social-links">
                <a href="mailto:alphadelta.teresina@gmail.com" class="contact-link">
                    <i class="fas fa-envelope"></i>
                    <span>alphadelta.teresina@gmail.com</span>
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN HEADER -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- LOGO -->
                <a href="<?php echo $home_url; ?>" class="logo">
                    <div class="logo-img-container">
                        <img 
                            src="<?php echo get_template_directory_uri(); ?>/assets/img/deltalogo.png" 
                            alt="Alpha Delta" 
                            class="logo-img"
                            onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text x=%2250%22 y=%2250%22 font-size=%2280%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23f97316%22>Δ</text></svg>'"
                        >
                        <div class="logo-glow"></div>
                    </div>
                </a>

                <!-- DESKTOP NAVIGATION -->
                <nav class="desktop-nav">
                    <ul class="nav-menu">
                        <?php foreach($menu_items as $label => $link): 
                            $is_active = is_menu_item_active($link, $home_url);
                        ?>
                            <li class="nav-item">
                                <a href="<?php echo esc_url($link); ?>" class="nav-link <?php echo $is_active ? 'active' : ''; ?>">
                                    <?php echo $label; ?>
                                    <?php if($is_active): ?>
                                        <div class="nav-indicator"></div>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>

                <!-- HEADER ACTIONS -->
                <div class="header-actions">
                    <!-- BOTÃO WHATSAPP DESKTOP -->
                   <a href="https://wa.me/558632230619?text=Olá%21%20Vim%20pelo%20site%20e%20gostaria%20de%20mais%20informações%20😊"
   onclick="return gtag_report_conversion('https://wa.me/558632230619?text=Olá%21%20Vim%20pelo%20site%20e%20gostaria%20de%20mais%20informações%20😊');"
   target="_blank"
   class="cta-button-desktop">
    <i class="fab fa-whatsapp"></i>
    <span>Entrar em Contato</span>
</a>


                    <!-- BOTÃO WHATSAPP MOBILE -->
                    <a href="https://wa.me/558632230619?text=Olá%21%20Vim%20pelo%20site%20e%20gostaria%20de%20mais%20informações%20😊"
   onclick="return gtag_report_conversion('https://wa.me/558632230619?text=Olá%21%20Vim%20pelo%20site%20e%20gostaria%20de%20mais%20informações%20😊');"
   target="_blank"
   class="cta-button-mobile">
    <i class="fab fa-whatsapp"></i>
    <div class="whatsapp-dot"></div>
</a>

                    <!-- BOTÃO MENU MOBILE -->
                    <button class="menu-toggle" id="menuToggle">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>

            <!-- SCROLL PROGRESS -->
            <div class="scroll-progress" id="scrollProgress"></div>
        </div>
    </header>

    <!-- MOBILE MENU -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-content">
            <?php foreach($menu_items as $label => $link): 
                $is_active = is_menu_item_active($link, $home_url);
            ?>
                <a href="<?php echo esc_url($link); ?>" class="mobile-link <?php echo $is_active ? 'active' : ''; ?>">
                    <div class="mobile-dot"></div>
                    <span><?php echo $label; ?></span>
                    <i class="fas fa-chevron-right"></i>
                </a>
            <?php endforeach; ?>
            
            <a href="https://wa.me/558632230619?text=Olá%21%20Vim%20pelo%20site%20e%20gostaria%20de%20mais%20informações%20😊"
   onclick="return gtag_report_conversion('https://wa.me/558632230619?text=Olá%21%20Vim%20pelo%20site%20e%20gostaria%20de%20mais%20informações%20😊');"
   target="_blank"
   class="mobile-cta">
    <i class="fab fa-whatsapp"></i>
    <span>Conversar no WhatsApp</span>
</a>
        </div>
    </div>

    <!-- MENU OVERLAY -->
    <div class="menu-overlay" id="menuOverlay"></div>

    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elementos do DOM
            const menuToggle = document.getElementById('menuToggle');
            const mobileMenu = document.getElementById('mobileMenu');
            const menuOverlay = document.getElementById('menuOverlay');
            const scrollProgress = document.getElementById('scrollProgress');
            const header = document.querySelector('.main-header');
            
            // Toggle do menu mobile
            menuToggle.addEventListener('click', function() {
                this.classList.toggle('active');
                mobileMenu.classList.toggle('active');
                menuOverlay.classList.toggle('active');
                document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
            });
            
            // Fechar menu ao clicar no overlay
            menuOverlay.addEventListener('click', function() {
                menuToggle.classList.remove('active');
                mobileMenu.classList.remove('active');
                this.classList.remove('active');
                document.body.style.overflow = '';
            });
            
            // Fechar menu ao clicar em um link
            document.querySelectorAll('.mobile-link, .mobile-cta').forEach(link => {
                link.addEventListener('click', function() {
                    menuToggle.classList.remove('active');
                    mobileMenu.classList.remove('active');
                    menuOverlay.classList.remove('active');
                    document.body.style.overflow = '';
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
                
                // Efeito no header ao scroll
                if (window.scrollY > 100) {
                    header.style.boxShadow = '0 8px 30px rgba(0, 0, 0, 0.3)';
                    header.style.background = 'rgba(10, 15, 43, 0.95)';
                    header.style.backdropFilter = 'blur(10px)';
                } else {
                    header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.2)';
                    header.style.background = 'var(--dark-bg)';
                    header.style.backdropFilter = 'none';
                }
            });
            
            // VERIFICAÇÃO CORRIGIDA DO LINK ATIVO
            function updateActiveLinks() {
                const currentPath = window.location.pathname;
                const homePath = '/';
                
                // Para desktop
                document.querySelectorAll('.nav-link').forEach(link => {
                    const linkHref = link.getAttribute('href');
                    const linkUrl = new URL(linkHref, window.location.origin);
                    const linkPath = linkUrl.pathname;
                    
                    // Remove a barra final para comparação
                    const cleanCurrentPath = currentPath.replace(/\/$/, '');
                    const cleanLinkPath = linkPath.replace(/\/$/, '');
                    
                    // Verifica se é a home
                    const isHomeLink = cleanLinkPath === '' || cleanLinkPath === '/';
                    const isCurrentHome = cleanCurrentPath === '' || cleanCurrentPath === '/';
                    
                    // Se é a home e estamos na home
                    if (isHomeLink && isCurrentHome) {
                        link.classList.add('active');
                        if (!link.querySelector('.nav-indicator')) {
                            const indicator = document.createElement('div');
                            indicator.className = 'nav-indicator';
                            link.appendChild(indicator);
                        }
                    } 
                    // Se não é a home, verifica se o caminho atual começa com o caminho do link
                    else if (!isHomeLink && cleanCurrentPath.startsWith(cleanLinkPath)) {
                        link.classList.add('active');
                        if (!link.querySelector('.nav-indicator')) {
                            const indicator = document.createElement('div');
                            indicator.className = 'nav-indicator';
                            link.appendChild(indicator);
                        }
                    } else {
                        link.classList.remove('active');
                        const indicator = link.querySelector('.nav-indicator');
                        if (indicator) {
                            indicator.remove();
                        }
                    }
                });
                
                // Para mobile (mesma lógica)
                document.querySelectorAll('.mobile-link').forEach(link => {
                    const linkHref = link.getAttribute('href');
                    const linkUrl = new URL(linkHref, window.location.origin);
                    const linkPath = linkUrl.pathname;
                    
                    const cleanCurrentPath = currentPath.replace(/\/$/, '');
                    const cleanLinkPath = linkPath.replace(/\/$/, '');
                    
                    const isHomeLink = cleanLinkPath === '' || cleanLinkPath === '/';
                    const isCurrentHome = cleanCurrentPath === '' || cleanCurrentPath === '/';
                    
                    if ((isHomeLink && isCurrentHome) || (!isHomeLink && cleanCurrentPath.startsWith(cleanLinkPath))) {
                        link.classList.add('active');
                        link.querySelector('.mobile-dot').style.background = 'linear-gradient(90deg, var(--orange), var(--blue))';
                    } else {
                        link.classList.remove('active');
                        link.querySelector('.mobile-dot').style.background = 'var(--gray)';
                    }
                });
            }
            
            // Chamar a função ao carregar
            updateActiveLinks();
            
            // Prevenir comportamento padrão de links externos
            document.querySelectorAll('a[href^="http"]').forEach(link => {
                if (!link.href.includes(window.location.hostname)) {
                    link.setAttribute('target', '_blank');
                    link.setAttribute('rel', 'noopener noreferrer');
                }
            });
        });
    </script>
</body>
</html>