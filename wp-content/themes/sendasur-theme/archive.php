<?php
/**
 * Archive Template (CPTs & taxonomies)
 * @package SendaSur
 */
get_header();

$post_type = get_post_type();
$type_labels = [
    'experiencia'  => ['title' => 'Experiencias Territoriales', 'desc' => 'Iniciativas comunitarias que transforman nuestro territorio.'],
    'organizacion' => ['title' => 'Organizaciones',             'desc' => 'Directorio de organizaciones comunitarias de Nari&ntilde;o.'],
    'evento'       => ['title' => 'Eventos',                     'desc' => 'Calendario de eventos comunitarios y culturales.'],
    'podcast'      => ['title' => 'Podcasts',                    'desc' => 'Contenido en audio para escuchar y reflexionar.'],
    'campana'      => ['title' => 'Campa&ntilde;as',             'desc' => 'Campa&ntilde;as de incidencia y solidaridad.'],
    'curso'        => ['title' => 'Cursos',                      'desc' => 'Formaci&oacute;n comunitaria para el cambio social.'],
];

$label = $type_labels[$post_type] ?? null;
?>

<section class="archive-header">
    <div class="container">
        <h1><?php
            if ($label) {
                echo $label['title'];
            } elseif (is_tax()) {
                single_term_title();
            } else {
                the_archive_title();
            }
        ?></h1>
        <?php if ($label) : ?>
            <p style="margin-top: var(--space-4); color: var(--color-text-light); max-width: 600px; margin-left: auto; margin-right: auto;">
                <?php echo $label['desc']; ?>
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
                        </div>
                        <div class="card__body">
                            <div class="card__meta">
                                <time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('d M, Y'); ?></time>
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
                <h2>Pr&oacute;ximamente</h2>
                <p style="color: var(--color-text-light); margin-top: var(--space-4);">Estamos preparando contenido para esta secci&oacute;n.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary" style="margin-top: var(--space-6);">Volver al Inicio</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
