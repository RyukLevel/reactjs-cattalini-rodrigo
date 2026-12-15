<?php
/**
 * Our Future Institute (OFI) 2026 — funciones del tema.
 *
 * El contenido de la página de inicio se edita con bloques desde
 * Páginas → Inicio. Los datos de contacto y redes se cargan una sola vez en
 * Apariencia → Personalizar → Datos del instituto.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('OFI_VERSION', '2.3.0');

require_once get_template_directory() . '/inc/privacidad.php';
require_once get_template_directory() . '/inc/galeria.php';

/* -------------------------------------------------------------------------
 * Configuración del tema
 * ---------------------------------------------------------------------- */
function ofi_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets']);
    add_theme_support('editor-styles');
    add_editor_style('style.css');

    register_nav_menus([
        'principal' => 'Menú principal (encabezado)',
        'pie'       => 'Menú del pie de página',
    ]);
}
add_action('after_setup_theme', 'ofi_setup');

/* -------------------------------------------------------------------------
 * Estilos y scripts
 * ---------------------------------------------------------------------- */
function ofi_assets() {
    wp_enqueue_style('ofi-style', get_stylesheet_uri(), [], OFI_VERSION . '.' . filemtime(get_stylesheet_directory() . '/style.css'));
    wp_add_inline_style('ofi-style', ofi_custom_css());
    wp_enqueue_script('ofi-main', get_template_directory_uri() . '/assets/main.js', [], OFI_VERSION, true);

    if (is_home()) {
        $posts_data = [];
        $query = new WP_Query([
            'post_type'           => 'post',
            'posts_per_page'      => 60,
            'post_status'         => 'publish',
            'ignore_sticky_posts' => true,
        ]);
        while ($query->have_posts()) {
            $query->the_post();
            $cats = get_the_category();
            $posts_data[] = [
                'title'         => wp_strip_all_tags(get_the_title()),
                'excerpt'       => wp_strip_all_tags(get_the_excerpt()),
                'permalink'     => get_permalink(),
                'dateLabel'     => get_the_date('j \d\e F \d\e Y'),
                'category'      => $cats ? $cats[0]->slug : 'noticias',
                'categoryLabel' => $cats ? $cats[0]->name : 'Noticias',
                'thumbnail'     => get_the_post_thumbnail_url(get_the_ID(), 'medium_large'),
            ];
        }
        wp_reset_postdata();
        wp_localize_script('ofi-main', 'ofiPosts', $posts_data);
    }
}
add_action('wp_enqueue_scripts', 'ofi_assets');

