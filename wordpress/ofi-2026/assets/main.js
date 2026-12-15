(function () {
  'use strict';

  // Menú del celular
  var toggle = document.getElementById('ofiMenuToggle');
  var nav = document.getElementById('ofiNav');
  if (toggle && nav) {
    var setOpen = function (open) {
      nav.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    toggle.addEventListener('click', function () {
      setOpen(!nav.classList.contains('is-open'));
    });
    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        setOpen(false);
        toggle.focus();
      }
    });
  }

  // Encabezado fijo: se agrega una sombra suave cuando se baja la página
  var header = document.querySelector('.ofi-header');
  if (header) {
    var onScroll = function () { header.classList.toggle('is-stuck', window.scrollY > 8); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // Novedades: filtro por categoría (datos que inyecta functions.php en `ofiPosts`)
  var grid = document.getElementById('ofiPostGrid');
  if (!grid || typeof window.ofiPosts === 'undefined') return;

  var empty = document.getElementById('ofiPostEmpty');
  var placeholder = (document.querySelector('.ofi-brand__shield') || {}).src || '';

  function el(tag, className, text) {
    var node = document.createElement(tag);
    if (className) node.className = className;
    if (text) node.textContent = text;
    return node;
  }

  function card(post) {
    var article = el('article', 'ofi-post-card');

    var cover = el('a', 'ofi-post-card__cover');
    cover.href = post.permalink;
    cover.tabIndex = -1;
    cover.setAttribute('aria-hidden', 'true');
    var img = el('img', post.thumbnail ? '' : 'ofi-post-card__placeholder');
    img.src = post.thumbnail || placeholder;
    img.alt = '';
    img.loading = 'lazy';
    cover.appendChild(img);

    var body = el('div', 'ofi-post-card__body');
    var meta = el('p', 'ofi-post-card__meta');
    meta.appendChild(el('span', 'ofi-tag', post.categoryLabel));
    meta.appendChild(el('span', '', post.dateLabel));
    var h2 = el('h2');
    var link = el('a', '', post.title);
    link.href = post.permalink;
    h2.appendChild(link);

    body.appendChild(meta);
    body.appendChild(h2);
    body.appendChild(el('p', '', post.excerpt));
    article.appendChild(cover);
    article.appendChild(body);
    return article;
  }

  function render(filter) {
    var list = filter === 'all' ? window.ofiPosts : window.ofiPosts.filter(function (p) {
      return p.category === filter;
    });
    grid.textContent = '';
    list.forEach(function (p) { grid.appendChild(card(p)); });
    if (empty) empty.hidden = list.length > 0;
  }

  render('all');

  document.querySelectorAll('.ofi-filter').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.ofi-filter').forEach(function (b) {
        b.classList.remove('is-active');
        b.setAttribute('aria-pressed', 'false');
      });
      btn.classList.add('is-active');
      btn.setAttribute('aria-pressed', 'true');
      render(btn.dataset.filter);
    });
  });
})();
