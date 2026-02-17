<?php
/**
 * Functions AlphaDelta – VERSÃO FINAL CORRIGIDA
 */

/* =========================================================
 * 1. FORÇAR index.php COMO TEMPLATE PADRÃO
 * ========================================================= */
function alphadelta_force_index_template($template) {
    // Não interferir no admin, login ou ajax
    if (is_admin() || (defined('DOING_AJAX') && DOING_AJAX)) {
        return $template;
    }

    if (isset($GLOBALS['pagenow']) && $GLOBALS['pagenow'] === 'wp-login.php') {
        return $template;
    }

    $new_template = locate_template(['index.php']);
    return !empty($new_template) ? $new_template : $template;
}
add_filter('template_include', 'alphadelta_force_index_template', 99);


/* =========================================================
 * 2. SUPORTE BÁSICO DO TEMA
 * ========================================================= */
function alphadelta_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo', [
        'height'      => 48,
        'width'       => 150,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    register_nav_menus([
        'primary_menu' => 'Menu Principal',
        'footer_menu'  => 'Menu do Rodapé',
    ]);
}
add_action('after_setup_theme', 'alphadelta_setup');


/* =========================================================
 * 3. ENQUEUE DE CSS E JS (CACHE CORRIGIDO)
 * ========================================================= */
function alphadelta_enqueue_scripts() {

    /* Remover estilos do WP/Gutenberg que causam conflito */
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');

    /* Tailwind CSS */
    wp_enqueue_style(
        'tailwind-css',
        'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css',
        [],
        '2.2.19'
    );

    /* Font Awesome */
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        [],
        '6.4.0'
    );

    /* Animate.css */
    wp_enqueue_style(
        'animate-css',
        'https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css',
        [],
        '4.1.1'
    );

    /* CSS DO TEMA – CACHE BUSTING REAL */
    $style_path = get_stylesheet_directory() . '/style.css';

    wp_enqueue_style(
        'alphadelta-style',
        get_stylesheet_uri(),
        [],
        file_exists($style_path) ? filemtime($style_path) : time()
    );

    /* JS DO TEMA */
    $js_path = get_template_directory() . '/assets/js/main.js';

    wp_enqueue_script(
        'alphadelta-scripts',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        file_exists($js_path) ? filemtime($js_path) : time(),
        true
    );
}
add_action('wp_enqueue_scripts', 'alphadelta_enqueue_scripts');


/* =========================================================
 * 4. CLASSES CUSTOMIZADAS PARA MENU
 * ========================================================= */
function alphadelta_menu_classes($classes, $item, $args) {
    if (isset($args->add_li_class)) {
        $classes[] = $args->add_li_class;
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'alphadelta_menu_classes', 10, 3);

function alphadelta_menu_link_attributes($atts, $item, $args) {
    if (isset($args->link_class)) {
        $atts['class'] = $args->link_class;
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'alphadelta_menu_link_attributes', 10, 3);


/* =========================================================
 * 5. WIDGETS DO RODAPÉ
 * ========================================================= */
function alphadelta_widgets_init() {
    register_sidebar([
        'name'          => 'Footer Widget Area',
        'id'            => 'footer-widgets',
        'description'   => 'Widgets no rodapé',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'alphadelta_widgets_init');