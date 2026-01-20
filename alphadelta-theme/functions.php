
<?php
// functions.php - VERSÃO SIMPLIFICADA E FUNCIONAL
// NO TOPO do functions.php, ANTES de tudo
function alphadelta_force_index_template($template) {
    // Se não for admin, força index.php para tudo
    if (!is_admin()) {
        $new_template = locate_template(['index.php']);
        if (!empty($new_template)) {
            return $new_template;
        }
    }
    return $template;
}
function alphadelta_force_index_template($template) {
    // Nunca interferir no admin, login ou ajax
    if (
        is_admin() ||
        (defined('DOING_AJAX') && DOING_AJAX) ||
        $GLOBALS['pagenow'] === 'wp-login.php'
    ) {
        return $template;
    }

    $new_template = locate_template(['index.php']);
    return !empty($new_template) ? $new_template : $template;
}
add_filter('template_include', 'alphadelta_force_index_template', 99);

// 1. Suporte básico do tema
function alphadelta_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height' => 48,
        'width' => 150,
        'flex-height' => true,
        'flex-width' => true,
    ]);
    
    // Registrar menus
    register_nav_menus([
        'primary_menu' => 'Menu Principal'
    ]);
}
add_action('after_setup_theme', 'alphadelta_setup');

// 2. Carregar CSS e JS
function alphadelta_enqueue_scripts() {
    // REMOVER estilos padrão do WordPress que causam conflito
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
    
    // Tailwind CSS
    wp_enqueue_style(
        'tailwind-css',
        'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css',
        [],
        '2.2.19'
    );
    
    // Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        [],
        '6.4.0'
    );
    
    // Seu CSS customizado
    wp_enqueue_style(
        'alphadelta-custom',
        get_template_directory_uri() . '/assets/css/header.css',
        [],
        '1.0'
    );
    
    // Seu JS customizado
    wp_enqueue_script(
        'alphadelta-scripts',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'alphadelta_enqueue_scripts');

// 3. Funções auxiliares para o menu
function alphadelta_menu_classes($classes, $item, $args) {
    if(isset($args->add_li_class)) {
        $classes[] = $args->add_li_class;
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'alphadelta_menu_classes', 10, 3);

function alphadelta_menu_link_attributes($atts, $item, $args) {
    if(isset($args->link_class)) {
        $atts['class'] = $args->link_class;
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'alphadelta_menu_link_attributes', 10, 3);