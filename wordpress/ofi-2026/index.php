<?php get_header(); ?>

<main id="contenido">
  <section class="ofi-page-hero">
    <div class="ofi-container">
      <h1>
        <?php
        if (is_search()) {
            printf('Resultados para “%s”', esc_html(get_search_query()));
        } elseif (is_archive()) {
            echo esc_html(wp_strip_all_tags(get_the_archive_title()));
        } elseif (is_404()) {
            echo 'Página no encontrada';
        } else {
            echo 'Novedades';
        }
        ?>
      </h1>
    </div>
  </section>

  <section class="ofi-container ofi-blog">
    <?php if (have_posts()) : ?>
      <div class="ofi-post-grid">
        <?php while (have_posts()) : the_post(); get_template_part('parts/tarjeta'); endwhile; ?>
      </div>
      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <p class="ofi-empty">No encontramos lo que buscabas. <a href="<?php echo esc_url(home_url('/')); ?>">Volver al inicio</a>.</p>
    <?php endif; ?>
  </section>
</main>

<?php get_footer(); ?>
