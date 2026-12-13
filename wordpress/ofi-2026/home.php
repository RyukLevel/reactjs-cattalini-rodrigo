<?php get_header(); ?>

<main id="contenido">
  <section class="ofi-page-hero">
    <div class="ofi-container">
      <p class="ofi-eyebrow">Novedades</p>
      <h1>Novedades del instituto</h1>
      <p class="ofi-lead">Noticias, comunicados y eventos de Our Future Institute.</p>
    </div>
  </section>

  <section class="ofi-container ofi-blog">
    <div class="ofi-filters" role="group" aria-label="Filtrar por categoría">
      <button type="button" class="ofi-filter is-active" data-filter="all" aria-pressed="true">Todas</button>
      <button type="button" class="ofi-filter" data-filter="noticias" aria-pressed="false">Noticias</button>
      <button type="button" class="ofi-filter" data-filter="comunicados" aria-pressed="false">Comunicados</button>
      <button type="button" class="ofi-filter" data-filter="eventos" aria-pressed="false">Eventos</button>
    </div>

    <div class="ofi-post-grid" id="ofiPostGrid">
      <?php /* Sin JavaScript se muestra la lista normal de WordPress. */ ?>
      <?php if (have_posts()) : while (have_posts()) : the_post(); get_template_part('parts/tarjeta'); endwhile; endif; ?>
    </div>
    <p class="ofi-empty" id="ofiPostEmpty" hidden>Todavía no hay novedades en esta categoría.</p>
  </section>
</main>

<?php get_footer(); ?>
