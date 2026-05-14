<?php
/**
 * Card de Noticia — Noticias Al Día v3
 * Uso: get_template_part( 'template-parts/card-news' )
 * Compatible con loop de WP_Query y setup_postdata()
 */

$post_id    = get_the_ID();
$permalink  = get_permalink();
$title      = get_the_title();
$excerpt    = wp_trim_words( get_the_excerpt() ?: get_the_content(), 18, '...' );
$date       = get_the_date( 'j M Y' );
$author     = get_the_author();
$img_url    = nad3_post_image_url( $post_id, 'nad3-card' );
$thumb_id   = get_post_thumbnail_id( $post_id );
$img_alt    = $thumb_id ? get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) : $title;
if ( empty( $img_alt ) ) $img_alt = $title;
?>
<article id="card-<?php echo absint( $post_id ); ?>" class="news-card" <?php post_class( '' ); ?>>

    <!-- Imagen -->
    <div class="card-img-wrap">
        <a href="<?php echo esc_url( $permalink ); ?>" tabindex="-1" aria-hidden="true">
            <img
                src="<?php echo esc_url( $img_url ); ?>"
                alt="<?php echo esc_attr( $img_alt ); ?>"
                width="640"
                height="380"
                loading="lazy"
                class="card-img"
                style="opacity:1!important;"
            >
        </a>
    </div>

    <!-- Contenido -->
    <div class="card-body">
        <!-- Badge de categoría -->
        <?php echo nad3_cat_badge( $post_id ); ?>

        <!-- Título -->
        <h3 class="card-title">
            <a href="<?php echo esc_url( $permalink ); ?>">
                <?php echo esc_html( $title ); ?>
            </a>
        </h3>

        <!-- Excerpt -->
        <?php if ( $excerpt ) : ?>
            <p class="card-excerpt"><?php echo esc_html( $excerpt ); ?></p>
        <?php endif; ?>

        <!-- Meta -->
        <div class="card-meta">
            <time class="card-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                <?php echo esc_html( $date ); ?>
            </time>
            <span class="card-reading"><?php echo esc_html( nad3_reading_time( $post_id ) ); ?></span>
        </div>
    </div>

</article>
