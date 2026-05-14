<?php
/**
 * Noticias Al Día v3 — functions.php
 * Funciones principales del tema
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'NAD3_VERSION', '3.0.0' );
define( 'NAD3_DIR',     get_template_directory() );
define( 'NAD3_URI',     get_template_directory_uri() );

// ─────────────────────────────────────────────
// 1. SETUP DEL TEMA
// ─────────────────────────────────────────────
function nad3_setup() {
    load_theme_textdomain( 'noticias-al-dia-v3', NAD3_DIR . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', [ 'search-form','comment-form','comment-list','gallery','caption','style','script' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    register_nav_menus( [
        'primary'  => __( 'Menú Principal', 'noticias-al-dia-v3' ),
        'secondary'=> __( 'Menú Footer',    'noticias-al-dia-v3' ),
    ] );

    // Image sizes
    add_image_size( 'nad3-hero',  1280, 560, true );
    add_image_size( 'nad3-card',  640,  380, true );
    add_image_size( 'nad3-thumb', 320,  200, true );
}
add_action( 'after_setup_theme', 'nad3_setup' );

// ─────────────────────────────────────────────
// 2. FORZAR opacity:1 — COMBAT LITESPEED LAZY LOAD
// ─────────────────────────────────────────────
add_action( 'wp_head', function() {
    echo '<style id="nad3-img-fix">img{opacity:1!important;visibility:visible!important;}[data-lazyload]{opacity:1!important;}[loading="lazy"]{opacity:1!important;}</style>' . "\n";
}, 1 );

// ─────────────────────────────────────────────
// 3. ENQUEUE SCRIPTS & STYLES
// ─────────────────────────────────────────────
function nad3_enqueue() {
    // Google Fonts
    wp_enqueue_style(
        'nad3-google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Source+Sans+3:wght@400;600&family=Oswald:wght@600;700&display=swap',
        [],
        null
    );

    // Main CSS
    wp_enqueue_style(
        'nad3-main',
        NAD3_URI . '/assets/css/main.css',
        [ 'nad3-google-fonts' ],
        NAD3_VERSION
    );

    // Main JS
    wp_enqueue_script(
        'nad3-main',
        NAD3_URI . '/assets/js/main.js',
        [ 'jquery' ],
        NAD3_VERSION,
        true
    );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'nad3_enqueue' );

// ─────────────────────────────────────────────
// 4. WIDGETS / SIDEBARS
// ─────────────────────────────────────────────
function nad3_widgets_init() {
    register_sidebar( [
        'name'          => __( 'Sidebar Principal', 'noticias-al-dia-v3' ),
        'id'            => 'sidebar-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );
    register_sidebar( [
        'name'          => __( 'Footer Col 1', 'noticias-al-dia-v3' ),
        'id'            => 'footer-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'nad3_widgets_init' );

// ─────────────────────────────────────────────
// 5. FUNCIÓN: background-image inline (evita lazy load)
// ─────────────────────────────────────────────
function nad3_bg_style( $post_id, $size = 'nad3-card' ) {
    $thumb_id  = get_post_thumbnail_id( $post_id );
    $image_url = '';

    if ( $thumb_id ) {
        $img = wp_get_attachment_image_src( $thumb_id, $size );
        if ( $img ) {
            $image_url = $img[0];
        }
    }

    if ( empty( $image_url ) ) {
        $image_url = nad3_get_first_content_image( $post_id );
    }

    if ( empty( $image_url ) ) {
        $color = nad3_placeholder_color( $post_id );
        return 'style="background-color:' . esc_attr( $color ) . ';"';
    }

    return 'style="background-image:url(\'' . esc_url( $image_url ) . '\');background-size:cover;background-position:center;"';
}

// ─────────────────────────────────────────────
// 6. FUNCIÓN: primera imagen del contenido (fallback)
// ─────────────────────────────────────────────
function nad3_get_first_content_image( $post_id ) {
    $post    = get_post( $post_id );
    $content = $post->post_content ?? '';

    if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $matches ) ) {
        return $matches[1];
    }
    return '';
}

// ─────────────────────────────────────────────
// 7. FUNCIÓN: color placeholder por categoría
// ─────────────────────────────────────────────
function nad3_placeholder_color( $post_id ) {
    $colors = [
        'deportes'   => '#1a472a',
        'politica'   => '#1a2a47',
        'virales'    => '#4a1a2a',
        'tendencias' => '#2a1a4a',
        'default'    => '#1a1a1a',
    ];

    $cats = get_the_category( $post_id );
    if ( $cats ) {
        $slug = $cats[0]->slug;
        return $colors[ $slug ] ?? $colors['default'];
    }
    return $colors['default'];
}

// ─────────────────────────────────────────────
// 8. FUNCIÓN: badge de categoría
// ─────────────────────────────────────────────
function nad3_cat_badge( $post_id ) {
    $cats = get_the_category( $post_id );
    if ( ! $cats ) return '';

    $cat  = $cats[0];
    $link = get_category_link( $cat->term_id );
    $name = esc_html( $cat->name );

    return '<a href="' . esc_url( $link ) . '" class="cat-badge">' . $name . '</a>';
}

// ─────────────────────────────────────────────
// 9. FUNCIÓN: tiempo de lectura estimado
// ─────────────────────────────────────────────
function nad3_reading_time( $post_id ) {
    $content    = get_post_field( 'post_content', $post_id );
    $word_count = str_word_count( strip_tags( $content ) );
    $minutes    = max( 1, (int) ceil( $word_count / 200 ) );
    return $minutes . ' min de lectura';
}

// ─────────────────────────────────────────────
// 10. FUNCIÓN: posts para el ticker
// ─────────────────────────────────────────────
function nad3_ticker_posts( $count = 8 ) {
    $custom_ticker = get_theme_mod( 'nad3_ticker_text', '' );
    if ( ! empty( $custom_ticker ) ) {
        return array_map( 'trim', explode( '|', $custom_ticker ) );
    }

    $posts = get_posts( [
        'numberposts' => $count,
        'post_status' => 'publish',
        'orderby'     => 'date',
        'order'       => 'DESC',
    ] );

    $titles = [];
    foreach ( $posts as $p ) {
        $titles[] = '<a href="' . get_permalink( $p->ID ) . '">' . esc_html( $p->post_title ) . '</a>';
    }
    return $titles;
}

// ─────────────────────────────────────────────
// 11. FUNCIÓN: renderizar ad de AdSense
// ─────────────────────────────────────────────
function nad3_ad( $position = 'header' ) {
    if ( ! function_exists( 'nad3_render_ad' ) ) {
        require_once NAD3_DIR . '/inc/adsense.php';
    }
    return nad3_render_ad( $position );
}

// ─────────────────────────────────────────────
// 12. CUSTOMIZER
// ─────────────────────────────────────────────
function nad3_customizer( $wp_customize ) {

    // Panel AdSense
    $wp_customize->add_panel( 'nad3_adsense_panel', [
        'title'    => __( 'AdSense & Publicidad', 'noticias-al-dia-v3' ),
        'priority' => 130,
    ] );

    $wp_customize->add_section( 'nad3_adsense_section', [
        'title' => __( 'Configuración AdSense', 'noticias-al-dia-v3' ),
        'panel' => 'nad3_adsense_panel',
    ] );

    // AdSense Client ID
    $wp_customize->add_setting( 'nad3_adsense_client', [
        'default'           => 'ca-pub-6942075930087198',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 'nad3_adsense_client', [
        'label'   => __( 'AdSense Client ID', 'noticias-al-dia-v3' ),
        'section' => 'nad3_adsense_section',
        'type'    => 'text',
    ] );

    // Slots
    foreach ( [ 'header' => 'Header (728x90)', 'sidebar' => 'Sidebar (300x250)', 'content' => 'Contenido (728x90)' ] as $key => $label ) {
        $wp_customize->add_setting( "nad3_ad_slot_{$key}", [
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( "nad3_ad_slot_{$key}", [
            'label'   => __( "Slot {$label}", 'noticias-al-dia-v3' ),
            'section' => 'nad3_adsense_section',
            'type'    => 'text',
        ] );
    }

    // Panel Ticker
    $wp_customize->add_section( 'nad3_ticker_section', [
        'title'    => __( 'Breaking News Ticker', 'noticias-al-dia-v3' ),
        'priority' => 125,
    ] );

    $wp_customize->add_setting( 'nad3_ticker_text', [
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ] );
    $wp_customize->add_control( 'nad3_ticker_text', [
        'label'       => __( 'Textos del ticker (separados por |)', 'noticias-al-dia-v3' ),
        'description' => __( 'Si vacío, usa últimas noticias. Ej: Titular 1 | Titular 2 | Titular 3', 'noticias-al-dia-v3' ),
        'section'     => 'nad3_ticker_section',
        'type'        => 'textarea',
    ] );

    // Redes Sociales
    $wp_customize->add_section( 'nad3_social_section', [
        'title'    => __( 'Redes Sociales', 'noticias-al-dia-v3' ),
        'priority' => 120,
    ] );

    $socials = [
        'facebook'  => [ 'Facebook',   'https://www.facebook.com/NoticiasAlDiaOficial/' ],
        'twitter'   => [ 'Twitter/X',  'https://x.com/Noticiasaldia__' ],
        'instagram' => [ 'Instagram',  'https://www.instagram.com/noticiasaldia_/' ],
        'youtube'   => [ 'YouTube',    'https://www.youtube.com/@noticiasaldiaoficial' ],
        'tiktok'    => [ 'TikTok',     'https://www.tiktok.com/@noticiasaldia_' ],
    ];

    foreach ( $socials as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( "nad3_social_{$key}", [
            'default'           => $default,
            'sanitize_callback' => 'esc_url_raw',
        ] );
        $wp_customize->add_control( "nad3_social_{$key}", [
            'label'   => $label,
            'section' => 'nad3_social_section',
            'type'    => 'url',
        ] );
    }
}
add_action( 'customize_register', 'nad3_customizer' );

// ─────────────────────────────────────────────
// 13. HELPER: URL de imagen del post
// ─────────────────────────────────────────────
function nad3_post_image_url( $post_id, $size = 'nad3-card' ) {
    $thumb_id = get_post_thumbnail_id( $post_id );
    if ( $thumb_id ) {
        $img = wp_get_attachment_image_src( $thumb_id, $size );
        if ( $img ) return $img[0];
    }
    $from_content = nad3_get_first_content_image( $post_id );
    if ( $from_content ) return $from_content;
    return NAD3_URI . '/assets/images/placeholder.jpg';
}

// ─────────────────────────────────────────────
// 14. SEO BÁSICO
// ─────────────────────────────────────────────
function nad3_seo_meta() {
    if ( is_singular() ) {
        global $post;
        $excerpt = wp_trim_words( strip_tags( $post->post_content ), 25, '...' );
        $image   = nad3_post_image_url( $post->ID, 'nad3-hero' );
        echo '<meta name="description" content="' . esc_attr( $excerpt ) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr( get_the_title() ) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr( $excerpt ) . '">' . "\n";
        echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
        echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">' . "\n";
        echo '<meta property="og:type" content="article">' . "\n";
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    }
}
add_action( 'wp_head', 'nad3_seo_meta', 5 );

// ─────────────────────────────────────────────
// 15. EXCERPT LENGTH
// ─────────────────────────────────────────────
function nad3_excerpt_length( $length ) { return 20; }
add_filter( 'excerpt_length', 'nad3_excerpt_length', 999 );

function nad3_excerpt_more( $more ) { return '...'; }
add_filter( 'excerpt_more', 'nad3_excerpt_more' );

// ─────────────────────────────────────────────
// 16. ADSENSE SCRIPT EN HEAD
// ─────────────────────────────────────────────
add_action( 'wp_head', function() {
    $client = get_theme_mod( 'nad3_adsense_client', 'ca-pub-6942075930087198' );
    if ( $client ) {
        echo '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . esc_attr( $client ) . '" crossorigin="anonymous"></script>' . "\n";
    }
}, 10 );

// ─────────────────────────────────────────────
// 17. SCHEMA.ORG PARA ARTÍCULOS
// ─────────────────────────────────────────────
function nad3_schema_article() {
    if ( ! is_singular( 'post' ) ) return;
    global $post;
    $schema = [
        '@context'         => 'https://schema.org',
        '@type'            => 'NewsArticle',
        'headline'         => get_the_title(),
        'image'            => nad3_post_image_url( $post->ID, 'nad3-hero' ),
        'datePublished'    => get_the_date( 'c' ),
        'dateModified'     => get_the_modified_date( 'c' ),
        'author'           => [ '@type' => 'Person', 'name' => get_the_author() ],
        'publisher'        => [
            '@type' => 'Organization',
            'name'  => get_bloginfo( 'name' ),
            'logo'  => [ '@type' => 'ImageObject', 'url' => NAD3_URI . '/assets/images/logo.png' ],
        ],
        'description'      => wp_trim_words( strip_tags( $post->post_content ), 25 ),
        'mainEntityOfPage' => get_permalink(),
    ];
    echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
}
add_action( 'wp_head', 'nad3_schema_article', 20 );

// ─────────────────────────────────────────────
// Cargar adsense.php y legal-content.php
// ─────────────────────────────────────────────
require_once NAD3_DIR . '/inc/adsense.php';
require_once NAD3_DIR . '/inc/legal-content.php';

// ─────────────────────────────────────────────
// 18. AUTO-CREAR PÁGINA LEGAL AL ACTIVAR TEMA
// ─────────────────────────────────────────────
function nad3_create_legal_page() {
    // Verificar si ya existe la página /legal/
    $existing = get_page_by_path( 'legal' );
    if ( $existing ) {
        // Si existe pero no tiene el template correcto, asignarlo
        if ( get_page_template_slug( $existing->ID ) !== 'page-legal.php' ) {
            update_post_meta( $existing->ID, '_wp_page_template', 'page-legal.php' );
        }
        return;
    }

    // Crear la página
    $page_id = wp_insert_post( [
        'post_title'     => 'Legal — Privacidad, Términos y Cookies',
        'post_name'      => 'legal',
        'post_status'    => 'publish',
        'post_type'      => 'page',
        'post_content'   => '',
        'comment_status' => 'closed',
        'ping_status'    => 'closed',
        'meta_input'     => [
            '_wp_page_template' => 'page-legal.php',
        ],
    ] );

    if ( $page_id && ! is_wp_error( $page_id ) ) {
        // Guardar ID en opciones para referencia futura
        update_option( 'nad3_legal_page_id', $page_id );
    }
}
add_action( 'after_switch_theme', 'nad3_create_legal_page' );

// También ejecutar en init por si se activa por WP-CLI o sin trigger normal
add_action( 'init', function() {
    if ( ! get_option( 'nad3_legal_page_created' ) ) {
        nad3_create_legal_page();
        update_option( 'nad3_legal_page_created', '1' );
    }
} );

// ─────────────────────────────────────────────
// 19. HELPER: URL de la página legal
// ─────────────────────────────────────────────
function nad3_legal_url( $tab = '' ) {
    $page = get_page_by_path( 'legal' );
    if ( $page ) {
        $base = get_permalink( $page->ID );
    } else {
        $base = home_url( '/legal/' );
    }
    if ( $tab ) {
        return add_query_arg( 'tab', $tab, $base );
    }
    return $base;
}
