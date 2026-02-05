<?php
/**
 * Search Form
 * @package SendaSur
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="search-field"><?php esc_html_e('Buscar:', 'sendasur'); ?></label>
    <input type="search" id="search-field" class="form-control" placeholder="<?php esc_attr_e('Buscar en Senda Sur...', 'sendasur'); ?>" value="<?php echo get_search_query(); ?>" name="s">
    <button type="submit" class="btn btn--primary"><?php esc_html_e('Buscar', 'sendasur'); ?></button>
</form>
