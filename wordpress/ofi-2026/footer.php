<?php
$whatsapp  = ofi_whatsapp_url();
$telefono  = ofi_opt('telefono');
$email     = ofi_opt('email');
$direccion = ofi_opt('direccion');
$instagram = ofi_opt('instagram');
$facebook  = ofi_opt('facebook');
?>
<footer class="ofi-footer">
  <div class="ofi-container">
    <div class="ofi-footer__grid">
      <div class="ofi-footer__brand">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="ofi-brand ofi-brand--light">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/escudo-ofi.svg'); ?>" alt="" width="40" height="42" class="ofi-brand__shield">
          <span class="ofi-brand__word">our future<span class="ofi-brand__dot">.</span></span>
        </a>
        <p>Instituto de inglés en Barranqueras, Chaco. Más de 25 años acompañando a alumnos desde el nivel 0 hasta los exámenes internacionales.</p>
        <?php if ($instagram || $facebook || $whatsapp) : ?>
          <div class="ofi-social">
            <?php if ($instagram) : ?><a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php echo ofi_icon('instagram'); ?></a><?php endif; ?>
            <?php if ($facebook) : ?><a href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php echo ofi_icon('facebook'); ?></a><?php endif; ?>
            <?php if ($whatsapp) : ?><a href="<?php echo esc_url($whatsapp); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo ofi_icon('whatsapp'); ?></a><?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="ofi-footer__col">
        <h2>Navegación</h2>
        <?php
        wp_nav_menu([
            'theme_location' => 'pie',
            'container'      => false,
            'menu_class'     => 'ofi-footer__menu',
            'depth'          => 1,
            'fallback_cb'    => 'ofi_menu_fallback',
        ]);
        ?>
      </div>

      <?php if ($telefono || $email || $direccion || $whatsapp) : ?>
        <div class="ofi-footer__col">
          <h2>Contacto</h2>
          <ul class="ofi-footer__menu">
            <?php if ($whatsapp) : ?><li><a href="<?php echo esc_url($whatsapp); ?>" target="_blank" rel="noopener">WhatsApp</a></li><?php endif; ?>
            <?php if ($telefono) : ?><li><a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $telefono)); ?>"><?php echo esc_html($telefono); ?></a></li><?php endif; ?>
            <?php if ($email) : ?><li><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li><?php endif; ?>
            <?php if ($direccion) : ?><li><a href="<?php echo esc_url(home_url('/#contacto')); ?>"><?php echo esc_html($direccion); ?></a></li><?php endif; ?>
          </ul>
        </div>
      <?php endif; ?>
    </div>

    <div class="ofi-footer__bottom">
      <span>© <?php echo esc_html(wp_date('Y')); ?> Our Future Institute · Barranqueras, Chaco</span>
      <?php if (get_privacy_policy_url()) : ?>
        <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Política de privacidad</a>
      <?php endif; ?>
    </div>
  </div>
</footer>

<?php if ($whatsapp) : ?>
  <a class="ofi-whatsapp-float" href="<?php echo esc_url($whatsapp); ?>" target="_blank" rel="noopener" aria-label="Escribinos por WhatsApp"><?php echo ofi_icon('whatsapp'); ?></a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
