<?php
/**
 * Main Index Template (Blog/Archive fallback)
 * @package SendaSur
 */
get_header();
?>

<section class="archive-header">
    <div class="container">
        <h1><?php
            if (is_home()) {
                echo 'Actualidad';
            } elseif (is_category()) {
                single_cat_title();
            } elseif (is_tag()) {
                single_tag_title();
            } elseif (is_author()) {
                the_author();
            } elseif (is_search()) {
                printf(esc_html__('Resultados para: %s', 'sendasur'), get_search_query());
            } else {
                the_archive_title();
            }
        ?></h1>
        <?php if (is_category() && category_description()) : ?>
            <p style="margin-top: var(--space-4); color: var(--color-text-light); max-width: 600px; margin-left: auto; margin-right: auto;">
                <?php echo category_description(); ?>
            </p>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="posts-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="card">
                        <div class="card__image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('sendasur-card'); ?>
                            <?php else : ?>
                                <div style="background: var(--color-bg-gray); width:100%; height:100%; display:flex; align-items:center; justify-content:center; color: var(--color-text-muted);">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                </div>
                            <?php endif; ?>
                            <?php echo sendasur_category_badge(); ?>
                        </div>
                        <div class="card__body">
                            <div class="card__meta">
                                <time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('d M, Y'); ?></time>
                                <span>&middot;</span>
                                <span><?php echo sendasur_reading_time(); ?></span>
                            </div>
                            <h3 class="card__title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            <p class="card__excerpt"><?php echo get_the_excerpt(); ?></p>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php
                the_posts_pagination([
                    'mid_size'  => 2,
                    'prev_text' => '&larr;',
                    'next_text' => '&rarr;',
                ]);
                ?>
            </div>

        <?php else : ?>
            <div style="text-align: center; padding: var(--space-16) 0;">
                <h2>No se encontraron resultados</h2>
                <p style="color: var(--color-text-light); margin-top: var(--space-4);">Intenta con otra b&uacute;squeda o explora nuestras secciones.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary" style="margin-top: var(--space-6);">Volver al Inicio</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
