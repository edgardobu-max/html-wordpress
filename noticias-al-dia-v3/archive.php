<?php
/**
 * Archive / Category — Noticias Al Día v3
 */
get_header();
?>

<div class="archive-layout container" id="main-content">
    <main class="archive-main" role="main">

        <!-- Archive Header -->
        <header class="archive-header">
            <?php if ( is_category() ) : ?>
                <div class="archive-cat-badge">
                    <?php single_cat_title(); ?>
                </div>
                <h1 class="archive-title"><?php single_cat_title(); ?></h1>
                <?php if ( category_description() ) : ?>
                    <div class="archive-desc"><?php echo category_description(); ?></div>
                <?php endif; ?>
            <?php elseif ( is_tag() ) : ?>
                <span class="archive-label">Etiqueta</span>
                <h1 class="archive-title"><?php single_tag_title(); ?></h1>
            <?php elseif ( is_author() ) : ?>
                <span class="archive-label">Autor</span>
                <h1 class="archive-title"><?php the_author(); ?></h1>
            <?php elseif ( is_date() ) : ?>
                <span class="archive-label">Archivo</span>
                <h1 class="archive-title"><?php echo get_the_date( 'F Y' ); ?></h1>
            <?php elseif ( is_search() ) : ?>
                <span class="archive-label">Búsqueda</span>
                <h1 class="archive-title">Resultados para: "<?php echo esc_html( get_search_query() ); ?>"</h1>
            <?php else : ?>
                <h1 class="archive-title"><?php post_type_archive_title(); ?></h1>
            <?php endif; ?>

            <?php if ( ! is_search() ) : ?>
                <p class="archive-count">
                    <?php
                    global $wp_query;
                    $total = $wp_query->found_posts;
                    echo esc_html( sprintf(
                        _n( '%s noticia encontrada', '%s noticias encontradas', $total, 'noticias-al-dia-v3' ),
                        number_format_i18n( $total )
                    ) );
                    ?>
                </p>
            <?php endif; ?>
        </header>

        <!-- Posts Grid -->
        <?php if ( have_posts() ) : ?>
            <div class="news-grid news-grid--3">
                <?php
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/card-news' );
                endwhile;
                ?>
            </div>

            <!-- Pagination -->
            <nav class="archive-pagination" aria-label="Paginación">
                <?php
                echo paginate_links( [
                    'prev_text' => '← Anterior',
                    'next_text' => 'Siguiente →',
                    'type'      => 'list',
                ] );
                ?>
            </nav>

        <?php else : ?>
            <div class="no-results">
                <h2>No se encontraron noticias</h2>
                <p>Lo sentimos, no hay publicaciones que coincidan con tu búsqueda.</p>
                <?php if ( is_search() ) : ?>
                    <div class="search-again">
                        <?php get_search_form(); ?>
                    </div>
                <?php endif; ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-back-home">← Volver al inicio</a>
            </div>
        <?php endif; ?>

    </main>

    <!-- Sidebar -->
    <aside class="sidebar-area" role="complementary">
        <?php get_sidebar(); ?>
    </aside>
</div>

<?php get_footer(); ?>
