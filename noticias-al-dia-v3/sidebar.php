<?php
/**
 * Sidebar — Noticias Al Día v3
 */
?>
<div class="sidebar-inner">

    <!-- Lo más leído -->
    <div class="sidebar-widget widget-most-read">
        <h3 class="widget-title">Lo Más Leído</h3>
        <ol class="most-read-list">
            <?php
            $popular = new WP_Query( [
                'posts_per_page' => 5,
                'meta_key'       => 'post_views_count',
                'orderby'        => 'meta_value_num',
                'order'          => 'DESC',
                'post_status'    => 'publish',
                'ignore_sticky_posts' => true,
            ] );

            // Si no hay views, usar comentarios
            if ( ! $popular->have_posts() ) {
                $popular = new WP_Query( [
                    'posts_per_page' => 5,
                    'orderby'        => 'comment_count',
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                ] );
            }

            $counter = 1;
            while ( $popular->have_posts() ) :
                $popular->the_post();
                ?>
                <li class="most-read-item">
                    <span class="most-read-number"><?php echo $counter; ?></span>
                    <div class="most-read-info">
                        <?php echo nad3_cat_badge( get_the_ID() ); ?>
                        <a href="<?php the_permalink(); ?>" class="most-read-title">
                            <?php the_title(); ?>
                        </a>
                        <span class="most-read-date"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
                    </div>
                </li>
                <?php
                $counter++;
            endwhile;
            wp_reset_postdata();
            ?>
        </ol>
    </div>

    <!-- Ad 300x250 -->
    <div class="sidebar-widget widget-ad">
        <?php echo nad3_ad( 'sidebar' ); ?>
    </div>

    <!-- Categorías con conteo -->
    <div class="sidebar-widget widget-categories">
        <h3 class="widget-title">Categorías</h3>
        <ul class="sidebar-cats-list">
            <?php
            $cats = get_categories( [
                'hide_empty' => false,
                'orderby'    => 'count',
                'order'      => 'DESC',
            ] );
            foreach ( $cats as $cat ) : ?>
                <li class="sidebar-cat-item">
                    <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="sidebar-cat-link">
                        <span class="sidebar-cat-name"><?php echo esc_html( $cat->name ); ?></span>
                        <span class="sidebar-cat-count"><?php echo absint( $cat->count ); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Últimas Noticias rápidas -->
    <div class="sidebar-widget widget-latest">
        <h3 class="widget-title">Recientes</h3>
        <ul class="sidebar-latest-list">
            <?php
            $recent_posts = get_posts( [
                'numberposts' => 4,
                'post_status' => 'publish',
            ] );
            foreach ( $recent_posts as $rp ) : ?>
                <li class="sidebar-latest-item">
                    <?php
                    $thumb_url = nad3_post_image_url( $rp->ID, 'nad3-thumb' );
                    ?>
                    <a href="<?php echo esc_url( get_permalink( $rp->ID ) ); ?>" class="sidebar-latest-link">
                        <div class="sidebar-latest-img-wrap">
                            <img src="<?php echo esc_url( $thumb_url ); ?>"
                                 alt="<?php echo esc_attr( $rp->post_title ); ?>"
                                 width="80"
                                 height="60"
                                 loading="lazy"
                                 style="opacity:1!important;">
                        </div>
                        <div class="sidebar-latest-info">
                            <span class="sidebar-latest-title"><?php echo esc_html( wp_trim_words( $rp->post_title, 8, '...' ) ); ?></span>
                            <span class="sidebar-latest-date"><?php echo esc_html( get_the_date( 'j M', $rp->ID ) ); ?></span>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Widgets de WordPress registrados -->
    <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
        <?php dynamic_sidebar( 'sidebar-1' ); ?>
    <?php endif; ?>

</div>