/** Precarga de la tipografía principal: el texto aparece antes y sin saltos. */
function ofi_preload_fonts() {
    $base = get_template_directory_uri() . '/assets/fonts/';
    echo '<link rel="preload" href="' . esc_url($base . 'plus-jakarta-sans-latin.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
    echo '<link rel="preload" href="' . esc_url($base . 'outfit-marca.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
}
add_action('wp_head', 'ofi_preload_fonts', 1);

/* -------------------------------------------------------------------------
 * Velocidad: se quita lo que WordPress carga y este sitio no usa
 * ---------------------------------------------------------------------- */
function ofi_cleanup_head() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    remove_action('wp_enqueue_scripts', 'wp_enqueue_emoji_styles');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
}
add_action('init', 'ofi_cleanup_head');
add_filter('emoji_svg_url', '__return_false');

/** Variables de color elegidas en el Personalizador. */
function ofi_custom_css() {
    $accent = sanitize_hex_color(get_theme_mod('ofi_acento', '#FFC845'));
    if (!$accent) {
        $accent = '#FFC845';
    }
    return ':root{--ofi-accent:' . $accent . ';}';
}

function ofi_body_classes($classes) {
    if (get_theme_mod('ofi_fondo_portada', 'azul') === 'celeste') {
        $classes[] = 'ofi-hero-celeste';
    }
    return $classes;
}
add_filter('body_class', 'ofi_body_classes');

/* -------------------------------------------------------------------------
 * Datos del instituto (Personalizador)
 * ---------------------------------------------------------------------- */
function ofi_opt($key, $default = '') {
    $value = get_theme_mod('ofi_' . $key, $default);
    return is_string($value) ? trim($value) : $value;
}

function ofi_whatsapp_url() {
    $number = preg_replace('/\D+/', '', (string) ofi_opt('whatsapp'));
    if ($number === '') {
        return '';
    }
    $message = ofi_opt('whatsapp_mensaje', '¡Hola! Quiero consultar por los cursos de inglés.');
    return 'https://wa.me/' . $number . ($message !== '' ? '?text=' . rawurlencode($message) : '');
}

/** Destino de los botones "Inscribite" / "Consultá": WhatsApp o la sección de contacto. */
function ofi_cta_url() {
    $url = ofi_whatsapp_url();
    return $url !== '' ? $url : home_url('/#contacto');
}

function ofi_sanitize_fondo($value) {
    return in_array($value, ['azul', 'celeste'], true) ? $value : 'azul';
}

function ofi_customize_register($wp_customize) {
    $wp_customize->add_section('ofi_datos', [
        'title'       => 'Datos del instituto',
        'priority'    => 30,
        'description' => 'Se muestran en el encabezado, la sección de contacto y el pie de página. Los campos vacíos no se muestran en la web.',
    ]);

    $fields = [
        'whatsapp'         => ['WhatsApp (solo números, con código de país)', 'Ejemplo: 5493624123456 (54 + 9 + característica sin 0 + número sin 15).', 'text', 'sanitize_text_field'],
        'whatsapp_mensaje' => ['Mensaje inicial de WhatsApp', 'Texto que aparece escrito cuando alguien toca el botón.', 'text', 'sanitize_text_field'],
        'telefono'         => ['Teléfono visible', 'Como querés que se lea, ej.: (362) 412-3456.', 'text', 'sanitize_text_field'],
        'email'            => ['Email', '', 'email', 'sanitize_email'],
        'direccion'        => ['Dirección', 'Calle y número, Barranqueras, Chaco. También se usa para el mapa.', 'text', 'sanitize_text_field'],
        'horarios'         => ['Horarios de atención', 'Una línea por renglón.', 'textarea', 'sanitize_textarea_field'],
        'instagram'        => ['Instagram (link completo)', 'https://www.instagram.com/...', 'url', 'esc_url_raw'],
        'facebook'         => ['Facebook (link completo)', 'https://www.facebook.com/...', 'url', 'esc_url_raw'],
        'seo_descripcion'  => ['Descripción para Google y redes', 'Texto de 140 a 160 caracteres que aparece debajo del título en Google y al compartir el link. Si queda vacío se usa un texto por defecto.', 'textarea', 'sanitize_textarea_field'],
    ];

    foreach ($fields as $key => $field) {
        list($label, $description, $type, $sanitize) = $field;
        $wp_customize->add_setting('ofi_' . $key, [
            'default'           => $key === 'whatsapp_mensaje' ? '¡Hola! Quiero consultar por los cursos de inglés.' : '',
            'sanitize_callback' => $sanitize,
        ]);
        $wp_customize->add_control('ofi_' . $key, [
            'label'       => $label,
            'description' => $description,
            'section'     => 'ofi_datos',
            'type'        => $type,
        ]);
    }

    $wp_customize->add_section('ofi_estilo', [
        'title'    => 'Colores del sitio',
        'priority' => 31,
    ]);
    $wp_customize->add_setting('ofi_acento', [
        'default'           => '#FFC845',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'ofi_acento', [
        'label'       => 'Color de acento',
        'description' => 'Botones destacados, resaltados y etiquetas. Recomendado: #FFC845.',
        'section'     => 'ofi_estilo',
    ]));
    $wp_customize->add_setting('ofi_fondo_portada', [
        'default'           => 'azul',
        'sanitize_callback' => 'ofi_sanitize_fondo',
    ]);
    $wp_customize->add_control('ofi_fondo_portada', [
        'label'   => 'Fondo de la portada',
        'section' => 'ofi_estilo',
        'type'    => 'radio',
        'choices' => ['azul' => 'Azul del escudo', 'celeste' => 'Celeste claro'],
    ]);
}
add_action('customize_register', 'ofi_customize_register');

/* -------------------------------------------------------------------------
 * Botones con enlace "#whatsapp" o "#inscribite" → WhatsApp del instituto
 * ---------------------------------------------------------------------- */
function ofi_button_links($block_content) {
    if (strpos($block_content, '#whatsapp') === false && strpos($block_content, '#inscribite') === false) {
        return $block_content;
    }
    $url = esc_url(ofi_cta_url());
    $is_external = strpos($url, 'https://wa.me/') === 0;
    $replacement = 'href="' . $url . '"' . ($is_external ? ' target="_blank" rel="noopener"' : '');
    return str_replace(['href="#whatsapp"', 'href="#inscribite"'], $replacement, $block_content);
}
add_filter('render_block_core/button', 'ofi_button_links');

/* -------------------------------------------------------------------------
 * Menús
 * ---------------------------------------------------------------------- */
function ofi_blog_url() {
    $page_id = (int) get_option('page_for_posts');
    return $page_id ? get_permalink($page_id) : home_url('/blog/');
}

function ofi_default_menu_items() {
    $home = home_url('/');
    return [
        ['Inicio', $home],
        ['Nosotros', $home . '#nosotros'],
        ['Cursos', $home . '#cursos'],
        ['Galería', get_post_type_archive_link('album') ?: $home . 'galeria/'],
        ['Novedades', ofi_blog_url()],
        ['Contacto', $home . '#contacto'],
    ];
}

/** Menú por defecto hasta que se arme uno en Apariencia → Menús. */
function ofi_menu_fallback($args = []) {
    $class = isset($args['menu_class']) ? $args['menu_class'] : 'ofi-menu';
    echo '<ul class="' . esc_attr($class) . '">';
    foreach (ofi_default_menu_items() as $item) {
        echo '<li><a href="' . esc_url($item[1]) . '">' . esc_html($item[0]) . '</a></li>';
    }
    echo '</ul>';
}

/* -------------------------------------------------------------------------
 * Íconos de redes
 * ---------------------------------------------------------------------- */
function ofi_icon($name) {
    $icons = [
        'whatsapp'  => '<path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3z"></path><path d="M8.8 8.3c.2-.5.5-.5.8-.5h.5c.2 0 .4.1.5.4l.7 1.6c.1.2 0 .5-.1.6l-.5.6c.6 1.1 1.5 2 2.6 2.6l.6-.5c.2-.1.4-.2.6-.1l1.6.7c.3.1.4.3.4.5v.5c0 .4-.2.7-.6.9-.6.3-1.6.4-3-.2a8.5 8.5 0 0 1-4.1-4.1c-.6-1.4-.5-2.4-.2-3z"></path>',
        'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.3" cy="6.7" r="0.6"></circle>',
        'facebook'  => '<path d="M14 21v-7.5h2.6l.4-3H14V8.7c0-.9.3-1.5 1.5-1.5H17V4.6c-.3 0-1.2-.1-2.2-.1-2.2 0-3.8 1.4-3.8 3.9v2.1H8.5v3H11V21"></path>',
        'pin'       => '<path d="M12 21s7-6.3 7-11.5A7 7 0 0 0 5 9.5C5 14.7 12 21 12 21z"></path><circle cx="12" cy="9.5" r="2.4"></circle>',
        'phone'     => '<path d="M6.5 4h3l1.5 4.5-2.2 1.6a12 12 0 0 0 5.1 5.1l1.6-2.2L20 14.5v3a2 2 0 0 1-2.2 2C11 19 5 13 4.5 6.2A2 2 0 0 1 6.5 4z"></path>',
        'mail'      => '<rect x="3.5" y="5.5" width="17" height="13" rx="2"></rect><path d="M4.5 6.5l7.5 6 7.5-6"></path>',
        'clock'     => '<circle cx="12" cy="12" r="8.5"></circle><path d="M12 7.5V12l3 2"></path>',
    ];
    if (!isset($icons[$name])) {
        return '';
    }
    return '<svg class="ofi-icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[$name] . '</svg>';
}

/* -------------------------------------------------------------------------
 * SEO: descripción, vista previa al compartir (Open Graph), datos
 * estructurados del instituto e ícono. Si se instala un plugin de SEO
 * (Yoast, Rank Math, All in One SEO, SEOPress) el tema le deja el lugar.
 * ---------------------------------------------------------------------- */
function ofi_seo_plugin_active() {
    return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION');
}

function ofi_default_description() {
    return 'Instituto de inglés en Barranqueras, Chaco, con más de 25 años. Cursos para niños, adolescentes y adultos, del nivel 0 a exámenes internacionales.';
}

function ofi_meta_description() {
    if (is_singular() && !is_front_page()) {
        $post = get_queried_object();
        $text = has_excerpt($post) ? get_the_excerpt($post) : wp_strip_all_tags(strip_shortcodes($post->post_content));
    } elseif (is_home()) {
        $text = 'Noticias, comunicados y eventos de Our Future Institute, instituto de inglés en Barranqueras, Chaco.';
    } elseif (is_post_type_archive('album')) {
        $text = 'Fotos de clases, actos, exámenes y eventos de Our Future Institute, instituto de inglés en Barranqueras, Chaco.';
    } elseif (is_category()) {
        $text = term_description() ?: single_cat_title('Novedades: ', false) . ' de Our Future Institute.';
    } else {
        $text = ofi_opt('seo_descripcion') ?: ofi_default_description();
    }
    $text = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags((string) $text)));
    if ($text === '') {
        $text = ofi_default_description();
    }
    return mb_strlen($text) > 160 ? rtrim(mb_substr($text, 0, 157)) . '…' : $text;
}

