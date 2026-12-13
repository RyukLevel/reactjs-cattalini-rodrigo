<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="ofi-skip" href="#contenido">Saltar al contenido</a>

<header class="ofi-header">
  <div class="ofi-container ofi-header__inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="ofi-brand" aria-label="Our Future Institute, ir al inicio">
      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/escudo-ofi.svg'); ?>" alt="" width="46" height="48" class="ofi-brand__shield">
      <span class="ofi-brand__word">our future<span class="ofi-brand__dot">.</span></span>
    </a>

    <button class="ofi-menu-toggle" id="ofiMenuToggle" aria-expanded="false" aria-controls="ofiNav">
      <span class="screen-reader-text">Abrir menú</span>
      <span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span>
    </button>

    <div class="ofi-nav" id="ofiNav">
      <nav aria-label="Menú principal">
        <?php
        wp_nav_menu([
            'theme_location' => 'principal',
            'container'      => false,
            'menu_class'     => 'ofi-menu',
            'depth'          => 1,
            'fallback_cb'    => 'ofi_menu_fallback',
        ]);
        ?>
      </nav>
      <?php $cta = ofi_cta_url(); ?>
      <a href="<?php echo esc_url($cta); ?>" class="ofi-btn ofi-btn--accent"<?php echo strpos($cta, 'https://wa.me/') === 0 ? ' target="_blank" rel="noopener"' : ''; ?>>Inscribite</a>
    </div>
  </div>
</header>
