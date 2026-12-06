<form class="card" method="post"><input type="hidden" name="accion" value="portada"><?= campoCsrf() ?>
<?php for ($i = 0; $i < 2; $i++): $p = $c['portada'][$i]; $fp = fotoPortada($i); ?>
  <h3>Foto <?= $i + 1 ?> de la portada</h3>
  <img class="portada-foto" src="<?= esc($fp[0]) ?>" alt="" width="400" height="225">
  <label class="btn o mt subir-una" data-accion="foto_portada" data-i="<?= $i ?>">Cambiar foto <?= $i + 1 ?><input type="file" accept="image/*" hidden></label>
  <div class="estado" hidden></div>
  <label>Título (blanco)<input name="titulo<?= $i ?>" maxlength="60" value="<?= esc($p['titulo']) ?>" required></label>
  <label>Segunda línea (amarilla)<input name="linea2<?= $i ?>" maxlength="60" value="<?= esc($p['linea2']) ?>"></label>
  <label>Texto<textarea name="texto<?= $i ?>" maxlength="250" rows="3"><?= esc($p['texto']) ?></textarea></label>
  <?php if ($i === 0): ?><hr><?php endif; ?>
<?php endfor; ?>
  <button class="btn">Guardar textos</button>
</form>
<p class="ayuda">Use fotos acostadas (horizontales). La foto 1 es la primera que ve la gente.</p>
