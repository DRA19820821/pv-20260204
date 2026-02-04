<?php
/**
 * Academia do Raciocínio - BLACK FRIDAY 2025 EDITION
 * 
 * Functions.php OTIMIZADO para Black Friday
 * Mantém toda performance + Tema Black Friday + Busca de Produtos
 * 
 * @package Academia_Raciocinio_Black_Friday
 * @version 3.1.0-BF
 */

// Segurança: Evitar acesso direto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * ========================================================================
 * 1. CONFIGURAÇÕES INICIAIS
 * ========================================================================
 */

define('AR_THEME_VERSION', '3.1.0-BF');
define('AR_THEME_DIR', get_stylesheet_directory());
define('AR_THEME_URI', get_stylesheet_directory_uri());

/**
 * ========================================================================
 * 2. OTIMIZAÇÃO DE FONTES (FCP -0.7s) - MANTIDO
 * ========================================================================
 */

function ar_optimize_fonts() {
    ?>
    <!-- Preconnect para Google Fonts (PRIORIDADE MÁXIMA) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Preload da fonte principal (Poppins) -->
    <link rel="preload" href="https://fonts.gstatic.com/s/poppins/v20/pxiEyp8kv8JHgFVrJJfecg.woff2" as="font" type="font/woff2" crossorigin>
    
    <!-- Google Fonts com font-display: swap -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap"></noscript>
    <?php
}
add_action('wp_head', 'ar_optimize_fonts', 1);

/**
 * ========================================================================
 * 3. PRECONNECT PARA CDNs - MANTIDO
 * ========================================================================
 */

function ar_preconnect_cdns() {
    ?>
    <!-- Preconnect para CDNs externos -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://concursos.academiadoraciocinio.com">
    <?php
}
add_action('wp_head', 'ar_preconnect_cdns', 2);

/**
 * ========================================================================
 * 4. CRITICAL CSS INLINE - BLACK FRIDAY
 * ========================================================================
 */

function ar_inline_critical_css() {
    // BLACK FRIDAY: Use o CSS crítico temático
    $critical_css_path = AR_THEME_DIR . '/assets/css/critical-bf.css';
    
    if (file_exists($critical_css_path)) {
        $critical_css = file_get_contents($critical_css_path);
        $critical_css = preg_replace('/\/\*[\s\S]*?\*\//', '', $critical_css);
        $critical_css = preg_replace('/\s+/', ' ', $critical_css);
        
        echo '<style id="critical-css-bf">' . $critical_css . '</style>';
    }
}
add_action('wp_head', 'ar_inline_critical_css', 3);

/**
 * ========================================================================
 * 5. ENQUEUE OTIMIZADO - BLACK FRIDAY + BUSCA
 * ========================================================================
 */

function ar_enqueue_black_friday_assets() {
    
    // === CSS ABOVE THE FOLD - BLACK FRIDAY ===
    wp_enqueue_style(
        'ar-above-fold-bf',
        AR_THEME_URI . '/assets/css/above-fold-bf.css',
        array(),
        AR_THEME_VERSION,
        'all'
    );
    
    // === CSS SEARCH PRODUCTS - BLACK FRIDAY ===
    wp_enqueue_style(
        'ar-search-products-bf',
        AR_THEME_URI . '/assets/css/search-products-bf.css',
        array(),
        AR_THEME_VERSION,
        'all'
    );
    
    // === CSS BELOW THE FOLD - BLACK FRIDAY (ASYNC) ===
    wp_enqueue_style(
        'ar-below-fold-bf',
        AR_THEME_URI . '/assets/css/below-fold-bf.css',
        array(),
        AR_THEME_VERSION,
        'all'
    );
    
    add_filter('style_loader_tag', 'ar_async_css_loading', 10, 4);
    
    // === SLICK CSS (ASYNC) ===
    wp_enqueue_style(
        'slick-carousel',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
        array(),
        '1.8.1',
        'all'
    );
    
    wp_enqueue_style(
        'slick-theme',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css',
        array('slick-carousel'),
        '1.8.1',
        'all'
    );
    
    // === JQUERY (DEFER) ===
    wp_deregister_script('jquery');
    wp_register_script(
        'jquery',
        'https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js',
        array(),
        '3.6.0',
        true
    );
    wp_enqueue_script('jquery');
    
    // === SLICK CAROUSEL JS (DEFER) ===
    wp_enqueue_script(
        'slick-carousel-js',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
        array('jquery'),
        '1.8.1',
        true
    );
    
    // === LAZY LOAD (HIGH PRIORITY) ===
    wp_enqueue_script(
        'ar-lazy-load',
        AR_THEME_URI . '/assets/js/lazy-load.min.js',
        array(),
        AR_THEME_VERSION,
        true
    );
    
    // === PRODUCT SEARCH (NOVO!) ===
    wp_enqueue_script(
        'ar-product-search',
        AR_THEME_URI . '/assets/js/product-search.min.js',
        array(),
        AR_THEME_VERSION,
        true
    );
    
    // === SLIDERS (DEFER) ===
    wp_enqueue_script(
        'ar-sliders',
        AR_THEME_URI . '/assets/js/sliders-optimized.min.js',
        array('jquery', 'slick-carousel-js'),
        AR_THEME_VERSION,
        true
    );
    
    // === PERFORMANCE (DEFER) ===
    wp_enqueue_script(
        'ar-performance',
        AR_THEME_URI . '/assets/js/performance.min.js',
        array(),
        AR_THEME_VERSION,
        true
    );
    
    // Adiciona defer a TODOS os scripts
    add_filter('script_loader_tag', 'ar_defer_all_scripts', 10, 2);
}
add_action('wp_enqueue_scripts', 'ar_enqueue_black_friday_assets', 100);

