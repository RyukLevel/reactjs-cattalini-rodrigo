<?php $cats = get_the_category(); ?>
<article class="ofi-post-card">
  <a class="ofi-post-card__cover" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
    <?php if (has_post_thumbnail()) : ?>
      <?php the_post_thumbnail('medium_large'); ?>
    <?php else : ?>
      <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/escudo-ofi.svg'); ?>" alt="" class="ofi-post-card__placeholder">
    <?php endif; ?>
  </a>
  <div class="ofi-post-card__body">
    <p class="ofi-post-card__meta">
      <span class="ofi-tag"><?php echo $cats ? esc_html($cats[0]->name) : 'Noticias'; ?></span>
      <span><?php echo esc_html(get_the_date('j \d\e F \d\e Y')); ?></span>
    </p>
    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
  </div>
</article>
