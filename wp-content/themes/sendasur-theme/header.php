<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e('Ir al contenido', 'sendasur'); ?></a>

<header class="site-header" id="site-header">
    <div class="header-top">
        <div class="container">
            <span>Pasto, Nari&ntilde;o - Colombia</span>
            <div class="header-top__links">
                <a href="<?php echo esc_url(home_url('/quienes-somos')); ?>">Qui&eacute;nes Somos</a>
                &nbsp;&middot;&nbsp;
                <a href="<?php echo esc_url(home_url('/contactos')); ?>">Contacto</a>
            </div>
        </div>
    </div>

    <div class="header-main">
        <div class="container">
            <div class="site-branding">
                <?php sendasur_logo(); ?>
            </div>

            <button class="menu-toggle" aria-label="<?php esc_attr_e('Abrir menu', 'sendasur'); ?>" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <nav class="main-nav" id="main-nav" aria-label="<?php esc_attr_e('Menu principal', 'sendasur'); ?>">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => 'sendasur_fallback_menu',
                ]);
                ?>
            </nav>
        </div>
    </div>
</header>

<main id="main-content">

<?php
function sendasur_fallback_menu() {
    echo '<ul>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Inicio</a></li>';
    echo '<li><a href="' . esc_url(home_url('/actualidad')) . '">Actualidad</a></li>';
    echo '<li><a href="' . esc_url(home_url('/territorios')) . '">Territorios</a></li>';
    echo '<li><a href="' . esc_url(home_url('/formacion')) . '">Formaci&oacute;n</a></li>';
    echo '<li><a href="' . esc_url(home_url('/red-senda')) . '">Red Senda</a></li>';
    echo '<li><a href="' . esc_url(home_url('/senda-online')) . '">Senda Online</a></li>';
    echo '<li><a href="' . esc_url(home_url('/unete')) . '">&#218;nete</a></li>';
    echo '</ul>';
}
?>
