<?php
$fotos = fotosLista();
$por = 60; $paginas = max(1, (int)ceil(count($fotos) / $por));
$activos = deptosActivos();
// Lista de departamentos; si la foto tiene uno que ya apago, se muestra igual para no perderlo
$opciones = function (string $sel) use ($activos): string {
    $h = '<option value="">Automático</option>';
    if ($sel !== '' && !isset($activos[$sel]) && isset(DEPARTAMENTOS[$sel])) $h .= '<option value="' . $sel . '" selected>' . esc(DEPARTAMENTOS[$sel][0]) . ' (apagado)</option>';
    foreach ($activos as $k => $d) $h .= '<option value="' . $k . '"' . ($k === $sel ? ' selected' : '') . '>' . esc($d[0]) . '</option>';
    return $h;
};
$pag = is_string($_GET['pag'] ?? null) && ctype_digit($_GET['pag']) ? max(1, min($paginas, (int)$_GET['pag'])) : 1;
?>
<div class="card">
  <label>Nota para las fotos que va a subir (opcional)<input id="nota" maxlength="120" placeholder="Ejemplo: Enchapado de terneros en Río Blanco, Matagalpa"><span class="ayuda">Escriba qué hizo y en qué municipio. Así Google encuentra sus fotos.</span></label>
  <label>Departamento<select id="depto"><?= $opciones('') ?></select><span class="ayuda">“Automático” lo saca de la nota. Si elige uno, la foto sale también en la página de ese departamento.</span></label>
  <label class="btn" id="subir-varias">+ Tomar o escoger fotos<input type="file" accept="image/*" multiple hidden></label>
  <div id="progreso" hidden><b id="prog-txt"></b><div class="barra"><i id="prog-barra"></i></div><span class="ayuda" id="prog-ayuda">No cierre esta página hasta que termine.</span></div>
</div>
<h2>Publicadas (<?= count($fotos) ?>)</h2>
<?php if (!$fotos): ?><p class="ayuda">Todavía no hay fotos. Las que suba aparecen en su página en la sección “Mi trabajo”.</p><?php endif; ?>
<div class="fotos-l">
<?php foreach (array_slice($fotos, ($pag - 1) * $por, $por) as $f): $lugar = lugarFoto($f); $elegido = (string)($f['depto'] ?? ''); ?>
  <div class="foto-it">
    <a href="<?= esc(fotoUrl($f, 'g')) ?>" target="_blank" rel="noopener"><img src="/fotos/trabajo/<?= $f['id'] ?>-m.jpg" alt="<?= esc($f['nota'] ?? '') ?>" loading="lazy" width="200" height="150"></a>
    <div class="foto-d">
      <form method="post"><input type="hidden" name="accion" value="nota_foto"><?= campoCsrf() ?><input type="hidden" name="id" value="<?= $f['id'] ?>"><input type="hidden" name="pag" value="<?= $pag ?>">
        <label>Nota<input name="nota" maxlength="120" value="<?= esc($f['nota'] ?? '') ?>" placeholder="Qué hizo y en qué municipio"></label>
        <label>Departamento<select name="depto"><?= $opciones($elegido) ?></select></label>
        <?php if ($lugar !== ''): ?><span class="sale si">&#10003; Sale en verde: <?= esc(DEPARTAMENTOS[$lugar][0]) ?><?= $elegido !== '' ? ' (elegido por usted)' : '' ?></span>
        <?php elseif ($elegido !== ''): ?><span class="sale no">Ese departamento está apagado: solo sale en la página principal. Elija otro o actívelo en Cobertura.</span>
        <?php else: ?><span class="sale no">Sin departamento: solo sale en la página principal. Escriba el municipio en la nota o elíjalo arriba.</span><?php endif; ?>
        <?php if (($fe = fechaCorta((string)($f['fecha'] ?? ''))) !== ''): ?><span class="ayuda">Subida el <?= $fe ?></span><?php endif; ?>
        <button class="btn btn-sec">Guardar</button>
      </form>
      <form method="post" data-confirmar="¿Borrar esta foto de su página?"><input type="hidden" name="accion" value="borrar_foto"><?= campoCsrf() ?><input type="hidden" name="id" value="<?= $f['id'] ?>"><input type="hidden" name="pag" value="<?= $pag ?>"><button class="borrar">Borrar foto</button></form>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php if ($paginas > 1): ?><div class="paginas"><?php for ($i = 1; $i <= $paginas; $i++): ?><a href="/panel/?s=fotos&amp;pag=<?= $i ?>"<?= $i === $pag ? ' class="on"' : '' ?>><?= $i ?></a><?php endfor; ?></div><?php endif; ?>
