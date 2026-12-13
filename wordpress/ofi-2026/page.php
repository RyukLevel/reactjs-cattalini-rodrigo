<?php get_header(); ?>

<main id="contenido">
  <?php while (have_posts()) : the_post(); ?>
    <section class="ofi-page-hero">
      <div class="ofi-container">
        <h1><?php the_title(); ?></h1>
      </div>
    </section>
    <div class="ofi-container ofi-prose ofi-blocks">
      <?php the_content(); ?>
    </div>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
