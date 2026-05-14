<?php
/**
 * Homepage — Noticias Al Día v3
 * Layout: Hero → Últimas → Deportes → Política → Virales → Tendencias
 */
get_header();
?>

<main class="site-main" id="main-content">

    <!-- ══════════════════════════════════════════
         AD HEADER (728x90)
    ══════════════════════════════════════════ -->
    <?php echo nad3_ad( 'header' ); ?>

    <!-- ══════════════════════════════════════════
         SECCIÓN HERO — Grid NYT 2fr 1fr
    ══════════════════════════════════════════ -->
    <section class="section-hero container" aria-label="Noticias destacadas">
        <?php
        $hero_query = new WP_Query( [
            'posts_per_page' => 3,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );

        if ( $hero_query->have_posts() ) :
            $hero_posts = $hero_query->posts;
            $main_post  = $hero_posts[0];
            $sec_posts  = array_slice( $hero_posts, 1, 2 );
        ?>

        <div class="hero-grid">

            <!-- Post principal -->
            <article class="hero-main hero-card" <?php echo nad3_bg_style( $main_post->ID, 'nad3-hero' ); ?>>
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <?php echo nad3_cat_badge( $main_post->ID ); ?>
                    <h1 class="hero-title">
                        <a href="<?php echo esc_url( get_permalink( $main_post->ID ) ); ?>">
                            <?php echo esc_html( $main_post->post_title ); ?>
                        </a>
                    </h1>
                    <p class="hero-excerpt">
                        <?php echo esc_html( wp_trim_words( $main_post->post_excerpt ?: $main_post->post_content, 18, '...' ) ); ?>
                    </p>
                    <div class="hero-meta">
                        <span class="hero-author"><?php echo esc_html( get_the_author_meta( 'display_name', $main_post->post_author ) ); ?></span>
                        <span class="hero-time"><?php echo esc_html( human_time_diff( get_post_time( 'U', false, $main_post ), current_time( 'timestamp' ) ) . ' ago' ); ?></span>
                    </div>
                </div>
            </article>

            <!-- Posts secundarios -->
            <div class="hero-secondary" style="height:480px;overflow:hidden;">
                <?php foreach ( $sec_posts as $sp ) : ?>
                    <article class="hero-card hero-card--secondary" <?php echo nad3_bg_style( $sp->ID, 'nad3-card' ); ?>>
                        <div class="hero-overlay"></div>
                        <div class="hero-content">
                            <?php echo nad3_cat_badge( $sp->ID ); ?>
                            <h2 class="hero-title hero-title--sm">
                                <a href="<?php echo esc_url( get_permalink( $sp->ID ) ); ?>">
                                    <?php echo esc_html( $sp->post_title ); ?>
                                </a>
                            </h2>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        </div><!-- .hero-grid -->
        <?php wp_reset_postdata(); ?>
        <?php endif; ?>
    </section>

    <!-- ══════════════════════════════════════════
         SECCIÓN ÚLTIMAS NOTICIAS (3 cols)
    ══════════════════════════════════════════ -->
    <section class="section-news container" aria-label="Últimas noticias">
        <div class="section-header">
            <h2 class="section-title">Últimas Noticias</h2>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="section-more">Ver más →</a>
        </div>
        <div class="news-grid news-grid--3">
            <?php
            $latest_query = new WP_Query( [
                'posts_per_page' => 6,
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC',
                'offset'         => 3,
            ] );
            while ( $latest_query->have_posts() ) :
                $latest_query->the_post();
                set_query_var( 'nad3_card_size', 'nad3-card' );
                get_template_part( 'template-parts/card-news' );
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    </section>

    <!-- AD MID -->
    <?php echo nad3_ad( 'content' ); ?>

    <!-- ══════════════════════════════════════════
         SECCIÓN DEPORTES (4 cols)
    ══════════════════════════════════════════ -->
    <?php
    $deportes_cat = get_category_by_slug( 'deportes' );
    if ( $deportes_cat ) :
        $dep_query = new WP_Query( [
            'cat'            => $deportes_cat->term_id,
            'posts_per_page' => 4,
            'post_status'    => 'publish',
        ] );
        if ( $dep_query->have_posts() ) :
    ?>
    <section class="section-news container section-deportes" aria-label="Deportes">
        <div class="section-header section-header--red">
            <h2 class="section-title">Deportes</h2>
            <a href="<?php echo esc_url( get_category_link( $deportes_cat->term_id ) ); ?>" class="section-more">Ver sección →</a>
        </div>
        <div class="news-grid news-grid--4">
            <?php
            while ( $dep_query->have_posts() ) :
                $dep_query->the_post();
                get_template_part( 'template-parts/card-news' );
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    </section>
    <?php endif; endif; ?>

    <!-- ══════════════════════════════════════════
         SECCIÓN POLÍTICA (3 cols) + Sidebar
    ══════════════════════════════════════════ -->
    <?php
    $politica_cat = get_category_by_slug( 'politica' );
    if ( $politica_cat ) :
        $pol_query = new WP_Query( [
            'cat'            => $politica_cat->term_id,
            'posts_per_page' => 3,
            'post_status'    => 'publish',
        ] );
        if ( $pol_query->have_posts() ) :
    ?>
    <div class="section-with-sidebar container">
        <div class="main-content-area">
            <section class="section-news section-politica" aria-label="Política">
                <div class="section-header">
                    <h2 class="section-title">Política</h2>
                    <a href="<?php echo esc_url( get_category_link( $politica_cat->term_id ) ); ?>" class="section-more">Ver sección →</a>
                </div>
                <div class="news-grid news-grid--3">
                    <?php
                    while ( $pol_query->have_posts() ) :
                        $pol_query->the_post();
                        get_template_part( 'template-parts/card-news' );
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </section>
        </div>
        <aside class="sidebar-area" role="complementary">
            <?php get_sidebar(); ?>
        </aside>
    </div>
    <?php endif; endif; ?>

    <!-- ══════════════════════════════════════════
         SECCIÓN VIRALES (4 cols)
    ══════════════════════════════════════════ -->
    <?php
    $virales_cat = get_category_by_slug( 'virales' );
    if ( $virales_cat ) :
        $vir_query = new WP_Query( [
            'cat'            => $virales_cat->term_id,
            'posts_per_page' => 4,
            'post_status'    => 'publish',
        ] );
        if ( $vir_query->have_posts() ) :
    ?>
    <section class="section-news container section-virales" aria-label="Virales">
        <div class="section-header">
            <h2 class="section-title">Virales</h2>
            <a href="<?php echo esc_url( get_category_link( $virales_cat->term_id ) ); ?>" class="section-more">Ver sección →</a>
        </div>
        <div class="news-grid news-grid--4">
            <?php
            while ( $vir_query->have_posts() ) :
                $vir_query->the_post();
                get_template_part( 'template-parts/card-news' );
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    </section>
    <?php endif; endif; ?>

    <!-- ══════════════════════════════════════════
         SECCIÓN TENDENCIAS (3 cols)
    ══════════════════════════════════════════ -->
    <?php
    $tend_cat = get_category_by_slug( 'tendencias' );
    if ( $tend_cat ) :
        $tend_query = new WP_Query( [
            'cat'            => $tend_cat->term_id,
            'posts_per_page' => 3,
            'post_status'    => 'publish',
        ] );
        if ( $tend_query->have_posts() ) :
    ?>
    <section class="section-news container section-tendencias" aria-label="Tendencias">
        <div class="section-header">
            <h2 class="section-title">Tendencias</h2>
            <a href="<?php echo esc_url( get_category_link( $tend_cat->term_id ) ); ?>" class="section-more">Ver sección →</a>
        </div>
        <div class="news-grid news-grid--3">
            <?php
            while ( $tend_query->have_posts() ) :
                $tend_query->the_post();
                get_template_part( 'template-parts/card-news' );
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
    </section>
    <?php endif; endif; ?>

</main>

<?php get_footer(); ?>
