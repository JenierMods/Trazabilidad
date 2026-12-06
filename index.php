<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/bloques.php';
require_once __DIR__ . '/includes/galeria.php';
$titulo = 'Trazabilidad bovina en Nicaragua | Enchapado de ganado - Jenier';
$descripcion = 'Enchapado de ganado, reposición de aretes y registro de nacimientos y bajas en el sistema oficial del IPSA. Técnico veterinario con servicio en toda Nicaragua.';
$ruta = '/';
$activo = 'inicio';
$precarga = '/assets/img/ganado-potrero-900.jpg';
$ld = [ldPreguntas()];
require __DIR__ . '/includes/header.php';
?>
<div class="hero" id="hero" aria-roledescription="carrusel" aria-label="Presentación">
  <div class="sl on">
    <img src="/assets/img/ganado-potrero-900.jpg" srcset="/assets/img/ganado-potrero-900.jpg 900w, /assets/img/ganado-potrero.jpg 1600w" sizes="100vw" width="1600" height="1067" alt="Ganado bovino descansando en el potrero" fetchpriority="high">
    <div class="cap wrap"><h1 class="anim">Trazabilidad bovina<span>en toda Nicaragua</span></h1>
      <p class="anim d1">Enchapado, reposición de aretes y registro de su ganado en el sistema oficial, con técnico veterinario que llega hasta su finca.</p>
      <div class="btns anim d2"><a class="btn btn-c" href="<?= esc(wa('Hola, quiero agendar una visita para trazabilidad de mi ganado.')) ?>" target="_blank" rel="noopener"><?= icono('wa', 18) ?>Agendar por WhatsApp</a><a class="btn btn-v" href="#servicios">Ver servicios</a></div></div>
  </div>
  <div class="sl">
    <img src="/assets/img/enchapado-manga-900.jpg" srcset="/assets/img/enchapado-manga-900.jpg 900w, /assets/img/enchapado-manga.jpg 1600w" sizes="100vw" width="1600" height="921" alt="Colocación de arete a un bovino en la manga" loading="lazy">
    <div class="cap wrap"><p class="h1 anim">Su ganado identificado<span>y en regla</span></p>
      <p class="anim d1">Coloco el par de aretes oficiales y reporto cada animal al IPSA en el plazo que pide la norma.</p>
      <div class="btns anim d2"><a class="btn btn-c" href="<?= esc(wa()) ?>" target="_blank" rel="noopener"><?= icono('wa', 18) ?>Escribir ahora</a></div></div>
  </div>
  <button class="flecha izq ic" type="button" aria-label="Foto anterior"><?= icono('izq', 20) ?></button>
  <button class="flecha der ic" type="button" aria-label="Foto siguiente"><?= icono('der', 20) ?></button>
  <div class="puntos" aria-hidden="true"><i class="on"></i><i></i></div>
</div>

<section class="yo-sec"><div class="wrap foto-txt yo-g">
  <figure class="yo rv iz"><img src="/assets/img/jenier-480.jpg" srcset="/assets/img/jenier-480.jpg 480w, /assets/img/jenier-800.jpg 800w" sizes="(min-width:800px) 380px, 90vw" width="480" height="600" alt="<?= esc(NOMBRE) ?>, técnico veterinario">
    <figcaption><b><?= esc(NOMBRE) ?></b><?= hab('Operador habilitado por el IPSA · N.º ' . esc(HABILITACION), 'Técnico veterinario') ?></figcaption></figure>
  <div class="rv de"><h2>Quién lo atiende</h2>
    <p style="color:var(--gris)">Soy <?= esc(NOMBRE) ?>, técnico veterinario<?= hab(' y operador de trazabilidad habilitado por el IPSA', '') ?>. Llego a su finca para colocar los aretes oficiales a su ganado y registrarlo en el sistema, para que pueda venderlo y movilizarlo sin problemas.</p>
    <ul class="lst">
      <?php if (habilitado()): ?><li><span class="ic"><?= icono('check', 13) ?></span>Operador habilitado por el IPSA (N.º <?= esc(HABILITACION) ?>)</li><?php endif; ?>
      <li><span class="ic"><?= icono('check', 13) ?></span>Atención directa, sin intermediarios</li>
      <li><span class="ic"><?= icono('check', 13) ?></span>Precio claro antes de cada visita</li>
      <li><span class="ic"><?= icono('check', 13) ?></span>Servicio en toda Nicaragua</li>
    </ul></div>
</div></section>

<div class="band"><div class="wrap rv"><h2>Trazabilidad <span>bovina.</span></h2><small>Técnico veterinario · Toda Nicaragua</small></div></div>

<?= bloqueServicios() ?>
<?= bloqueNumeros() ?>
<?= bloquePasos() ?>
<?= bloqueGaleria() ?>
<?= bloqueAntes() ?>

<?= bloqueCobertura() ?>
<?= bloquePreguntas() ?>
<?= bloqueContacto() ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
