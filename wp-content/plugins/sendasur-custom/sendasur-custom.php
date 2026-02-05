<?php
/**
 * Plugin Name: Senda Sur Custom
 * Plugin URI:  https://sendasur.org
 * Description: Custom Post Types y Taxonomias para la plataforma comunitaria Senda Sur.
 * Version:     1.1.0
 * Author:      Cristhian Perez Ponce
 * Author URI:  https://sendasur.org
 * License:     GPL-2.0-or-later
 * Text Domain: sendasur
 * Requires at least: 6.4
 * Requires PHP: 8.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registrar Custom Post Types.
 */
add_action( 'init', 'sendasur_register_post_types' );

function sendasur_register_post_types() {

    // Experiencias
    register_post_type( 'experiencia', array(
        'labels' => array(
            'name'               => 'Experiencias',
            'singular_name'      => 'Experiencia',
            'add_new'            => 'Agregar nueva',
            'add_new_item'       => 'Agregar nueva experiencia',
            'edit_item'          => 'Editar experiencia',
            'new_item'           => 'Nueva experiencia',
            'view_item'          => 'Ver experiencia',
            'search_items'       => 'Buscar experiencias',
            'not_found'          => 'No se encontraron experiencias',
            'not_found_in_trash' => 'No hay experiencias en la papelera',
            'all_items'          => 'Todas las experiencias',
            'menu_name'          => 'Experiencias',
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'experiencias', 'with_front' => false ),
        'menu_icon'    => 'dashicons-location',
        'menu_position'=> 5,
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'show_in_rest' => true,
    ) );

    // Cursos
    register_post_type( 'curso', array(
        'labels' => array(
            'name'               => 'Cursos',
            'singular_name'      => 'Curso',
            'add_new'            => 'Agregar nuevo',
            'add_new_item'       => 'Agregar nuevo curso',
            'edit_item'          => 'Editar curso',
            'new_item'           => 'Nuevo curso',
            'view_item'          => 'Ver curso',
            'search_items'       => 'Buscar cursos',
            'not_found'          => 'No se encontraron cursos',
            'not_found_in_trash' => 'No hay cursos en la papelera',
            'all_items'          => 'Todos los cursos',
            'menu_name'          => 'Cursos',
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'cursos', 'with_front' => false ),
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'menu_position'=> 6,
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'show_in_rest' => true,
    ) );

    // Organizaciones
    register_post_type( 'organizacion', array(
        'labels' => array(
            'name'               => 'Organizaciones',
            'singular_name'      => 'Organizacion',
            'add_new'            => 'Agregar nueva',
            'add_new_item'       => 'Agregar nueva organizacion',
            'edit_item'          => 'Editar organizacion',
            'new_item'           => 'Nueva organizacion',
            'view_item'          => 'Ver organizacion',
            'search_items'       => 'Buscar organizaciones',
            'not_found'          => 'No se encontraron organizaciones',
            'not_found_in_trash' => 'No hay organizaciones en la papelera',
            'all_items'          => 'Todas las organizaciones',
            'menu_name'          => 'Organizaciones',
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'organizaciones', 'with_front' => false ),
        'menu_icon'    => 'dashicons-groups',
        'menu_position'=> 7,
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'show_in_rest' => true,
    ) );

    // Eventos
    register_post_type( 'evento', array(
        'labels' => array(
            'name'               => 'Eventos',
            'singular_name'      => 'Evento',
            'add_new'            => 'Agregar nuevo',
            'add_new_item'       => 'Agregar nuevo evento',
            'edit_item'          => 'Editar evento',
            'new_item'           => 'Nuevo evento',
            'view_item'          => 'Ver evento',
            'search_items'       => 'Buscar eventos',
            'not_found'          => 'No se encontraron eventos',
            'not_found_in_trash' => 'No hay eventos en la papelera',
            'all_items'          => 'Todos los eventos',
            'menu_name'          => 'Eventos',
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'eventos', 'with_front' => false ),
        'menu_icon'    => 'dashicons-calendar-alt',
        'menu_position'=> 8,
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'show_in_rest' => true,
    ) );

    // Podcasts
    register_post_type( 'podcast', array(
        'labels' => array(
            'name'               => 'Podcasts',
            'singular_name'      => 'Podcast',
            'add_new'            => 'Agregar nuevo',
            'add_new_item'       => 'Agregar nuevo podcast',
            'edit_item'          => 'Editar podcast',
            'new_item'           => 'Nuevo podcast',
            'view_item'          => 'Ver podcast',
            'search_items'       => 'Buscar podcasts',
            'not_found'          => 'No se encontraron podcasts',
            'not_found_in_trash' => 'No hay podcasts en la papelera',
            'all_items'          => 'Todos los podcasts',
            'menu_name'          => 'Podcasts',
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'podcasts', 'with_front' => false ),
        'menu_icon'    => 'dashicons-microphone',
        'menu_position'=> 9,
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields' ),
        'show_in_rest' => true,
    ) );

    // Campanas
    register_post_type( 'campana', array(
        'labels' => array(
            'name'               => 'Campanas',
            'singular_name'      => 'Campana',
            'add_new'            => 'Agregar nueva',
            'add_new_item'       => 'Agregar nueva campana',
            'edit_item'          => 'Editar campana',
            'new_item'           => 'Nueva campana',
            'view_item'          => 'Ver campana',
            'search_items'       => 'Buscar campanas',
            'not_found'          => 'No se encontraron campanas',
            'not_found_in_trash' => 'No hay campanas en la papelera',
            'all_items'          => 'Todas las campanas',
            'menu_name'          => 'Campanas',
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'campanas', 'with_front' => false ),
        'menu_icon'    => 'dashicons-megaphone',
        'menu_position'=> 10,
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'show_in_rest' => true,
    ) );
}

