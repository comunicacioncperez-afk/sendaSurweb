<?php
/**
 * 404 Template
 * @package SendaSur
 */
get_header();
?>

<section class="error-404">
    <div class="container">
        <h1>404</h1>
        <h2>P&aacute;gina no encontrada</h2>
        <p>Lo sentimos, la p&aacute;gina que buscas no existe o ha sido movida.</p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary btn--lg">Volver al Inicio</a>
    </div>
</section>

<?php get_footer(); ?>
