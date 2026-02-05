<?php
/**
 * Single Post Template
 * @package SendaSur
 */
get_header();

while (have_posts()) : the_post();
?>

<section class="single-header">
    <div class="container">
        <div class="single-header__meta">
            <?php
            $categories = get_the_category();
            if (!empty($categories)) :
            ?>
                <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>" style="color: var(--color-primary); font-weight: 600;">
                    <?php echo esc_html($categories[0]->name); ?>
                </a>
                <span>&middot;</span>
            <?php endif; ?>
            <time datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('d \d\e F, Y'); ?></time>
            <span>&middot;</span>
            <span><?php echo sendasur_reading_time(); ?></span>
        </div>
        <h1 class="single-header__title"><?php the_title(); ?></h1>
    </div>
</section>

<?php if (has_post_thumbnail()) : ?>
    <div class="single-featured-image">
        <?php the_post_thumbnail('sendasur-hero'); ?>
    </div>
<?php endif; ?>

<article class="single-content">
    <?php the_content(); ?>

    <?php
    $tags = get_the_tags();
    if ($tags) :
    ?>
        <div style="margin-top: var(--space-10); padding-top: var(--space-6); border-top: 1px solid var(--color-border); display: flex; flex-wrap: wrap; gap: var(--space-2);">
            <?php foreach ($tags as $tag) : ?>
                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                   style="padding: var(--space-1) var(--space-3); background: var(--color-bg-gray); border-radius: var(--radius-full); font-size: var(--text-sm); color: var(--color-text-light);">
                    #<?php echo esc_html($tag->name); ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</article>

<!-- Post Navigation -->
<div class="container" style="max-width: var(--container-lg); padding-bottom: var(--space-16);">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-6); border-top: 1px solid var(--color-border); padding-top: var(--space-6);">
        <?php
        $prev = get_previous_post();
        $next = get_next_post();
        ?>
        <div>
            <?php if ($prev) : ?>
                <span style="font-size: var(--text-sm); color: var(--color-text-light);">&larr; Anterior</span>
                <a href="<?php echo get_permalink($prev); ?>" style="display: block; font-weight: 600; margin-top: var(--space-2); color: var(--color-text);">
                    <?php echo esc_html($prev->post_title); ?>
                </a>
            <?php endif; ?>
        </div>
        <div style="text-align: right;">
            <?php if ($next) : ?>
                <span style="font-size: var(--text-sm); color: var(--color-text-light);">Siguiente &rarr;</span>
                <a href="<?php echo get_permalink($next); ?>" style="display: block; font-weight: 600; margin-top: var(--space-2); color: var(--color-text);">
                    <?php echo esc_html($next->post_title); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
endwhile;
get_footer();
?>
