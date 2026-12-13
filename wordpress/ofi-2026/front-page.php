<?php get_header(); ?>

<main id="contenido" class="ofi-front">
  <?php while (have_posts()) : the_post(); ?>
    <div class="ofi-blocks">
      <?php the_content(); ?>
    </div>
  <?php endwhile; ?>

  <?php get_template_part('parts/contacto'); ?>
</main>

<?php get_footer(); ?>
