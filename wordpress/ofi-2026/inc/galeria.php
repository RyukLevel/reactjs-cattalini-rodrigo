<?php
/**
 * Galería de fotos: cada álbum es una entrada de tipo "Álbum" (menú
 * Galería del panel). Se carga título, fecha, tipo y las fotos con el bloque
 * Galería; la web muestra los álbumes con filtros por tipo y año.
 */

if (!defined('ABSPATH')) {
    exit;
}

function ofi_register_albums() {
    register_post_type('album', [
        'labels' => [
            'name'               => 'Galería',
            'singular_name'      => 'Álbum',
            'menu_name'          => 'Galería',
            'all_items'          => 'Todos los álbumes',
            'add_new'            => 'Agregar álbum',
            'add_new_item'       => 'Agregar álbum',
            'edit_item'          => 'Editar álbum',
            'new_item'           => 'Nuevo álbum',
            'view_item'          => 'Ver álbum',
            'search_items'       => 'Buscar álbumes',
            'not_found'          => 'Todavía no hay álbumes.',
            'not_found_in_trash' => 'No hay álbumes en la papelera.',
        ],
        'public'        => true,
        'has_archive'   => 'galeria',
        'rewrite'       => ['slug' => 'galeria', 'with_front' => false],
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-format-gallery',
        'menu_position' => 5,
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt'],
    ]);

    register_taxonomy('tipo_album', 'album', [
        'labels' => [
            'name'          => 'Tipos de álbum',
            'singular_name' => 'Tipo de álbum',
            'menu_name'     => 'Tipos',
            'all_items'     => 'Todos los tipos',
            'edit_item'     => 'Editar tipo',
            'add_new_item'  => 'Agregar tipo',
            'search_items'  => 'Buscar tipos',
        ],
        'public'            => false,
        'show_ui'           => true,
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => false,
    ]);
}
add_action('init', 'ofi_register_albums');

/** Una sola vez por versión: tipos iniciales y actualización de direcciones. */
function ofi_albums_setup_once() {
    if (get_option('ofi_albums_ready') === OFI_VERSION) {
        return;
    }
    $tipos = [
        'eventos'   => 'Eventos',
        'clases'    => 'Clases',
        'examenes'  => 'Exámenes',
        'instituto' => 'Instituto',
    ];
    foreach ($tipos as $slug => $name) {
        if (!term_exists($slug, 'tipo_album')) {
            wp_insert_term($name, 'tipo_album', ['slug' => $slug]);
        }
    }
    flush_rewrite_rules(false);
    update_option('ofi_albums_ready', OFI_VERSION);
}
add_action('init', 'ofi_albums_setup_once', 99);

/** En la página Galería entran todos los álbumes (los filtros funcionan en el navegador). */
function ofi_albums_per_page($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_post_type_archive('album')) {
        $query->set('posts_per_page', 100);
    }
}
add_action('pre_get_posts', 'ofi_albums_per_page');

function ofi_albums_assets() {
    if (!is_post_type_archive('album') && !is_singular('album')) {
        return;
    }
    $dir = get_template_directory();
    $uri = get_template_directory_uri();
    wp_enqueue_style('ofi-galeria', $uri . '/assets/galeria.css', ['ofi-style'], OFI_VERSION . '.' . filemtime($dir . '/assets/galeria.css'));
    wp_enqueue_script('ofi-galeria', $uri . '/assets/galeria.js', [], OFI_VERSION . '.' . filemtime($dir . '/assets/galeria.js'), true);
}
add_action('wp_enqueue_scripts', 'ofi_albums_assets', 20);

/** Cantidad de fotos de un álbum (imágenes dentro de su contenido). */
function ofi_album_count($post_id = null) {
    $post = get_post($post_id);
    if (!$post) {
        return 0;
    }
    return preg_match_all('/<img\b/i', $post->post_content);
}

/** Portada del álbum: imagen destacada o, si no hay, la primera foto. */
function ofi_album_cover($post_id = null) {
    $post = get_post($post_id);
    if (!$post) {
        return '';
    }
    $alt = $post->post_title;
    if (has_post_thumbnail($post)) {
        return get_the_post_thumbnail($post, 'medium_large', ['loading' => 'lazy', 'alt' => $alt]);
    }
    if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $post->post_content, $m)) {
        return '<img src="' . esc_url($m[1]) . '" alt="' . esc_attr($alt) . '" loading="lazy">';
    }
    return '<span class="gl-card__empty" aria-hidden="true"></span>';
}

function ofi_album_tipo($post_id = null) {
    $terms = get_the_terms($post_id ?: get_the_ID(), 'tipo_album');
    return ($terms && !is_wp_error($terms)) ? $terms[0] : null;
}
