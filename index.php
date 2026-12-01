<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/bloques.php';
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

<div class="intro wrap rv">
  <p>Soy <?= esc(NOMBRE) ?>, técnico veterinario<?= hab(' y operador de trazabilidad habilitado por el IPSA', ' y estudiante de cuarto año de Medicina Veterinaria') ?>. Llego a su finca para identificar su ganado con los aretes oficiales y registrarlo en el sistema nacional, para que pueda venderlo y movilizarlo sin problemas.</p>
  <div class="btns"><a class="btn btn-o" href="#como">Cómo funciona</a><a class="btn btn-o" href="#preguntas">Preguntas frecuentes</a></div>
</div>

<div class="band"><div class="wrap rv"><h2>Trazabilidad <span>bovina.</span></h2><small>Técnico veterinario · Toda Nicaragua</small></div></div>

<?= bloqueServicios() ?>
<?= bloqueNumeros() ?>
<?= bloquePasos() ?>
<?= bloqueAntes() ?>

<section style="padding-top:0"><div class="wrap foto-txt">
  <div class="rv iz"><h2>Sobre mí</h2>
    <p style="color:var(--gris)">Soy <?= esc(NOMBRE) ?>, técnico veterinario y estudiante de cuarto año de Medicina Veterinaria. Trabajo con productores para que su ganado esté identificado y registrado como lo pide la norma, sin complicaciones.</p>
    <ul class="lst">
      <?php if (habilitado()): ?><li><span class="ic"><?= icono('check', 13) ?></span>Operador habilitado por el IPSA (N.º <?= esc(HABILITACION) ?>)</li><?php endif; ?>
      <li><span class="ic"><?= icono('check', 13) ?></span>Atención directa, sin intermediarios</li>
      <li><span class="ic"><?= icono('check', 13) ?></span>Precio claro antes de cada visita</li>
      <li><span class="ic"><?= icono('check', 13) ?></span>Servicio en toda Nicaragua</li>
    </ul></div>
  <img class="rv de" src="/assets/img/ganado-potrero-900.jpg" width="900" height="600" alt="Ganado Brahman en el potrero" loading="lazy">
</div></section>

<?= bloqueCobertura() ?>
<?= bloquePreguntas() ?>
<?= bloqueContacto() ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
