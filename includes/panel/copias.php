<?php
$copias = glob(datosDir() . '/copias/contenido-*.json') ?: [];
rsort($copias);
?>
<p class="ayuda">Cada vez que guarda un cambio, queda una copia de cómo estaba antes. Si se equivocó, toque <b>Volver a esta</b>. Las fotos no cambian con esto, solo los textos y datos.</p>
<div class="card">
<?php if (!$copias): ?><p class="ayuda">Todavía no hay copias. Aparecen cuando guarde su primer cambio.</p><?php endif; ?>
<?php foreach (array_slice($copias, 0, 40) as $f): $b = basename($f); $t = DateTime::createFromFormat('Ymd-His', substr($b, 10, 15)); ?>
  <div class="it"><div class="it-t"><b><?= $t ? esc($t->format('d/m/Y')) . ' a las ' . esc($t->format('g:i a')) : esc($b) ?></b></div>
    <div class="ac"><form method="post" data-confirmar="¿Volver la página a como estaba en esta fecha?"><input type="hidden" name="accion" value="restaurar"><?= campoCsrf() ?><input type="hidden" name="copia" value="<?= esc($b) ?>"><button class="ed">Volver a esta</button></form></div></div>
<?php endforeach; ?>
</div>
