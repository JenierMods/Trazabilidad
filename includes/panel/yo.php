<?php $fy = fotoYo(); ?>
<div class="card centro">
  <img class="yo-foto" src="<?= esc($fy[0]) ?>?v=<?= time() ?>" alt="Su foto actual" width="200" height="250">
  <label class="btn mt subir-una" data-accion="foto_yo">Cambiar mi foto<input type="file" accept="image/*" hidden></label>
  <p class="ayuda">Use una foto donde se le vea bien la cara, de pie o de medio cuerpo.</p>
  <div class="estado" hidden></div>
</div>
<form class="card" method="post"><input type="hidden" name="accion" value="yo"><?= campoCsrf() ?>
  <label>Texto sobre usted<textarea name="yo_texto" maxlength="600" rows="5" required><?= esc($c['yo_texto']) ?></textarea><span class="ayuda">Va después de “Soy <?= esc(NOMBRE) ?>, <?= esc(mb_strtolower(TITULO_PROF)) ?>…”.</span></label>
  <label>Puntos con visto bueno (uno por línea)<textarea name="yo_puntos" rows="4"><?= esc(implode("\n", (array)$c['yo_puntos'])) ?></textarea><span class="ayuda">El de “Operador habilitado por el IPSA” se pone solo.</span></label>
  <button class="btn">Guardar cambios</button>
</form>
