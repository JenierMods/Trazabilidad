<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/bloques.php';
require_once __DIR__ . '/includes/galeria.php';
$titulo = 'Enchapador y areteo de ganado en Nicaragua | Trazabilidad bovina';
$descripcion = 'Enchapado y areteo de ganado con aretes oficiales (chapas), reposición y registro en el sistema del IPSA. ' . hab('Operador habilitado', TITULO_PROF) . ' en los 153 municipios de Nicaragua.';
$ruta = '/';
$activo = 'inicio';
$foto_principal = true;
$precarga = fotoPortada(0)[0];
$ld = preguntas() ? [ldPreguntas()] : [];
require __DIR__ . '/includes/header.php';
?>
<?php $por = contenido()['portada']; $fp0 = fotoPortada(0); $fp1 = fotoPortada(1); ?>
<div class="hero" id="hero" aria-roledescription="carrusel" aria-label="Presentación">
  <div class="sl on">
    <img src="<?= esc($fp0[0]) ?>" srcset="<?= esc($fp0[0]) ?> 900w, <?= esc($fp0[1]) ?> 1600w" sizes="100vw" width="<?= $fp0[2] ?>" height="<?= $fp0[3] ?>" alt="<?= esc($por[0]['titulo'] . ' ' . $por[0]['linea2']) ?>" fetchpriority="high">
    <div class="cap wrap"><h1 class="anim"><?= esc($por[0]['titulo']) ?><span><?= esc($por[0]['linea2']) ?></span></h1>
      <p class="anim d1"><?= esc($por[0]['texto']) ?></p>
      <div class="btns anim d2"><a class="btn btn-c" href="<?= esc(wa('Hola, quiero agendar una visita para trazabilidad de mi ganado.')) ?>" target="_blank" rel="noopener"><?= icono('wa', 18) ?>Agendar por WhatsApp</a><a class="btn btn-v" href="#servicios">Ver servicios</a></div></div>
  </div>
  <div class="sl">
    <img src="<?= esc($fp1[0]) ?>" srcset="<?= esc($fp1[0]) ?> 900w, <?= esc($fp1[1]) ?> 1600w" sizes="100vw" width="<?= $fp1[2] ?>" height="<?= $fp1[3] ?>" alt="<?= esc($por[1]['titulo'] . ' ' . $por[1]['linea2']) ?>" loading="lazy">
    <div class="cap wrap"><p class="h1 anim"><?= esc($por[1]['titulo']) ?><span><?= esc($por[1]['linea2']) ?></span></p>
      <p class="anim d1"><?= esc($por[1]['texto']) ?></p>
      <div class="btns anim d2"><a class="btn btn-c" href="<?= esc(wa()) ?>" target="_blank" rel="noopener"><?= icono('wa', 18) ?>Escribir ahora</a></div></div>
  </div>
  <button class="flecha izq ic" type="button" aria-label="Foto anterior"><?= icono('izq', 20) ?></button>
  <button class="flecha der ic" type="button" aria-label="Foto siguiente"><?= icono('der', 20) ?></button>
  <div class="puntos" aria-hidden="true"><i class="on"></i><i></i></div>
</div>

<?php $fy = fotoYo(); $c = contenido(); ?>
<section class="yo-sec"><div class="wrap foto-txt yo-g">
  <figure class="yo rv iz"><img src="<?= esc($fy[0]) ?>" srcset="<?= esc($fy[0]) ?> 480w, <?= esc($fy[1]) ?> 800w" sizes="(min-width:800px) 380px, 90vw" width="480" height="600" alt="<?= esc(NOMBRE . ', ' . mb_strtolower(TITULO_PROF)) ?>">
    <figcaption><b><?= esc(NOMBRE) ?></b><?= hab('Operador habilitado por el IPSA · N.º ' . esc(HABILITACION), esc(TITULO_PROF)) ?></figcaption></figure>
  <div class="rv de"><h2>Quién lo atiende</h2>
    <p style="color:var(--gris)">Soy <?= esc(NOMBRE) ?>, <?= esc(mb_strtolower(TITULO_PROF)) ?><?= hab(' y operador de trazabilidad habilitado por el IPSA', '') ?>. Muchos productores me buscan como enchapador de ganado. <?= esc($c['yo_texto']) ?></p>
    <ul class="lst">
      <?php if (habilitado()): ?><li><span class="ic"><?= icono('check', 13) ?></span>Operador habilitado por el IPSA (N.º <?= esc(HABILITACION) ?>)</li><?php endif; ?>
      <?php foreach ((array)$c['yo_puntos'] as $x): if (trim((string)$x) === '') continue; ?><li><span class="ic"><?= icono('check', 13) ?></span><?= esc($x) ?></li><?php endforeach; ?>
    </ul></div>
</div></section>

<div class="band"><div class="wrap rv"><h2>Trazabilidad <span>bovina.</span></h2><small><?= esc(TITULO_PROF) ?> · Toda Nicaragua</small></div></div>

<?= bloqueServicios() ?>
<?= bloqueNumeros() ?>
<?= bloquePasos() ?>
<?= bloqueGaleria() ?>
<?= bloqueAntes() ?>

<?= bloqueCobertura() ?>
<?= bloquePreguntas() ?>
<?= bloqueContacto() ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
