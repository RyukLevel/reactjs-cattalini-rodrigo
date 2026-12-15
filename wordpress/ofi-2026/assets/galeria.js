/* Galería: filtros por tipo y año, y visor de fotos del álbum. */
(function () {
  'use strict';

  /* ---------- Filtros (página Galería) ---------- */
  var cards = document.querySelectorAll('#glAlbums .gl-card');
  if (cards.length) {
    var sel = { tipo: 'all', anio: 'all' };
    var empty = document.getElementById('glEmpty');
    document.querySelectorAll('[data-gl-group]').forEach(function (group) {
      var buttons = group.querySelectorAll('.gl-chip');
      buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          buttons.forEach(function (b) { b.classList.remove('is-active'); b.setAttribute('aria-pressed', 'false'); });
          btn.classList.add('is-active');
          btn.setAttribute('aria-pressed', 'true');
          sel[group.getAttribute('data-gl-group')] = btn.getAttribute('data-f');
          var visible = 0;
          cards.forEach(function (card) {
            var ok = (sel.tipo === 'all' || card.getAttribute('data-tipo') === sel.tipo) &&
                     (sel.anio === 'all' || card.getAttribute('data-anio') === sel.anio);
            card.hidden = !ok;
            if (ok) { visible++; }
          });
          if (empty) { empty.hidden = visible > 0; }
        });
      });
    });
  }

  /* ---------- Visor de fotos (cada álbum) ---------- */
  var album = document.querySelector('.ofi-album');
  if (!album) { return; }

  var imgs = Array.prototype.slice.call(album.querySelectorAll('img'));
  if (!imgs.length) { return; }

  var title = album.getAttribute('data-album-title') || '';
  var current = 0;
  var opener = null;

  var box = document.createElement('div');
  box.className = 'gl-lb';
  box.setAttribute('role', 'dialog');
  box.setAttribute('aria-modal', 'true');
  box.setAttribute('aria-label', 'Fotos del álbum');
  box.innerHTML =
    '<button type="button" class="gl-lb__close" aria-label="Cerrar">✕</button>' +
    '<button type="button" class="gl-lb__prev" aria-label="Foto anterior">‹</button>' +
    '<img alt="">' +
    '<button type="button" class="gl-lb__next" aria-label="Foto siguiente">›</button>' +
    '<div class="gl-lb__cap" aria-live="polite"></div>';
  document.body.appendChild(box);

  var big = box.querySelector('img');
  var cap = box.querySelector('.gl-lb__cap');
  var closeBtn = box.querySelector('.gl-lb__close');

  function src(img) {
    var a = img.closest('a');
    if (a && /\.(jpe?g|png|webp|gif|avif)(\?|$)/i.test(a.getAttribute('href') || '')) {
      return a.getAttribute('href');
    }
    // Usa la versión más grande que WordPress generó para esa foto.
    var set = img.getAttribute('srcset') || img.getAttribute('data-srcset') || '';
    var best = '', bestW = 0;
    set.split(',').forEach(function (part) {
      var bits = part.trim().split(/\s+/);
      var w = parseInt(bits[1], 10) || 0;
      if (bits[0] && w > bestW) { bestW = w; best = bits[0]; }
    });
    return best || img.currentSrc || img.src;
  }

  function show(i) {
    current = (i + imgs.length) % imgs.length;
    big.src = src(imgs[current]);
    big.alt = imgs[current].alt || title;
    cap.textContent = (title ? title + ' · ' : '') + (current + 1) + ' de ' + imgs.length;
  }

  function open(i) {
    opener = document.activeElement;
    show(i);
    box.classList.add('is-open');
    document.body.classList.add('gl-lb-open');
    closeBtn.focus();
  }

  function close() {
    box.classList.remove('is-open');
    document.body.classList.remove('gl-lb-open');
    big.removeAttribute('src');
    if (opener && opener.focus) { opener.focus(); }
  }

  imgs.forEach(function (img, i) {
    img.setAttribute('tabindex', '0');
    img.setAttribute('role', 'button');
    img.addEventListener('click', function (e) { e.preventDefault(); open(i); });
    img.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(i); }
    });
  });

  closeBtn.addEventListener('click', close);
  box.querySelector('.gl-lb__prev').addEventListener('click', function () { show(current - 1); });
  box.querySelector('.gl-lb__next').addEventListener('click', function () { show(current + 1); });
  box.addEventListener('click', function (e) { if (e.target === box) { close(); } });
  document.addEventListener('keydown', function (e) {
    if (!box.classList.contains('is-open')) { return; }
    if (e.key === 'Escape') { close(); }
    if (e.key === 'ArrowLeft') { show(current - 1); }
    if (e.key === 'ArrowRight') { show(current + 1); }
    if (e.key === 'Tab') {
      var f = box.querySelectorAll('button');
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
})();
