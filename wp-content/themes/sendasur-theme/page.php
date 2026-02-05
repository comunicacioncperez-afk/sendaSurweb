<?php
/**
 * Page Template
 * @package SendaSur
 */
get_header();

while (have_posts()) : the_post();
?>

<section class="archive-header">
    <div class="container">
        <h1><?php the_title(); ?></h1>
    </div>
</section>

<article class="single-content">
    <?php the_content(); ?>
</article>

<?php
endwhile;
get_footer();
?>
