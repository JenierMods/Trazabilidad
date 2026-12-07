// Jenier · Trazabilidad Bovina
(function () {
  'use strict';
  var reducir = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Menu del celular (panel lateral)
  var menu = document.getElementById('menu'), btn = document.querySelector('.menu-btn'),
      fondo = document.querySelector('.nv-fondo'), cerrar = document.querySelector('.nv-x');
  function abrirMenu(si) {
    if (!menu) return;
    menu.classList.toggle('abierto', si);
    if (fondo) fondo.classList.toggle('on', si);
    if (btn) btn.setAttribute('aria-expanded', si ? 'true' : 'false');
    document.documentElement.style.overflow = si ? 'hidden' : '';
    if (si && cerrar) cerrar.focus();
  }
  if (btn) btn.addEventListener('click', function () { abrirMenu(true); });
  if (cerrar) cerrar.addEventListener('click', function () { abrirMenu(false); if (btn) btn.focus(); });
  if (fondo) fondo.addEventListener('click', function () { abrirMenu(false); });
  if (menu) menu.addEventListener('click', function (e) { if (e.target.closest('a')) abrirMenu(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && menu && menu.classList.contains('abierto')) abrirMenu(false); });

  // Portada: fotos que cambian solas, con flechas y puntos
  var sl = document.querySelectorAll('.sl'), pt = document.querySelectorAll('.puntos i'), k = 0, t = null;
  function ir(n) {
    if (sl.length < 2) return;
    sl[k].classList.remove('on'); if (pt[k]) pt[k].classList.remove('on');
    k = (n + sl.length) % sl.length;
    sl[k].classList.add('on'); if (pt[k]) pt[k].classList.add('on');
    reiniciar();
  }
  function reiniciar() { clearInterval(t); if (!reducir) t = setInterval(function () { ir(k + 1); }, 6500); }
  if (sl.length > 1) {
    var iz = document.querySelector('.flecha.izq'), de = document.querySelector('.flecha.der');
    if (iz) iz.addEventListener('click', function () { ir(k - 1); });
    if (de) de.addEventListener('click', function () { ir(k + 1); });
    pt.forEach(function (e, i) { e.addEventListener('click', function () { ir(i); }); });
    // Deslizar con el dedo
    var hero = document.getElementById('hero'), x0 = null;
    if (hero) {
      hero.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
      hero.addEventListener('touchend', function (e) { if (x0 === null) return; var d = e.changedTouches[0].clientX - x0; if (Math.abs(d) > 50) ir(k + (d < 0 ? 1 : -1)); x0 = null; });
    }
    document.addEventListener('visibilitychange', function () { if (document.hidden) clearInterval(t); else reiniciar(); });
    reiniciar();
  }

  // Aparecer al bajar y contadores
  var els = document.querySelectorAll('.rv');
  function contar(b) {
    var fin = +b.getAttribute('data-n'), suf = b.getAttribute('data-suf') || '';
    if (reducir) { b.textContent = fin + suf; return; }
    var t0 = performance.now();
    (function f(ahora) { var x = Math.min(1, (ahora - t0) / 1400); b.textContent = Math.round(fin * (1 - Math.pow(1 - x, 3))) + suf; if (x < 1) requestAnimationFrame(f); })(t0);
  }
  if ('IntersectionObserver' in window && !reducir) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        e.target.classList.add('vis'); io.unobserve(e.target);
        var b = e.target.querySelector('[data-n]'); if (b) contar(b);
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -30px 0px' });
    els.forEach(function (e) { io.observe(e); });
  } else {
    els.forEach(function (e) { e.classList.add('vis'); var b = e.querySelector('[data-n]'); if (b) contar(b); });
  }

  // Formulario: arma el mensaje y abre WhatsApp
  var f = document.getElementById('form-visita');
  if (f) f.addEventListener('submit', function (e) {
    e.preventDefault();
    var v = function (n) { var x = f.elements[n]; return x ? String(x.value || '').trim() : ''; };
    if (!v('nombre')) { f.elements.nombre.focus(); return; }
    var m = 'Hola, soy ' + v('nombre') + '.';
    if (v('municipio')) m += '\nMi finca está en: ' + v('municipio') + '.';
    m += '\nNecesito: ' + v('servicio') + '.';
    if (v('animales')) m += '\nCantidad de animales: ' + v('animales') + '.';
    if (v('mensaje')) m += '\n' + v('mensaje');
    window.open('https://wa.me/' + f.getAttribute('data-wa') + '?text=' + encodeURIComponent(m), '_blank', 'noopener');
  });
})();

// Galeria: abre la foto en grande sin salir de la pagina
(function () {
  var g = document.querySelector('.gal');
  if (!g || typeof HTMLDialogElement !== 'function') return;
  var d = document.createElement('dialog');
  d.className = 'visor';
  d.innerHTML = '<img alt=""><button type="button" aria-label="Cerrar">×</button>';
  document.body.appendChild(d);
  var im = d.querySelector('img');
  g.addEventListener('click', function (e) {
    var a = e.target.closest('a.ver');
    if (!a) return;
    e.preventDefault();
    im.src = a.getAttribute('href');
    im.alt = (a.querySelector('img') || {}).alt || '';
    d.showModal();
  });
  d.addEventListener('click', function () { d.close(); });
})();

// Buscador de municipio (pagina de inicio)
(function () {
  var inp = document.getElementById('bmun');
  if (!inp) return;
  var res = document.getElementById('bmun-r');
  var norm = function (t) { return t.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim(); };
  var datos = [];
  document.querySelectorAll('.munis-todos .mt > div').forEach(function (b) {
    var a = b.querySelector('a');
    b.querySelector('p').textContent.split(', ').forEach(function (m) {
      datos.push({ m: m, n: norm(m), d: a.textContent, u: a.getAttribute('href') });
    });
  });
  var el = function (tag, txt, cls) { var x = document.createElement(tag); if (txt) x.textContent = txt; if (cls) x.className = cls; return x; };
  inp.addEventListener('input', function () {
    var q = norm(inp.value);
    res.textContent = '';
    if (q.length < 2) return;
    var hay = datos.filter(function (x) { return x.n.indexOf(q) !== -1; })
      .sort(function (a, b) { return (b.n.indexOf(q) === 0) - (a.n.indexOf(q) === 0); }).slice(0, 6);
    if (!hay.length) {
      var p = el('p', 'No lo encontré en la lista, pero atiendo en toda Nicaragua. ');
      var w = el('a', 'Escríbame por WhatsApp');
      w.href = inp.getAttribute('data-wa') + encodeURIComponent(inp.value.trim());
      w.target = '_blank'; w.rel = 'noopener';
      p.appendChild(w); res.appendChild(p);
      return;
    }
    hay.forEach(function (x) {
      var a = el('a', '', 'bmun-i');
      a.href = x.u;
      a.appendChild(el('b', x.m));
      a.appendChild(el('span', 'Sí atiendo · ' + x.d + ' ›'));
      res.appendChild(a);
    });
  });
})();