function ofi_share_image() {
    if (is_singular() && has_post_thumbnail()) {
        $img = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
        if ($img) {
            return ['url' => $img[0], 'width' => $img[1], 'height' => $img[2]];
        }
    }
    return ['url' => get_template_directory_uri() . '/assets/og-ofi.png', 'width' => 800, 'height' => 420];
}

function ofi_seo_head() {
    if (ofi_seo_plugin_active()) {
        return;
    }
    $description = ofi_meta_description();
    $title = wp_get_document_title();
    $request = isset($GLOBALS['wp']->request) ? $GLOBALS['wp']->request : '';
    $url = is_singular() ? get_permalink() : home_url($request ? '/' . $request . '/' : '/');
    $image = ofi_share_image();
    $type = is_singular('post') ? 'article' : 'website';

    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:locale" content="es_AR">' . "\n";
    echo '<meta property="og:site_name" content="Our Future Institute">' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($type) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($image['url']) . '">' . "\n";
    echo '<meta property="og:image:width" content="' . (int) $image['width'] . '">' . "\n";
    echo '<meta property="og:image:height" content="' . (int) $image['height'] . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

    if (is_front_page()) {
        echo '<script type="application/ld+json">' . wp_json_encode(ofi_schema(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
}
add_action('wp_head', 'ofi_seo_head', 2);

/** Ficha del instituto para Google (nombre, dirección, contacto, redes). */
function ofi_schema() {
    $data = [
        '@context'    => 'https://schema.org',
        '@type'       => ['EducationalOrganization', 'LocalBusiness'],
        'name'        => 'Our Future Institute',
        'alternateName' => 'Instituto OFI',
        'description' => ofi_opt('seo_descripcion') ?: ofi_default_description(),
        'url'         => home_url('/'),
        'logo'        => get_template_directory_uri() . '/assets/og-ofi.png',
        'image'       => get_template_directory_uri() . '/assets/og-ofi.png',
        'areaServed'  => 'Barranqueras, Resistencia y Gran Resistencia, Chaco',
        'knowsLanguage' => ['es', 'en'],
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressLocality' => 'Barranqueras',
            'addressRegion'   => 'Chaco',
            'addressCountry'  => 'AR',
        ],
    ];
    $direccion = ofi_opt('direccion');
    if ($direccion) {
        $street = trim(preg_replace('/,?\s*Barranqueras.*$/i', '', $direccion));
        if ($street !== '') {
            $data['address']['streetAddress'] = $street;
        }
    }
    $telefono = ofi_opt('telefono');
    $whatsapp = preg_replace('/\D+/', '', (string) ofi_opt('whatsapp'));
    if ($telefono) {
        $data['telephone'] = $telefono;
    } elseif ($whatsapp) {
        $data['telephone'] = '+' . $whatsapp;
    }
    if (ofi_opt('email')) {
        $data['email'] = ofi_opt('email');
    }
    $same_as = array_values(array_filter([ofi_opt('instagram'), ofi_opt('facebook')]));
    if ($same_as) {
        $data['sameAs'] = $same_as;
    }
    return $data;
}

/** Si no se eligió un ícono del sitio en Personalizar, se usa el escudo. */
function ofi_favicon_fallback() {
    if (has_site_icon()) {
        return;
    }
    echo '<link rel="icon" href="' . esc_url(get_template_directory_uri() . '/assets/escudo-ofi.svg') . '" type="image/svg+xml">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url(get_template_directory_uri() . '/assets/icono-180.jpg') . '">' . "\n";
}
add_action('wp_head', 'ofi_favicon_fallback', 3);
add_action('admin_head', 'ofi_favicon_fallback');

/* -------------------------------------------------------------------------
 * Contenido inicial de la página de inicio (se carga una sola vez y solo si
 * la página está vacía; después se edita libremente desde WordPress).
 * ---------------------------------------------------------------------- */
function ofi_seed_front_page() {
    if (get_option('ofi_home_seeded')) {
        return;
    }
    $front_id = (int) get_option('page_on_front');
    if (get_option('show_on_front') !== 'page' || !$front_id) {
        return;
    }
    $page = get_post($front_id);
    if (!$page) {
        return;
    }
    if (trim($page->post_content) !== '') {
        update_option('ofi_home_seeded', 'existing-content');
        return;
    }
    $file = get_template_directory() . '/patterns/inicio.html';
    if (!is_readable($file)) {
        return;
    }
    // Se marca antes de escribir para que nunca se ejecute dos veces.
    update_option('ofi_home_seeded', OFI_VERSION);
    kses_remove_filters();
    wp_update_post([
        'ID'           => $front_id,
        'post_content' => file_get_contents($file),
    ]);
    kses_init();
}
add_action('init', 'ofi_seed_front_page', 20);

/** Al activar el tema: categorías del blog y páginas de Inicio y Blog. */
function ofi_activate() {
    $categories = [
        'Noticias'    => 'noticias',
        'Comunicados' => 'comunicados',
        'Eventos'     => 'eventos',
    ];
    foreach ($categories as $name => $slug) {
        if (!term_exists($slug, 'category')) {
            wp_insert_term($name, 'category', ['slug' => $slug]);
        }
    }

    $front_id = (int) get_option('page_on_front');
    if (!$front_id || !get_post($front_id)) {
        $home_page = get_page_by_path('inicio');
        $front_id = $home_page ? $home_page->ID : wp_insert_post([
            'post_title'  => 'Inicio',
            'post_name'   => 'inicio',
            'post_status' => 'publish',
            'post_type'   => 'page',
        ]);
    }

    $blog_id = (int) get_option('page_for_posts');
    if (!$blog_id || !get_post($blog_id)) {
        $blog_page = get_page_by_path('blog');
        $blog_id = $blog_page ? $blog_page->ID : wp_insert_post([
            'post_title'  => 'Blog',
            'post_name'   => 'blog',
            'post_status' => 'publish',
            'post_type'   => 'page',
        ]);
    }

    update_option('show_on_front', 'page');
    update_option('page_on_front', $front_id);
    update_option('page_for_posts', $blog_id);
}
add_action('after_switch_theme', 'ofi_activate');

/**
 * Algunos plugins de seguridad desactivan las contraseñas de aplicación.
 * Se mantienen disponibles (igual que en el tema anterior) para poder
 * publicar desde herramientas externas.
 */
add_filter('wp_is_application_passwords_available', '__return_true', PHP_INT_MAX);
