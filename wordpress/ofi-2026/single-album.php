<?php get_header(); ?>

<main id="contenido">
  <?php while (have_posts()) : the_post();
    $tipo  = ofi_album_tipo();
    $count = ofi_album_count();
  ?>
    <section class="ofi-page-hero">
      <div class="ofi-container">
        <p class="gl-back"><a href="<?php echo esc_url(get_post_type_archive_link('album')); ?>">← Volver a la galería</a></p>
        <p class="gl-card__meta">
          <?php if ($tipo) : ?><span class="ofi-tag"><?php echo esc_html($tipo->name); ?></span><?php endif; ?>
          <span><?php echo esc_html(get_the_date('F Y')); ?><?php if ($count) { echo ' · ' . esc_html($count . ($count === 1 ? ' foto' : ' fotos')); } ?></span>
        </p>
        <h1><?php the_title(); ?></h1>
        <?php if (has_excerpt()) : ?><p class="ofi-lead"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
      </div>
    </section>

    <div class="ofi-container ofi-blocks ofi-album" data-album-title="<?php echo esc_attr(get_the_title()); ?>">
      <?php the_content(); ?>
    </div>

    <div class="ofi-container ofi-back">
      <a href="<?php echo esc_url(get_post_type_archive_link('album')); ?>">← Volver a la galería</a>
    </div>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