/**
 * Registrar Taxonomias personalizadas.
 */
add_action( 'init', 'sendasur_register_taxonomies' );

function sendasur_register_taxonomies() {

    // Regiones
    register_taxonomy( 'region', array( 'post', 'experiencia', 'organizacion', 'evento' ), array(
        'labels' => array(
            'name'              => 'Regiones',
            'singular_name'     => 'Region',
            'search_items'      => 'Buscar regiones',
            'all_items'         => 'Todas las regiones',
            'parent_item'       => 'Region padre',
            'parent_item_colon' => 'Region padre:',
            'edit_item'         => 'Editar region',
            'update_item'       => 'Actualizar region',
            'add_new_item'      => 'Agregar nueva region',
            'new_item_name'     => 'Nombre de nueva region',
            'menu_name'         => 'Regiones',
        ),
        'hierarchical' => true,
        'public'       => true,
        'rewrite'      => array( 'slug' => 'region', 'with_front' => false ),
        'show_in_rest' => true,
        'show_admin_column' => true,
    ) );

    // Tematicas
    register_taxonomy( 'tematica', array( 'post', 'experiencia', 'curso' ), array(
        'labels' => array(
            'name'              => 'Tematicas',
            'singular_name'     => 'Tematica',
            'search_items'      => 'Buscar tematicas',
            'all_items'         => 'Todas las tematicas',
            'parent_item'       => 'Tematica padre',
            'parent_item_colon' => 'Tematica padre:',
            'edit_item'         => 'Editar tematica',
            'update_item'       => 'Actualizar tematica',
            'add_new_item'      => 'Agregar nueva tematica',
            'new_item_name'     => 'Nombre de nueva tematica',
            'menu_name'         => 'Tematicas',
        ),
        'hierarchical' => true,
        'public'       => true,
        'rewrite'      => array( 'slug' => 'tematica', 'with_front' => false ),
        'show_in_rest' => true,
        'show_admin_column' => true,
    ) );

    // Tipos de Organizacion
    register_taxonomy( 'tipo_org', array( 'organizacion' ), array(
        'labels' => array(
            'name'              => 'Tipos de Organizacion',
            'singular_name'     => 'Tipo de Organizacion',
            'search_items'      => 'Buscar tipos',
            'all_items'         => 'Todos los tipos',
            'parent_item'       => 'Tipo padre',
            'parent_item_colon' => 'Tipo padre:',
            'edit_item'         => 'Editar tipo',
            'update_item'       => 'Actualizar tipo',
            'add_new_item'      => 'Agregar nuevo tipo',
            'new_item_name'     => 'Nombre de nuevo tipo',
            'menu_name'         => 'Tipos de Organizacion',
        ),
        'hierarchical' => true,
        'public'       => true,
        'rewrite'      => array( 'slug' => 'tipo-organizacion', 'with_front' => false ),
        'show_in_rest' => true,
        'show_admin_column' => true,
    ) );
}

/**
 * Flush rewrite rules al activar/desactivar el plugin.
 */
register_activation_hook( __FILE__, 'sendasur_activate' );

function sendasur_activate() {
    sendasur_register_post_types();
    sendasur_register_taxonomies();
    flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, 'sendasur_deactivate' );

function sendasur_deactivate() {
    flush_rewrite_rules();
}
