<?php
/**
 * Template Name: Página Legal Integral
 * Template Post Type: page
 *
 * Página legal con tabs: Privacidad | Términos | Cookies | Acerca de | Contacto
 * URL canónica: /legal/
 * Cumple requisitos de Google News y Google AdSense
 */

require_once get_template_directory() . '/inc/legal-content.php';

get_header();

// Detectar tab activo desde URL: /legal/?tab=cookies o /legal/#cookies
$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'privacidad';

$tabs = [
    'privacidad' => [ 'label' => 'Privacidad',      'icon' => '🔒', 'fn' => 'nad3_privacy_content' ],
    'terminos'   => [ 'label' => 'Términos de Uso', 'icon' => '📋', 'fn' => 'nad3_terms_content'   ],
    'cookies'    => [ 'label' => 'Cookies',          'icon' => '🍪', 'fn' => 'nad3_cookies_content' ],
    'acerca-de'  => [ 'label' => 'Acerca de',        'icon' => '📰', 'fn' => 'nad3_about_content'   ],
    'contacto'   => [ 'label' => 'Contacto',         'icon' => '✉️', 'fn' => 'nad3_contact_content'  ],
];

// Validar que el tab exista
if ( ! array_key_exists( $active_tab, $tabs ) ) {
    $active_tab = 'privacidad';
}

$site_url = home_url( '/legal/' );
?>

<div class="legal-page-wrap container" id="main-content">

    <!-- Breadcrumb -->
    <nav class="single-breadcrumb" aria-label="Ruta de navegación">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a>
        <span class="breadcrumb-sep">›</span>
        <span><?php echo esc_html( $tabs[ $active_tab ]['label'] ); ?></span>
    </nav>

    <!-- Título de la página -->
    <div class="legal-header">
        <div class="legal-header-brand">
            <img src="<?php echo esc_url( NAD3_URI . '/assets/images/logo.png' ); ?>"
                 alt="<?php bloginfo( 'name' ); ?>"
                 width="160" height="45"
                 loading="eager"
                 style="opacity:1!important;">
        </div>
        <div class="legal-header-info">
            <h1 class="legal-page-title">Centro Legal</h1>
            <p class="legal-page-subtitle">Transparencia, privacidad y condiciones de uso de <strong>Noticias Al Día</strong></p>
        </div>
    </div>

    <!-- TABS NAV -->
    <nav class="legal-tabs-nav" role="tablist" aria-label="Secciones legales">
        <?php foreach ( $tabs as $slug => $tab ) :
            $is_active = ( $slug === $active_tab );
            $url       = esc_url( add_query_arg( 'tab', $slug, $site_url ) );
        ?>
            <a href="<?php echo $url; ?>"
               class="legal-tab-btn<?php echo $is_active ? ' legal-tab-btn--active' : ''; ?>"
               role="tab"
               aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
               data-tab="<?php echo esc_attr( $slug ); ?>"
               id="tab-<?php echo esc_attr( $slug ); ?>">
                <span class="tab-label"><?php echo esc_html( $tab['label'] ); ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- TABS CONTENT -->
    <div class="legal-tabs-content">
        <?php foreach ( $tabs as $slug => $tab ) :
            $is_active = ( $slug === $active_tab );
            $fn        = $tab['fn'];
        ?>
            <div class="legal-tab-panel<?php echo $is_active ? ' legal-tab-panel--active' : ''; ?>"
                 id="panel-<?php echo esc_attr( $slug ); ?>"
                 role="tabpanel"
                 aria-labelledby="tab-<?php echo esc_attr( $slug ); ?>"
                 <?php echo ! $is_active ? 'hidden' : ''; ?>>

                <div class="legal-panel-header">
                    <h2 class="legal-panel-title"><?php echo esc_html( $tab['label'] ); ?></h2>
                    <div class="legal-panel-divider"></div>
                </div>

                <?php echo call_user_func( $fn ); ?>

            </div>
        <?php endforeach; ?>
    </div>

    <!-- Footer de la página legal -->
    <div class="legal-page-footer">
        <p>¿Tienes preguntas? Contáctanos en <a href="mailto:info@noticiasaldiaoficial.com">info@noticiasaldiaoficial.com</a></p>
        <div class="legal-other-tabs">
            <span>Documentos legales:</span>
            <?php foreach ( $tabs as $slug => $tab ) : ?>
                <a href="<?php echo esc_url( add_query_arg( 'tab', $slug, $site_url ) ); ?>"
                   class="legal-footer-link<?php echo $slug === $active_tab ? ' legal-footer-link--active' : ''; ?>">
                    <?php echo esc_html( $tab['label'] ); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

</div><!-- .legal-page-wrap -->

<?php get_footer(); ?>
