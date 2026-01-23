<?php
/**
 * Configurações do Tema
 */

class AlphaDelta_Theme_Setup {
    
    public static function init() {
        add_action('after_setup_theme', [__CLASS__, 'setup_theme']);
        add_action('widgets_init', [__CLASS__, 'register_widget_areas']);
        add_filter('body_class', [__CLASS__, 'add_body_classes']);
    }
    
    public static function setup_theme() {
        // Suporte a tags
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ]);
        add_theme_support('customize-selective-refresh-widgets');
        add_theme_support('responsive-embeds');
        
        // Logo personalizado
        add_theme_support('custom-logo', [
            'height'      => 60,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
        ]);
        
        // Menus
        register_nav_menus([
            'primary'   => 'Menu Principal',
            'footer'    => 'Menu Rodapé',
            'mobile'    => 'Menu Mobile',
        ]);
        
        // Tamanhos de imagem personalizados
        add_image_size('alphadelta-blog', 800, 500, true);
        add_image_size('alphadelta-thumb', 400, 250, true);
        
        // Suporte a WooCommerce
        add_theme_support('woocommerce');
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');
    }
    
    public static function register_widget_areas() {
        register_sidebar([
            'name'          => 'Sidebar Principal',
            'id'            => 'sidebar-primary',
            'description'   => 'Widgets na sidebar principal',
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ]);
        
        register_sidebar([
            'name'          => 'Footer Coluna 1',
            'id'            => 'footer-1',
            'description'   => 'Primeira coluna do footer',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="footer-widget-title">',
            'after_title'   => '</h4>',
        ]);
    }
    
    public static function add_body_classes($classes) {
        // Adicionar classe se usuário está logado
        if (is_user_logged_in()) {
            $classes[] = 'user-logged-in';
        }
        
        // Adicionar classe para dispositivos móveis
        if (wp_is_mobile()) {
            $classes[] = 'is-mobile';
        }
        
        return $classes;
    }
}