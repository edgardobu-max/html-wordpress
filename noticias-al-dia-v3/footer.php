<?php
/**
 * Footer — Noticias Al Día v3
 */
?>
<!-- ══════════════════════════════════════════
     FOOTER
══════════════════════════════════════════ -->
<footer class="site-footer" role="contentinfo">
    <div class="footer-top container">
        <div class="footer-grid">

            <!-- Col 1: Sobre nosotros + Redes -->
            <div class="footer-col footer-col--about">
                <div class="footer-logo">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <img src="<?php echo esc_url( NAD3_URI . '/assets/images/logo.png' ); ?>"
                             alt="<?php bloginfo( 'name' ); ?>"
                             width="180"
                             height="50"
                             loading="lazy">
                    </a>
                </div>
                <p class="footer-desc">
                    <?php echo esc_html( get_bloginfo( 'description' ) ?: 'Tu fuente confiable de noticias de última hora. Deportes, política, virales y tendencias.' ); ?>
                </p>
                <div class="footer-social">
                    <?php
                    $socials = [
                        'facebook'  => [ get_theme_mod( 'nad3_social_facebook', 'https://www.facebook.com/NoticiasAlDiaOficial/' ), 'Facebook' ],
                        'twitter'   => [ get_theme_mod( 'nad3_social_twitter', 'https://x.com/Noticiasaldia__' ), 'Twitter/X' ],
                        'instagram' => [ get_theme_mod( 'nad3_social_instagram', 'https://www.instagram.com/noticiasaldia_/' ), 'Instagram' ],
                        'youtube'   => [ get_theme_mod( 'nad3_social_youtube', 'https://www.youtube.com/@noticiasaldiaoficial' ), 'YouTube' ],
                        'tiktok'    => [ get_theme_mod( 'nad3_social_tiktok', 'https://www.tiktok.com/@noticiasaldia_' ), 'TikTok' ],
                    ];
                    foreach ( $socials as $key => [ $url, $label ] ) :
                        if ( $url ) : ?>
                            <a href="<?php echo esc_url( $url ); ?>"
                               class="footer-social-link"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="<?php echo esc_attr( $label ); ?>">
                                <?php echo esc_html( $label ); ?>
                            </a>
                        <?php endif;
                    endforeach; ?>
                </div>
            </div>

            <!-- Col 2: Categorías -->
            <div class="footer-col footer-col--cats">
                <h4 class="footer-widget-title">Categorías</h4>
                <ul class="footer-cats-list">
                    <?php
                    $cats = get_categories( [ 'hide_empty' => false, 'number' => 10 ] );
                    foreach ( $cats as $cat ) : ?>
                        <li>
                            <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
                                <?php echo esc_html( $cat->name ); ?>
                                <span class="cat-count"><?php echo absint( $cat->count ); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Col 3: Últimas Noticias -->
            <div class="footer-col footer-col--recent">
                <h4 class="footer-widget-title">Últimas Noticias</h4>
                <ul class="footer-recent-list">
                    <?php
                    $recent = get_posts( [ 'numberposts' => 5, 'post_status' => 'publish' ] );
                    foreach ( $recent as $rp ) : ?>
                        <li class="footer-recent-item">
                            <a href="<?php echo esc_url( get_permalink( $rp->ID ) ); ?>" class="footer-recent-link">
                                <span class="footer-recent-title"><?php echo esc_html( $rp->post_title ); ?></span>
                                <span class="footer-recent-date"><?php echo esc_html( get_the_date( 'j M Y', $rp->ID ) ); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Col 4: El sitio -->
            <div class="footer-col footer-col--site">
                <h4 class="footer-widget-title">El Sitio</h4>
                <ul class="footer-site-list">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
                    <?php if ( get_page_by_path( 'acerca-de' ) ) : ?>
                        <li><a href="<?php echo esc_url( home_url( '/acerca-de/' ) ); ?>">Acerca de</a></li>
                    <?php endif; ?>
                    <?php if ( get_page_by_path( 'contacto' ) ) : ?>
                        <li><a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Contacto</a></li>
                    <?php endif; ?>
                    <?php if ( get_page_by_path( 'privacidad' ) ) : ?>
                        <li><a href="<?php echo esc_url( home_url( '/privacidad/' ) ); ?>">Política de Privacidad</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo esc_url( home_url( '/aviso-legal/' ) ); ?>">Aviso Legal</a></li>
                    <?php wp_nav_menu( [
                        'theme_location' => 'secondary',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'fallback_cb'    => false,
                    ] ); ?>
                </ul>
            </div>

        </div><!-- .footer-grid -->
    </div><!-- .footer-top -->

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <p class="footer-copyright">
                &copy; <?php echo date( 'Y' ); ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php bloginfo( 'name' ); ?>
                </a>
                — Todos los derechos reservados.
            </p>
            <p class="footer-powered">
                Desarrollado con WordPress
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
