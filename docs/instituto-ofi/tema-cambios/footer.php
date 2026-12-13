<?php
$home = home_url('/');
$blog_url = ofi_blog_url();
?>
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?php echo esc_url($home); ?>" class="logo">Our <span class="logo-mark">Future</span> Institute</a>
        <p>Formando comunicadores seguros en inglés desde hace más de 25 años, con una metodología práctica orientada a resultados.</p>
        <div class="social-row">
          <a href="#" aria-label="Facebook">FB</a>
          <a href="#" aria-label="Instagram">IG</a>
          <a href="#" aria-label="LinkedIn">IN</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Navegación</h4>
        <ul>
          <li><a href="<?php echo esc_url($home); ?>">Inicio</a></li>
          <li><a href="<?php echo esc_url($home . '#nosotros'); ?>">Nosotros</a></li>
          <li><a href="<?php echo esc_url($home . '#cursos'); ?>">Cursos</a></li>
          <li><a href="<?php echo esc_url($blog_url); ?>">Blog</a></li>
          <li><a href="<?php echo esc_url($home . '#contacto'); ?>">Contacto</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Programas</h4>
        <ul>
          <li><a href="<?php echo esc_url($home . '#cursos'); ?>">Kids</a></li>
          <li><a href="<?php echo esc_url($home . '#cursos'); ?>">Teens</a></li>
          <li><a href="<?php echo esc_url($home . '#cursos'); ?>">Adultos</a></li>
          <li><a href="<?php echo esc_url($home . '#cursos'); ?>">Business English</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Contacto</h4>
        <ul>
          <li><a href="mailto:info@ourfutureinstitute.com">info@ourfutureinstitute.com</a></li>
          <li><a href="tel:+541140000000">+54 11 4000-0000</a></li>
          <li><a href="<?php echo esc_url($home . '#contacto'); ?>">Av. Siempre Viva 1234, CABA</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?php echo esc_html(date('Y')); ?> Our Future Institute. Todos los derechos reservados.</span>
      <div class="footer-bottom-links">
        <a href="#">Términos</a>
        <a href="#">Privacidad</a>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
