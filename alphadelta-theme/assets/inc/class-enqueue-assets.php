<?php
/**
 * Gerenciamento de Assets
 */

class AlphaDelta_Enqueue_Assets {
    
    public static function init() {
        add_action('wp_enqueue_scripts', [__CLASS__, 'enqueue_frontend_assets']);
        add_action('admin_enqueue_scripts', [__CLASS__, 'enqueue_admin_assets']);
        add_action('wp_head', [__CLASS__, 'add_preload_links']);
        add_filter('script_loader_tag', [__CLASS__, 'add_async_defer'], 10, 2);
    }
    
    public static function enqueue_frontend_assets() {
        $theme = wp_get_theme();
        $version = ALPHADELTA_VERSION;
        
        // Desabilitar estilos desnecessários
        self::disable_unwanted_styles();
        
        // CSS Principal (critical)
        wp_enqueue_style(
            'alphadelta-critical',
            ALPHADELTA_URI . '/assets/css/critical.css',
            [],
            $version
        );
        
        // Font Awesome
        wp_enqueue_style(
            'font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
            [],
            '6.4.0'
        );
        
        // Tailwind CSS via CDN
        wp_enqueue_style(
            'tailwind',
            'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css',
            [],
            '2.2.19'
        );
        
        // CSS principal (deferred)
        wp_enqueue_style(
            'alphadelta-main',
            ALPHADELTA_URI . '/assets/css/main.css',
            ['tailwind'],
            $version
        );
        
        // JS Moderno com module type
        wp_register_script(
            'alphadelta-modern',
            ALPHADELTA_URI . '/assets/js/modern.js',
            [],
            $version,
            true
        );
        wp_script_add_data('alphadelta-modern', 'type', 'module');
        wp_enqueue_script('alphadelta-modern');
        
        // JS Legacy (para navegadores antigos)
        wp_register_script(
            'alphadelta-legacy',
            ALPHADELTA_URI . '/assets/js/legacy.js',
            [],
            $version,
            true
        );
        wp_script_add_data('alphadelta-legacy', 'nomodule', true);
        wp_enqueue_script('alphadelta-legacy');
        
        // Localize script para passar dados do PHP para JS
        wp_localize_script('alphadelta-modern', 'alphadelta_ajax', [
            'ajax_url'   => admin_url('admin-ajax.php'),
            'nonce'      => wp_create_nonce('alphadelta_nonce'),
            'is_mobile'  => wp_is_mobile(),
            'home_url'   => home_url('/'),
            'theme_path' => ALPHADELTA_URI,
        ]);
    }
    
    private static function disable_unwanted_styles() {
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('wc-block-style');
        wp_dequeue_style('global-styles');
        wp_dequeue_style('classic-theme-styles');
        
        // Remover emoji scripts
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('wp_print_styles', 'print_emoji_styles');
    }
    
    public static function add_preload_links() {
        echo '<link rel="preload" href="' . ALPHADELTA_URI . '/assets/fonts/roboto.woff2" as="font" type="font/woff2" crossorigin>';
        echo '<link rel="preload" href="' . ALPHADELTA_URI . '/assets/img/deltalogo.png" as="image">';
    }
    
    public static function add_async_defer($tag, $handle) {
        if ('alphadelta-modern' === $handle) {
            return str_replace(' src=', ' type="module" src=', $tag);
        }
        if ('alphadelta-legacy' === $handle) {
            return str_replace(' src=', ' nomodule src=', $tag);
        }
        return $tag;
    }
    
    public static function enqueue_admin_assets($hook) {
        if ('post.php' === $hook || 'post-new.php' === $hook) {
            wp_enqueue_style(
                'alphadelta-admin',
                ALPHADELTA_URI . '/assets/css/admin.css',
                [],
                ALPHADELTA_VERSION
            );
        }
    }
}