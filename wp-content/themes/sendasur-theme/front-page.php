<?php
/**
 * Front Page Template
 * @package SendaSur
 */
get_header();
?>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="hero__content">
            <span class="hero__subtitle">Pasto, Nari&ntilde;o - Colombia</span>
            <h1 class="hero__title">
                Articulando <span>saberes</span>, memorias y cuidados en red desde los territorios
            </h1>
            <p class="hero__description">
                Plataforma comunitaria, informativa, educativa, reflexiva y solidaria.
                Conectamos activistas, investigadores, movimientos sociales y educadores populares.
            </p>
            <div class="hero__actions">
                <a href="<?php echo esc_url(home_url('/unete')); ?>" class="btn btn--primary btn--lg">&Uacute;nete a la Red</a>
                <a href="<?php echo esc_url(home_url('/quienes-somos')); ?>" class="btn btn--outline btn--lg">Conoce M&aacute;s</a>
            </div>
        </div>
        <div class="hero__image">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('sendasur-hero'); ?>
            <?php else : ?>
                <div style="background: linear-gradient(135deg, var(--color-primary), var(--color-accent)); aspect-ratio: 4/3; border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; color: #fff; font-family: var(--font-heading); font-size: 2rem; font-weight: 800; padding: 2rem; text-align: center;">
                    Senda Sur
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- IMPACT BAR -->
<section class="impact-bar">
    <div class="container">
        <div class="impact-stat">
            <div class="impact-stat__number" data-target="64">0</div>
            <div class="impact-stat__label">Municipios de Nari&ntilde;o</div>
        </div>
        <div class="impact-stat">
            <div class="impact-stat__number" data-target="50">0</div>
            <div class="impact-stat__label">Organizaciones Aliadas</div>
        </div>
        <div class="impact-stat">
            <div class="impact-stat__number" data-target="120">0</div>
            <div class="impact-stat__label">Experiencias Territoriales</div>
        </div>
        <div class="impact-stat">
            <div class="impact-stat__number" data-target="2000">0</div>
            <div class="impact-stat__label">Personas en Red</div>
        </div>
    </div>
</section>

<!-- SECCIONES DEL SITIO -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-header__tag">Explora Senda Sur</span>
            <h2 class="section-header__title">Secciones de la Plataforma</h2>
            <p class="section-header__description">Descubre las diferentes formas de conectar, aprender y participar en la transformaci&oacute;n de nuestro territorio.</p>
        </div>

        <div class="grid grid--3">
            <!-- Actualidad -->
            <a href="<?php echo esc_url(home_url('/actualidad')); ?>" class="card">
                <div class="card__image">
                    <div style="background: linear-gradient(135deg, #EF4444, #DC2626); width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.5"><path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                </div>
                <div class="card__body">
                    <h3 class="card__title">Actualidad</h3>
                    <p class="card__excerpt">Noticias, an&aacute;lisis y reportajes sobre la realidad de Pasto, Nari&ntilde;o y el sur de Colombia.</p>
                </div>
            </a>

            <!-- Territorios -->
            <a href="<?php echo esc_url(home_url('/territorios')); ?>" class="card">
                <div class="card__image">
                    <div style="background: linear-gradient(135deg, #10B981, #059669); width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.5"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>
                <div class="card__body">
                    <h3 class="card__title">Territorios</h3>
                    <p class="card__excerpt">Mapa interactivo de experiencias territoriales y procesos comunitarios en Nari&ntilde;o.</p>
                </div>
            </a>

            <!-- Formacion -->
            <a href="<?php echo esc_url(home_url('/formacion')); ?>" class="card">
                <div class="card__image">
                    <div style="background: linear-gradient(135deg, #3B82F6, #2563EB); width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.5"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    </div>
                </div>
                <div class="card__body">
                    <h3 class="card__title">Formaci&oacute;n</h3>
                    <p class="card__excerpt">Cursos, talleres y recursos educativos para el fortalecimiento comunitario.</p>
                </div>
            </a>

            <!-- Red Senda -->
            <a href="<?php echo esc_url(home_url('/red-senda')); ?>" class="card">
                <div class="card__image">
                    <div style="background: linear-gradient(135deg, #8B5CF6, #7C3AED); width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.5"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <div class="card__body">
                    <h3 class="card__title">Red Senda</h3>
                    <p class="card__excerpt">Directorio de organizaciones comunitarias que trabajan por el bienestar de nuestra regi&oacute;n.</p>
                </div>
            </a>

            <!-- Senda Online -->
            <a href="<?php echo esc_url(home_url('/senda-online')); ?>" class="card">
                <div class="card__image">
                    <div style="background: linear-gradient(135deg, #F59E0B, #D97706); width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.5"><path d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                    </div>
                </div>
                <div class="card__body">
                    <h3 class="card__title">Senda Online</h3>
                    <p class="card__excerpt">Podcasts, videos y transmisiones en vivo. Contenido multimedia para la comunidad.</p>
                </div>
            </a>

            <!-- Unete -->
            <a href="<?php echo esc_url(home_url('/unete')); ?>" class="card">
                <div class="card__image">
                    <div style="background: linear-gradient(135deg, var(--color-primary), var(--color-primary-dark)); width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.5"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                </div>
                <div class="card__body">
                    <h3 class="card__title">&Uacute;nete</h3>
                    <p class="card__excerpt">Forma parte de la comunidad Senda Sur. Hay muchas formas de contribuir al cambio social.</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- ACTUALIDAD - ULTIMAS ENTRADAS -->
<section class="section section--gray">
    <div class="container">
        <div class="section-header">
            <span class="section-header__tag">Actualidad</span>
            <h2 class="section-header__title">&Uacute;ltimas Noticias</h2>
            <p class="section-header__description">Informaci&oacute;n, an&aacute;lisis y reportajes desde nuestro territorio.</p>
        </div>

        <div class="posts-grid">
            <?php
            $latest = new WP_Query([
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'post_status'    => 'publish',
            ]);

            if ($latest->have_posts()) :
                while ($latest->have_posts()) : $latest->the_post();
            ?>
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
            <?php
                endwhile;
                wp_reset_postdata();
            else :
            ?>
                <p style="grid-column: 1/-1; text-align:center; color: var(--color-text-light);">Pr&oacute;ximamente publicaremos contenido. &iexcl;Vuelve pronto!</p>
            <?php endif; ?>
        </div>

        <?php if ($latest->have_posts()) : ?>
        <div style="text-align: center; margin-top: var(--space-10);">
            <a href="<?php echo esc_url(home_url('/actualidad')); ?>" class="btn btn--outline-primary">Ver Todas las Noticias</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter">
    <div class="container">
        <h2>Mantente Informado</h2>
        <p>Recibe las noticias y novedades de Senda Sur directamente en tu correo.</p>
        <form class="newsletter-form" action="#" method="post">
            <input type="email" placeholder="Tu correo electr&oacute;nico" required>
            <button type="submit" class="btn btn--primary">Suscribirse</button>
        </form>
    </div>
</section>

<?php get_footer(); ?>
