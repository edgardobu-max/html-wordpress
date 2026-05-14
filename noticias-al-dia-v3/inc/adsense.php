<?php
/**
 * AdSense — Noticias Al Día v3
 * Renderiza anuncios de AdSense según posición
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * nad3_render_ad( $position )
 * Posiciones: 'header', 'sidebar', 'content'
 */
function nad3_render_ad( $position = 'sidebar' ) {
    $client = get_theme_mod( 'nad3_adsense_client', 'ca-pub-6942075930087198' );
    $slot   = get_theme_mod( "nad3_ad_slot_{$position}", '' );

    if ( empty( $client ) ) return '';

    // Dimensiones por posición
    $sizes = [
        'header'  => [ 'width' => '728', 'height' => '90',  'format' => 'horizontal' ],
        'sidebar' => [ 'width' => '300', 'height' => '250', 'format' => 'rectangle' ],
        'content' => [ 'width' => '728', 'height' => '90',  'format' => 'horizontal' ],
    ];

    $s = $sizes[ $position ] ?? $sizes['sidebar'];

    // Si no hay slot configurado, mostrar auto ads
    if ( empty( $slot ) ) {
        ob_start(); ?>
        <div class="nad3-ad nad3-ad--<?php echo esc_attr( $position ); ?>">
            <ins class="adsbygoogle"
                 style="display:block;width:<?php echo esc_attr( $s['width'] ); ?>px;height:<?php echo esc_attr( $s['height'] ); ?>px;"
                 data-ad-client="<?php echo esc_attr( $client ); ?>"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>
        <?php
        return ob_get_clean();
    }

    ob_start(); ?>
    <div class="nad3-ad nad3-ad--<?php echo esc_attr( $position ); ?>">
        <ins class="adsbygoogle"
             style="display:inline-block;width:<?php echo esc_attr( $s['width'] ); ?>px;height:<?php echo esc_attr( $s['height'] ); ?>px;"
             data-ad-client="<?php echo esc_attr( $client ); ?>"
             data-ad-slot="<?php echo esc_attr( $slot ); ?>"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    </div>
    <?php
    return ob_get_clean();
}
