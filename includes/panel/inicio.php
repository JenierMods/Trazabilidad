<?php $sub = ['fotos' => 'Subir, editar, borrar', 'datos' => 'N.º IPSA, WhatsApp', 'yo' => 'Su foto y su texto', 'portada' => 'Títulos y fotos grandes',
    'servicios' => 'Agregar, editar, ordenar', 'pasos' => 'Los pasos del servicio', 'preguntas' => 'Agregar, editar, borrar', 'antes' => 'Requisitos y su foto', 'cobertura' => 'Departamentos',
    'clave' => 'Cambiarla', 'copias' => 'Deshacer cambios']; ?>
<h2>¿Qué quiere cambiar?</h2>
<div class="tiles">
<?php foreach ($secciones as $k => $t): ?>
  <a class="tile" href="/panel/?s=<?= $k ?>"><i><?= iconoPanel($k) ?></i><?= esc($t) ?><small><?= esc($sub[$k]) ?></small></a>
<?php endforeach; ?>
</div>
<a class="btn o mt" href="/" target="_blank" rel="noopener">Ver mi página</a>
