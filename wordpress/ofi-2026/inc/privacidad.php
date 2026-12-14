<?php
/**
 * Política de privacidad (Ley 25.326 de Protección de Datos Personales).
 *
 * Crea una sola vez la página como BORRADOR y la marca como la página de
 * privacidad del sitio (Ajustes → Privacidad), así el pie de página la enlaza
 * en cuanto se publica. Después se edita libremente desde Páginas.
 */

if (!defined('ABSPATH')) {
    exit;
}

/** [ofi_dato campo="email"]: muestra un dato de Personalizar → Datos del instituto. */
function ofi_dato_shortcode($atts) {
    $atts = shortcode_atts(['campo' => '', 'alternativo' => ''], $atts, 'ofi_dato');
    $permitidos = ['email', 'telefono', 'direccion', 'whatsapp'];
    if (!in_array($atts['campo'], $permitidos, true)) {
        return '';
    }
    $valor = ofi_opt($atts['campo']);
    if ($valor === '') {
        return esc_html($atts['alternativo']);
    }
    if ($atts['campo'] === 'email') {
        return '<a href="mailto:' . esc_attr($valor) . '">' . esc_html($valor) . '</a>';
    }
    if ($atts['campo'] === 'whatsapp') {
        return '<a href="' . esc_url(ofi_whatsapp_url()) . '" target="_blank" rel="noopener">WhatsApp</a>';
    }
    return esc_html($valor);
}
add_shortcode('ofi_dato', 'ofi_dato_shortcode');

function ofi_seed_privacy_page() {
    if (get_option('ofi_privacy_seeded')) {
        return;
    }
    $file = get_template_directory() . '/patterns/privacidad.html';
    if (!is_readable($file)) {
        return;
    }

    $page_id = (int) get_option('wp_page_for_privacy_policy');
    $page = $page_id ? get_post($page_id) : null;

    // Si ya hay una política publicada, no se toca.
    if ($page && $page->post_status === 'publish' && $page->post_type === 'page') {
        update_option('ofi_privacy_seeded', 'existing-published');
        return;
    }

    update_option('ofi_privacy_seeded', OFI_VERSION);
    $data = [
        'post_title'   => 'Política de privacidad',
        'post_name'    => 'politica-de-privacidad',
        'post_content' => file_get_contents($file),
        'post_status'  => 'draft',
        'post_type'    => 'page',
    ];

    kses_remove_filters();
    if ($page && $page->post_type === 'page' && $page->post_status !== 'trash') {
        // Reemplaza el borrador genérico que trae WordPress.
        $data['ID'] = $page->ID;
        $new_id = wp_update_post($data);
    } else {
        $new_id = wp_insert_post($data);
    }
    kses_init();

    if ($new_id && !is_wp_error($new_id)) {
        update_option('wp_page_for_privacy_policy', (int) $new_id);
    }
}
add_action('init', 'ofi_seed_privacy_page', 21);

/** Títulos más chicos y lectura cómoda en la página de privacidad. */
function ofi_privacy_styles() {
    $page_id = (int) get_option('wp_page_for_privacy_policy');
    if ($page_id && is_page($page_id)) {
        wp_add_inline_style('ofi-style', '.ofi-prose h2{font-size:24px;margin:1.8em 0 .5em}.ofi-prose ul{padding-left:1.2em}.ofi-prose li{margin-bottom:.4em}');
    }
}
add_action('wp_enqueue_scripts', 'ofi_privacy_styles', 20);
