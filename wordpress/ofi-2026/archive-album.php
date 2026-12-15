<?php
get_header();

$years = [];
foreach ($wp_query->posts as $album) {
    $years[get_the_date('Y', $album)] = true;
}
krsort($years);
$tipos = get_terms(['taxonomy' => 'tipo_album', 'hide_empty' => true]);
if (is_wp_error($tipos)) {
    $tipos = [];
}
?>

<main id="contenido">
  <section class="ofi-page-hero">
    <div class="ofi-container">
      <p class="ofi-eyebrow">Galería</p>
      <h1>Galería</h1>
      <p class="ofi-lead">Momentos de clases, actos, exámenes y eventos del instituto.</p>
    </div>
  </section>

  <section class="ofi-container ofi-gallery">
    <?php if (have_posts()) : ?>
      <div class="gl-filters-row">
        <?php if (count($tipos) > 1) : ?>
          <div>
            <span class="gl-filters-label">Tipo</span>
            <div class="gl-filters" role="group" aria-label="Filtrar por tipo" data-gl-group="tipo">
              <button type="button" class="gl-chip is-active" data-f="all" aria-pressed="true">Todas</button>
              <?php foreach ($tipos as $t) : ?>
                <button type="button" class="gl-chip" data-f="<?php echo esc_attr($t->slug); ?>" aria-pressed="false"><?php echo esc_html($t->name); ?></button>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
        <?php if (count($years) > 1) : ?>
          <div>
            <span class="gl-filters-label">Año</span>
            <div class="gl-filters" role="group" aria-label="Filtrar por año" data-gl-group="anio">
              <button type="button" class="gl-chip is-active" data-f="all" aria-pressed="true">Todos</button>
              <?php foreach (array_keys($years) as $y) : ?>
                <button type="button" class="gl-chip" data-f="<?php echo esc_attr($y); ?>" aria-pressed="false"><?php echo esc_html($y); ?></button>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <div class="gl-grid" id="glAlbums">
        <?php while (have_posts()) : the_post();
          $tipo  = ofi_album_tipo();
          $count = ofi_album_count();
        ?>
          <article class="gl-card" data-tipo="<?php echo esc_attr($tipo ? $tipo->slug : ''); ?>" data-anio="<?php echo esc_attr(get_the_date('Y')); ?>">
            <a class="gl-card__link" href="<?php the_permalink(); ?>">
              <span class="gl-card__cover"><?php echo ofi_album_cover(); ?></span>
              <span class="gl-card__body">
                <span class="gl-card__meta">
                  <?php if ($tipo) : ?><span class="ofi-tag"><?php echo esc_html($tipo->name); ?></span><?php endif; ?>
                  <span><?php echo esc_html(get_the_date('F Y')); ?></span>
                </span>
                <h2><?php the_title(); ?></h2>
                <?php if ($count) : ?><span class="gl-card__count"><?php echo esc_html($count . ($count === 1 ? ' foto' : ' fotos')); ?></span><?php endif; ?>
              </span>
            </a>
          </article>
        <?php endwhile; ?>
      </div>
      <p class="ofi-empty" id="glEmpty" hidden>No hay álbumes con esa combinación todavía.</p>
    <?php else : ?>
      <p class="ofi-empty">Muy pronto vamos a compartir las fotos de nuestras clases y eventos.</p>
    <?php endif; ?>
  </section>
</main>

<?php get_footer(); ?>
