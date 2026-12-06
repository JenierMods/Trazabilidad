<?php $fotos = fotosLista(); ?>
<div class="card">
  <label>Nota para las fotos que va a subir (opcional)<input id="nota" maxlength="120" placeholder="Ejemplo: Enchapado en Boaco"><span class="ayuda">Ayuda a que Google encuentre sus fotos.</span></label>
  <label class="btn" id="subir-varias">+ Tomar o escoger fotos<input type="file" accept="image/*" multiple hidden></label>
  <div id="progreso" hidden><b id="prog-txt"></b><div class="barra"><i id="prog-barra"></i></div><span class="ayuda" id="prog-ayuda">No cierre esta página hasta que termine.</span></div>
</div>
<h2>Publicadas (<?= count($fotos) ?>)</h2>
<?php if (!$fotos): ?><p class="ayuda">Todavía no hay fotos. Las que suba aparecen en su página en la sección “Mi trabajo”.</p><?php endif; ?>
<div class="gal">
<?php foreach ($fotos as $f): ?>
  <div class="gal-it">
    <a href="/fotos/trabajo/<?= $f['id'] ?>-g.jpg" target="_blank" rel="noopener"><img src="/fotos/trabajo/<?= $f['id'] ?>-m.jpg" alt="<?= esc($f['nota'] ?? '') ?>" loading="lazy" width="200" height="200"></a>
    <form method="post" data-confirmar="¿Borrar esta foto de su página?"><input type="hidden" name="accion" value="borrar_foto"><?= campoCsrf() ?><input type="hidden" name="id" value="<?= $f['id'] ?>"><button class="borrar">Borrar</button></form>
  </div>
<?php endforeach; ?>
</div>
