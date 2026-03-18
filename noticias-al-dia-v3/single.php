<?php
/**
 * Single Post — Noticias Al Día v3
 */
get_header();
?>

<div class="single-layout container" id="main-content">
    <main class="single-main" role="main">
        <?php while ( have_posts() ) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>

            <!-- Breadcrumb -->
            <nav class="single-breadcrumb" aria-label="Ruta de navegación">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a>
                <?php
                $cats = get_the_category();
                if ( $cats ) : ?>
                    <span class="breadcrumb-sep">›</span>
                    <a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>">
                        <?php echo esc_html( $cats[0]->name ); ?>
                    </a>
                <?php endif; ?>
                <span class="breadcrumb-sep">›</span>
                <span><?php echo esc_html( wp_trim_words( get_the_title(), 6, '...' ) ); ?></span>
            </nav>

            <!-- Categoría badge -->
            <div class="single-cat-wrap">
                <?php echo nad3_cat_badge( get_the_ID() ); ?>
            </div>

            <!-- Título -->
            <h1 class="single-title"><?php the_title(); ?></h1>

            <!-- Meta -->
            <div class="single-meta">
                <span class="single-author">
                    Por <strong><?php the_author(); ?></strong>
                </span>
                <span class="single-sep">·</span>
                <time class="single-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                    <?php echo esc_html( get_the_date( 'j \d\e F \d\e Y' ) ); ?>
                </time>
                <span class="single-sep">·</span>
                <span class="single-reading"><?php echo esc_html( nad3_reading_time( get_the_ID() ) ); ?></span>
            </div>

            <!-- Social Share (top) -->
            <div class="single-share single-share--top">
                <?php nad3_social_share(); ?>
            </div>

            <!-- Imagen destacada -->
            <?php if ( has_post_thumbnail() ) : ?>
                <figure class="single-featured-img">
                    <?php the_post_thumbnail( 'nad3-hero', [
                        'loading' => 'eager',
                        'class'   => 'single-img',
                    ] ); ?>
                    <?php if ( get_the_post_thumbnail_caption() ) : ?>
                        <figcaption><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>

            <!-- Ad dentro de contenido -->
            <?php echo nad3_ad( 'content' ); ?>

            <!-- Contenido -->
            <div class="single-content entry-content">
                <?php the_content(); ?>
            </div>

            <!-- Tags -->
            <?php
            $tags = get_the_tags();
            if ( $tags ) : ?>
                <div class="single-tags">
                    <span class="tags-label">Etiquetas:</span>
                    <?php foreach ( $tags as $tag ) : ?>
                        <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag-link">
                            <?php echo esc_html( $tag->name ); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Social Share (bottom) -->
            <div class="single-share single-share--bottom">
                <p class="share-label">Compartir esta noticia:</p>
                <?php nad3_social_share(); ?>
            </div>

            <!-- Navegación post anterior/siguiente -->
            <nav class="post-navigation" aria-label="Navegación entre entradas">
                <div class="nav-prev">
                    <?php previous_post_link( '%link', '← %title' ); ?>
                </div>
                <div class="nav-next">
                    <?php next_post_link( '%link', '%title →' ); ?>
                </div>
            </nav>

            <!-- Autor Bio -->
            <?php
            $author_id   = get_the_author_meta( 'ID' );
            $author_bio  = get_the_author_meta( 'description' );
            if ( $author_bio ) : ?>
                <div class="author-box">
                    <div class="author-avatar">
                        <?php echo get_avatar( $author_id, 80 ); ?>
                    </div>
                    <div class="author-info">
                        <h3 class="author-name"><?php the_author(); ?></h3>
                        <p class="author-bio"><?php echo esc_html( $author_bio ); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Comentarios -->
            <?php
            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }
            ?>

        </article>

        <?php endwhile; ?>
    </main>

    <!-- Sidebar -->
    <aside class="sidebar-area" role="complementary">
        <?php get_sidebar(); ?>
    </aside>
</div>

<!-- Posts Relacionados -->
<?php
$related = nad3_get_related_posts( get_the_ID() );
if ( ! empty( $related ) ) : ?>
    <section class="related-posts container" aria-label="Noticias relacionadas">
        <div class="section-header">
            <h2 class="section-title">También te puede interesar</h2>
        </div>
        <div class="news-grid news-grid--4">
            <?php
            foreach ( $related as $rel_post ) :
                setup_postdata( $rel_post );
                get_template_part( 'template-parts/card-news' );
            endforeach;
            wp_reset_postdata();
            ?>
        </div>
    </section>
<?php endif; ?>

<?php get_footer(); ?>
<?php
/**
 * Función auxiliar para social share en single.php
 */
function nad3_social_share() {
    $url   = urlencode( get_permalink() );
    $title = urlencode( get_the_title() );
    ?>
    <div class="share-buttons">
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $url; ?>"
           class="share-btn share-btn--fb" target="_blank" rel="noopener noreferrer" aria-label="Compartir en Facebook">
            <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            Facebook
        </a>
        <a href="https://twitter.com/intent/tweet?url=<?php echo $url; ?>&text=<?php echo $title; ?>"
           class="share-btn share-btn--tw" target="_blank" rel="noopener noreferrer" aria-label="Compartir en Twitter">
            <svg viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.746l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            Twitter
        </a>
        <a href="https://api.whatsapp.com/send?text=<?php echo $title . ' ' . $url; ?>"
           class="share-btn share-btn--wa" target="_blank" rel="noopener noreferrer" aria-label="Compartir en WhatsApp">
            <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            WhatsApp
        </a>
    </div>
    <?php
}

/**
 * Función para posts relacionados
 */
function nad3_get_related_posts( $post_id, $count = 4 ) {
    $cats = wp_get_post_categories( $post_id );
    if ( empty( $cats ) ) return [];

    $related = get_posts( [
        'category__in'   => $cats,
        'post__not_in'   => [ $post_id ],
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'orderby'        => 'rand',
    ] );

    return $related;
}
?>
