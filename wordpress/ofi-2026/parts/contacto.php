<?php
/**
 * Sección de contacto de la portada. Los datos salen de
 * Apariencia → Personalizar → Datos del instituto.
 */
$whatsapp  = ofi_whatsapp_url();
$telefono  = ofi_opt('telefono');
$email     = ofi_opt('email');
$direccion = ofi_opt('direccion');
$horarios  = ofi_opt('horarios');
$hay_datos = $whatsapp || $telefono || $email || $direccion || $horarios;
?>
<section class="ofi-contact" id="contacto">
  <div class="ofi-container ofi-contact__grid">
    <div class="ofi-contact__info">
      <p class="ofi-eyebrow">Contacto</p>
      <h2>Empezá hoy a aprender inglés</h2>
      <p class="ofi-lead">Escribinos o acercate al instituto: te contamos los cursos, niveles y horarios disponibles.</p>

      <?php if ($hay_datos) : ?>
        <ul class="ofi-contact__list">
          <?php if ($direccion) : ?>
            <li><?php echo ofi_icon('pin'); ?><div><strong>Dirección</strong><span><?php echo esc_html($direccion); ?></span></div></li>
          <?php endif; ?>
          <?php if ($telefono) : ?>
            <li><?php echo ofi_icon('phone'); ?><div><strong>Teléfono</strong><a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $telefono)); ?>"><?php echo esc_html($telefono); ?></a></div></li>
          <?php endif; ?>
          <?php if ($email) : ?>
            <li><?php echo ofi_icon('mail'); ?><div><strong>Email</strong><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></div></li>
          <?php endif; ?>
          <?php if ($horarios) : ?>
            <li><?php echo ofi_icon('clock'); ?><div><strong>Horarios</strong><span><?php echo nl2br(esc_html($horarios)); ?></span></div></li>
          <?php endif; ?>
        </ul>
      <?php elseif (current_user_can('edit_theme_options')) : ?>
        <p class="ofi-admin-note">
          Solo lo ven los administradores: completá teléfono, WhatsApp, dirección y horarios en
          <a href="<?php echo esc_url(admin_url('customize.php?autofocus[section]=ofi_datos')); ?>">Apariencia → Personalizar → Datos del instituto</a>.
        </p>
      <?php endif; ?>

      <?php if ($whatsapp) : ?>
        <a class="ofi-btn ofi-btn--primary ofi-btn--icon" href="<?php echo esc_url($whatsapp); ?>" target="_blank" rel="noopener"><?php echo ofi_icon('whatsapp'); ?>Escribinos por WhatsApp</a>
      <?php endif; ?>
    </div>

    <div class="ofi-contact__map">
      <?php if ($direccion) : ?>
        <iframe title="Mapa: ubicación de Our Future Institute" src="<?php echo esc_url('https://www.google.com/maps?q=' . rawurlencode($direccion) . '&output=embed'); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      <?php else : ?>
        <div class="ofi-contact__map-empty">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/escudo-ofi.svg'); ?>" alt="" width="120" height="126">
          <p>Barranqueras, Chaco</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