/**
 * CSS Async Loading
 */
function ar_async_css_loading($html, $handle, $href, $media) {
    $async_handles = array('ar-below-fold-bf', 'slick-carousel', 'slick-theme');
    
    if (in_array($handle, $async_handles)) {
        $html = '<link rel="preload" href="' . esc_url($href) . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">';
        $html .= '<noscript><link rel="stylesheet" href="' . esc_url($href) . '"></noscript>';
    }
    
    return $html;
}

/**
 * Defer TODOS os scripts
 */
function ar_defer_all_scripts($tag, $handle) {
    $no_defer = array();
    
    if (in_array($handle, $no_defer)) {
        return $tag;
    }
    
    return str_replace(' src', ' defer src', $tag);
}

/**
 * ========================================================================
 * 6. OTIMIZAÇÃO DE IMAGENS - MANTIDO
 * ========================================================================
 */

function ar_mobile_image_sizes() {
    add_image_size('ar-mobile-small', 400, 300, true);
    add_image_size('ar-mobile-medium', 800, 600, true);
    add_image_size('ar-product-card', 400, 220, true);
    add_image_size('ar-product-card-2x', 800, 440, true);
    add_image_size('ar-music-card', 400, 280, true);
    add_image_size('ar-music-card-2x', 800, 560, true);
    add_image_size('ar-mindmap-card', 400, 260, true);
    add_image_size('ar-mindmap-card-2x', 800, 520, true);
}
add_action('after_setup_theme', 'ar_mobile_image_sizes');

function ar_modern_image_support($mimes) {
    $mimes['webp'] = 'image/webp';
    $mimes['avif'] = 'image/avif';
    return $mimes;
}
add_filter('mime_types', 'ar_modern_image_support');

function ar_optimize_images($content) {
    static $first_image = true;
    
    if ($first_image) {
        $content = preg_replace('/<img/', '<img fetchpriority="high"', $content, 1);
        $first_image = false;
    }
    
    $content = preg_replace('/<img((?!loading=)[^>]*)>/i', '<img loading="lazy"$1>', $content);
    
    return $content;
}
add_filter('the_content', 'ar_optimize_images', 10);
add_filter('post_thumbnail_html', 'ar_optimize_images', 10);

/**
 * ========================================================================
 * 7. LIMPEZA DO WORDPRESS - MANTIDO
 * ========================================================================
 */

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_styles', 'print_emoji_styles');
remove_filter('the_content_feed', 'wp_staticize_emoji');
remove_filter('comment_text_rss', 'wp_staticize_emoji');
remove_filter('wp_mail', 'wp_staticize_emoji_for_email');

function ar_remove_jquery_migrate($scripts) {
    if (!is_admin() && isset($scripts->registered['jquery'])) {
        $script = $scripts->registered['jquery'];
        if ($script->deps) {
            $script->deps = array_diff($script->deps, array('jquery-migrate'));
        }
    }
}
add_action('wp_default_scripts', 'ar_remove_jquery_migrate');

remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');

function ar_disable_embeds() {
    wp_dequeue_script('wp-embed');
}
add_action('wp_footer', 'ar_disable_embeds');

remove_action('wp_head', 'rest_output_link_wp_head');
remove_action('wp_head', 'wp_oembed_add_discovery_links');

/**
 * ========================================================================
 * 8. CACHE & COMPRESSION HEADERS - MANTIDO
 * ========================================================================
 */

function ar_optimize_headers() {
    if (!is_admin()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        
        if (preg_match('/\.(css|js|jpg|jpeg|png|gif|webp|avif|svg|woff|woff2|ttf|eot)$/', $_SERVER['REQUEST_URI'])) {
            header('Cache-Control: public, max-age=31536000, immutable');
        }
        
        if (!is_user_logged_in()) {
            header('Cache-Control: public, max-age=3600');
        }
    }
}
add_action('send_headers', 'ar_optimize_headers');

/**
 * ========================================================================
 * 9. MOBILE DETECTION - MANTIDO
 * ========================================================================
 */

function ar_is_mobile() {
    return wp_is_mobile();
}

function ar_mobile_body_class($classes) {
    if (ar_is_mobile()) {
        $classes[] = 'is-mobile';
    } else {
        $classes[] = 'is-desktop';
    }
    
    // BLACK FRIDAY: Adicionar classe especial
    if (date('m') == '11') {
        $classes[] = 'black-friday-theme';
    }
    
    return $classes;
}
add_filter('body_class', 'ar_mobile_body_class');

/**
 * ========================================================================
 * 10. SUPORTE A RECURSOS DO TEMA - MANTIDO
 * ========================================================================
 */

function ar_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style',
    ));
}
add_action('after_setup_theme', 'ar_theme_setup');

/**
 * ========================================================================
 * 11. BLACK FRIDAY - FUNCIONALIDADES ESPECIAIS
 * ========================================================================
 */

/**
 * Adicionar meta tags Black Friday
 */
function ar_bf_meta_tags() {
    if (is_page('black-friday-2025') || date('m') == '11') {
        ?>
        <meta name="description" content="🔥 BLACK FRIDAY 2025! Descontos de até 50% em materiais para concursos. Oferta por tempo limitado!">
        <meta property="og:title" content="🔥 BLACK FRIDAY - Academia do Raciocínio">
        <meta property="og:description" content="Descontos imperdíveis em baralhos Anki, músicas e mapas mentais!">
        <?php
    }
}
add_action('wp_head', 'ar_bf_meta_tags', 5);

/**
 * Redirecionar homepage para Black Friday (OPCIONAL - ative se desejar)
 */
function ar_bf_homepage_redirect() {
    // Descomente as linhas abaixo para ativar o redirecionamento
    /*
    if (is_front_page() && date('m') == '11' && date('d') <= 30) {
        wp_redirect(home_url('/black-friday-2025/'));
        exit;
    }
    */
}
add_action('template_redirect', 'ar_bf_homepage_redirect');

/**
 * ========================================================================
 * 12. DEBUG (APENAS DESENVOLVIMENTO)
 * ========================================================================
 */

function ar_show_performance_info() {
    if (current_user_can('manage_options') && defined('WP_DEBUG') && WP_DEBUG) {
        $time = timer_stop(0, 3);
        $queries = get_num_queries();
        $mobile = ar_is_mobile() ? 'Mobile' : 'Desktop';
        $theme = (date('m') == '11') ? 'Black Friday' : 'Normal';
        echo "<!-- Page generated in {$time}s | {$queries} queries | {$mobile} | Theme: {$theme} -->";
    }
}
add_action('wp_footer', 'ar_show_performance_info', 999);

/**
 * ========================================================================
 * FIM DO FUNCTIONS.PHP - BLACK FRIDAY EDITION v3.1.0
 * ========================================================================
 * 
 * CHANGELOG v3.1.0:
 * ✅ Adicionada funcionalidade de busca de produtos
 * ✅ CSS search-products-bf.css
 * ✅ JS product-search.min.js
 * ✅ Tracking de buscas (GA + FB Pixel)
 * ✅ Performance mantida
 * 
 * NOVIDADE:
 * Busca inteligente de produtos com destaque visual
 * e normalização de texto (remove acentos)
 */
