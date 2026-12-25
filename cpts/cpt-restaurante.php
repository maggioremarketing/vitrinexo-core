<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Restaurantes donde se puede sentar una mesa de Vitrinexo 4Dinner.
 *
 * Es una libreta interna: no tiene página pública ni sale en la API. Lo que un
 * miembro ve es solo el restaurante de su mesa, cuando ya está asignado.
 */
add_action( 'init', function () {
    register_post_type( 'vx_restaurante', [
        'labels' => [
            'name'               => 'Restaurantes',
            'singular_name'      => 'Restaurante',
            'add_new'            => 'Agregar restaurante',
            'add_new_item'       => 'Agregar restaurante',
            'edit_item'          => 'Editar restaurante',
            'search_items'       => 'Buscar restaurantes',
            'not_found'          => 'No se encontraron restaurantes',
            'not_found_in_trash' => 'No hay restaurantes en la papelera',
        ],
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_menu'        => 'vitrinexo-core',
        'show_in_rest'        => false,
        'supports'            => [ 'title' ],
        'capability_type'     => 'post',
        'map_meta_cap'        => true,
        'rewrite'             => false,
    ] );
} );
