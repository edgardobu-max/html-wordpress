<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ══════════════════════════════════════════
     BREAKING NEWS TICKER
══════════════════════════════════════════ -->
<div class="breaking-ticker" role="marquee" aria-label="Últimas noticias">
    <div class="ticker-label">
        <span>ÚLTIMA HORA</span>
    </div>
    <div class="ticker-track-wrap">
        <div class="ticker-track">
            <?php
            $ticker_items = nad3_ticker_posts( 10 );
            $ticker_html  = '';
            foreach ( $ticker_items as $item ) {
                $ticker_html .= '<span class="ticker-item">' . $item . '</span>';
            }
            // Duplicar para loop continuo
            echo $ticker_html . $ticker_html;
            ?>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════
     HEADER PRINCIPAL
══════════════════════════════════════════ -->
<header class="site-header" id="site-header" role="banner">
    <div class="header-inner container">

        <!-- Logo -->
        <div class="site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo-text" rel="home">
                    <?php bloginfo( 'name' ); ?>
                </a>
            <?php endif; ?>
        </div>

        <!-- Navegación Principal -->
        <nav class="main-nav" id="main-nav" role="navigation" aria-label="Menú principal">
            <?php
            wp_nav_menu( [
                'theme_location' => 'primary',
                'menu_class'     => 'primary-menu',
                'container'      => false,
                'fallback_cb'    => 'nad3_fallback_menu',
            ] );
            ?>
        </nav>

        <!-- Acciones del Header -->
        <div class="header-actions">
            <!-- Redes Sociales -->
            <div class="header-social">
                <?php
                $socials = [
                    'facebook'  => [ get_theme_mod( 'nad3_social_facebook', 'https://www.facebook.com/NoticiasAlDiaOficial/' ), 'Facebook', '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>' ],
                    'twitter'   => [ get_theme_mod( 'nad3_social_twitter', 'https://x.com/Noticiasaldia__' ), 'Twitter/X', '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.746l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>' ],
                    'instagram' => [ get_theme_mod( 'nad3_social_instagram', 'https://www.instagram.com/noticiasaldia_/' ), 'Instagram', '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>' ],
                    'youtube'   => [ get_theme_mod( 'nad3_social_youtube', 'https://www.youtube.com/@noticiasaldiaoficial' ), 'YouTube', '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>' ],
                    'tiktok'    => [ get_theme_mod( 'nad3_social_tiktok', 'https://www.tiktok.com/@noticiasaldia_' ), 'TikTok', '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>' ],
                ];
                foreach ( $socials as $key => [ $url, $label, $icon ] ) :
                    if ( $url ) : ?>
                        <a href="<?php echo esc_url( $url ); ?>" class="social-icon social-<?php echo esc_attr( $key ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $label ); ?>">
                            <?php echo $icon; ?>
                        </a>
                    <?php endif;
                endforeach; ?>
            </div>

            <!-- Búsqueda -->
            <button class="search-toggle" id="search-toggle" aria-label="Buscar" aria-expanded="false">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <!-- Hamburger Móvil -->
            <button class="menu-toggle" id="menu-toggle" aria-label="Menú" aria-expanded="false" aria-controls="main-nav">
                <span class="hamburger-bar"></span>
                <span class="hamburger-bar"></span>
                <span class="hamburger-bar"></span>
            </button>
        </div>
    </div>

    <!-- Search Panel -->
    <div class="search-panel" id="search-panel" hidden>
        <div class="container">
            <?php get_search_form(); ?>
        </div>
    </div>
</header>

<!-- Barra de Fecha -->
<div class="date-bar">
    <div class="container">
        <span class="date-bar__date">
            <?php
            $days_es   = [ 'Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado' ];
            $months_es = [ 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' ];
            $d = date( 'w' );
            $m = date( 'n' ) - 1;
            echo esc_html( $days_es[ $d ] . ', ' . date( 'j' ) . ' de ' . $months_es[ $m ] . ' de ' . date( 'Y' ) );
            ?>
        </span>
        <span class="date-bar__edition">Edición Digital</span>
    </div>
</div>

<?php
// Fallback menu function
function nad3_fallback_menu() {
    $cats = get_categories( [ 'number' => 6, 'hide_empty' => true ] );
    echo '<ul class="primary-menu">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Inicio</a></li>';
    foreach ( $cats as $cat ) {
        echo '<li><a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
    }
    echo '</ul>';
}
?>
