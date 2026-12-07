// Panel privado: achica las fotos en el telefono antes de subirlas, sube varias con
// barra de avance y reintentos, y pide confirmacion antes de borrar.
(function () {
  'use strict';
  var CSRF = document.body.getAttribute('data-csrf') || '';
  var MAX = 1600;

  // Mostrar u ocultar contrasenas
  document.querySelectorAll('.ver-clave').forEach(function (c) {
    c.addEventListener('change', function () {
      c.closest('form').querySelectorAll('input[type=password],input[data-era-clave]').forEach(function (i) {
        i.setAttribute('data-era-clave', '1'); i.type = c.checked ? 'text' : 'password';
      });
    });
  });

  // Confirmar antes de borrar o restaurar
  document.querySelectorAll('form[data-confirmar]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!window.confirm(f.getAttribute('data-confirmar'))) e.preventDefault(); });
  });

  // Achica la foto (maximo 1600 px) y la convierte a JPG. Si no se puede, manda la original.
  function achicar(file) {
    return new Promise(function (ok) {
      if (!/^image\//.test(file.type) || /gif/.test(file.type)) return ok(file);
      var listo = function (src) {
        var w = src.width, h = src.height, f = Math.min(1, MAX / Math.max(w, h));
        var cv = document.createElement('canvas');
        cv.width = Math.round(w * f); cv.height = Math.round(h * f);
        var cx = cv.getContext('2d');
        cx.fillStyle = '#fff'; cx.fillRect(0, 0, cv.width, cv.height);
        cx.drawImage(src, 0, 0, cv.width, cv.height);
        cv.toBlob(function (b) { ok(b && b.size < file.size ? b : file); }, 'image/jpeg', 0.86);
      };
      if (window.createImageBitmap) {
        createImageBitmap(file, { imageOrientation: 'from-image' }).then(listo, function () { porImg(); });
      } else porImg();
      function porImg() {
        var u = URL.createObjectURL(file), im = new Image();
        im.onload = function () { listo(im); URL.revokeObjectURL(u); };
        im.onerror = function () { URL.revokeObjectURL(u); ok(file); };
        im.src = u;
      }
    });
  }

  function enviar(blob, campos, intentos) {
    var fd = new FormData();
    fd.append('csrf', CSRF);
    Object.keys(campos).forEach(function (k) { fd.append(k, campos[k]); });
    fd.append('foto', blob, 'foto.jpg');
    return fetch('/panel/?ajax=1', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.json().catch(function () { return { error: 'El servidor no respondió bien.' }; }).then(function (d) { d.http = r.status; return d; }); })
      .catch(function () { return { error: 'Sin conexión.', red: true }; })
      .then(function (d) {
        if (d.ok || intentos <= 1 || (d.http && d.http < 500 && !d.red)) return d;
        return new Promise(function (r) { setTimeout(r, 2500); }).then(function () { return enviar(blob, campos, intentos - 1); });
      });
  }

  // Varias fotos de trabajo
  var multi = document.querySelector('#subir-varias input');
  if (multi) multi.addEventListener('change', function () {
    var files = Array.prototype.slice.call(multi.files || []);
    if (!files.length) return;
    var caja = document.getElementById('progreso'), txt = document.getElementById('prog-txt'),
        barra = document.getElementById('prog-barra'), ayuda = document.getElementById('prog-ayuda');
    var nota = (document.getElementById('nota') || {}).value || '';
    var depto = (document.getElementById('depto') || {}).value || '';
    caja.hidden = false; multi.disabled = true;
    var bien = 0, mal = [], i = 0;
    function sig() {
      if (i >= files.length) {
        txt.textContent = 'Listo: ' + bien + ' de ' + files.length + ' fotos subidas.';
        barra.style.width = '100%';
        ayuda.textContent = mal.length ? 'No se pudieron subir ' + mal.length + ': ' + mal.join(' / ') : 'Ya se ven en su página.';
        setTimeout(function () { if (!mal.length) location.href = '/panel/?s=fotos&ok=guardado'; else multi.disabled = false; }, mal.length ? 0 : 1200);
        return;
      }
      txt.textContent = 'Subiendo ' + (i + 1) + ' de ' + files.length + '…';
      barra.style.width = Math.round(i / files.length * 100) + '%';
      var f = files[i++];
      achicar(f).then(function (b) { return enviar(b, { accion: 'subir_foto', nota: nota, depto: depto }, 3); })
        .then(function (d) { if (d.ok) bien++; else mal.push((d.error || 'Error') + ' (' + f.name + ')'); sig(); });
    }
    sig();
  });

  // Una sola foto (su foto o las de portada)
  document.querySelectorAll('.subir-una').forEach(function (lab) {
    var inp = lab.querySelector('input'), est = lab.parentNode.querySelector('.estado');
    inp.addEventListener('change', function () {
      var f = inp.files && inp.files[0];
      if (!f) return;
      est.hidden = false; est.textContent = 'Subiendo foto…'; inp.disabled = true;
      var campos = { accion: lab.getAttribute('data-accion') };
      if (lab.hasAttribute('data-i')) campos.i = lab.getAttribute('data-i');
      achicar(f).then(function (b) { return enviar(b, campos, 3); }).then(function (d) {
        if (d.ok) { est.textContent = 'Foto cambiada.'; location.href = location.pathname + location.search.replace(/&?ok=[^&]*/, '') + (location.search ? '&' : '?') + 'ok=guardado'; }
        else { est.textContent = d.error || 'No se pudo subir.'; inp.disabled = false; }
      });
    });
  });
})();
