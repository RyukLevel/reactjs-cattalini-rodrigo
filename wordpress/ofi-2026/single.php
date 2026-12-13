<?php get_header(); ?>

<main id="contenido">
  <?php while (have_posts()) : the_post(); ?>
    <?php $cats = get_the_category(); ?>
    <article>
      <header class="ofi-page-hero">
        <div class="ofi-container ofi-container--narrow">
          <p class="ofi-eyebrow"><?php echo $cats ? esc_html($cats[0]->name) : 'Noticias'; ?> · <?php echo esc_html(get_the_date('j \d\e F \d\e Y')); ?></p>
          <h1><?php the_title(); ?></h1>
        </div>
      </header>

      <div class="ofi-container ofi-container--narrow">
        <?php if (has_post_thumbnail()) : ?>
          <div class="ofi-single-cover"><?php the_post_thumbnail('large'); ?></div>
        <?php endif; ?>
        <div class="ofi-prose ofi-blocks">
          <?php the_content(); ?>
        </div>
        <p class="ofi-back"><a href="<?php echo esc_url(ofi_blog_url()); ?>">← Volver a novedades</a></p>
      </div>
    </article>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
