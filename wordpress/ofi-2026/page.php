<?php get_header(); ?>

<main id="contenido">
  <?php while (have_posts()) : the_post(); ?>
    <section class="ofi-page-hero">
      <div class="ofi-container<?php echo (int) get_option('wp_page_for_privacy_policy') === get_the_ID() ? ' ofi-container--narrow' : ''; ?>">
        <h1><?php the_title(); ?></h1>
      </div>
    </section>
    <div class="ofi-container ofi-prose ofi-blocks<?php echo (int) get_option('wp_page_for_privacy_policy') === get_the_ID() ? ' ofi-container--narrow' : ''; ?>">
      <?php the_content(); ?>
    </div>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
