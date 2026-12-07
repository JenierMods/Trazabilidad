<?php
$fotos = fotosLista();
$por = 60; $paginas = max(1, (int)ceil(count($fotos) / $por));
$pag = is_string($_GET['pag'] ?? null) && ctype_digit($_GET['pag']) ? max(1, min($paginas, (int)$_GET['pag'])) : 1;
?>
<div class="card">
  <label>Nota para las fotos que va a subir (opcional)<input id="nota" maxlength="120" placeholder="Ejemplo: Enchapado de terneros en Río Blanco, Matagalpa"><span class="ayuda">Escriba qué hizo y en qué municipio. Así Google encuentra sus fotos, y la foto aparece también en la página de ese departamento.</span></label>
  <label class="btn" id="subir-varias">+ Tomar o escoger fotos<input type="file" accept="image/*" multiple hidden></label>
  <div id="progreso" hidden><b id="prog-txt"></b><div class="barra"><i id="prog-barra"></i></div><span class="ayuda" id="prog-ayuda">No cierre esta página hasta que termine.</span></div>
</div>
<h2>Publicadas (<?= count($fotos) ?>)</h2>
<?php if (!$fotos): ?><p class="ayuda">Todavía no hay fotos. Las que suba aparecen en su página en la sección “Mi trabajo”.</p><?php endif; ?>
<div class="gal">
<?php foreach (array_slice($fotos, ($pag - 1) * $por, $por) as $f): ?>
  <div class="gal-it">
    <a href="/fotos/trabajo/<?= $f['id'] ?>-g.jpg" target="_blank" rel="noopener"><img src="/fotos/trabajo/<?= $f['id'] ?>-m.jpg" alt="<?= esc($f['nota'] ?? '') ?>" loading="lazy" width="200" height="200"></a>
    <form method="post" data-confirmar="¿Borrar esta foto de su página?"><input type="hidden" name="accion" value="borrar_foto"><?= campoCsrf() ?><input type="hidden" name="id" value="<?= $f['id'] ?>"><button class="borrar">Borrar</button></form>
  </div>
<?php endforeach; ?>
</div>
<?php if ($paginas > 1): ?><div class="paginas"><?php for ($i = 1; $i <= $paginas; $i++): ?><a href="/panel/?s=fotos&amp;pag=<?= $i ?>"<?= $i === $pag ? ' class="on"' : '' ?>><?= $i ?></a><?php endfor; ?></div><?php endif; ?>
