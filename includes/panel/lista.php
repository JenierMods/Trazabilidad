<?php
$def = LISTAS[$tipo];
$l = $c[$tipo];
$e = $_GET['e'] ?? null;
$editando = $e === 'nuevo' || (is_string($e) && ctype_digit($e) && isset($l[(int)$e]));
?>
<?php if ($editando): $it = $e === 'nuevo' ? [] : $l[(int)$e]; ?>
<form class="card" method="post"><input type="hidden" name="accion" value="lista_guardar"><?= campoCsrf() ?>
  <input type="hidden" name="lista" value="<?= esc($tipo) ?>"><input type="hidden" name="n" value="<?= $e === 'nuevo' ? '' : (int)$e ?>">
  <h3><?= $e === 'nuevo' ? esc($def['nuevo']) : 'Editar' ?></h3>
  <?php foreach ($def['campos'] as $k => [$et, $max, $tc]): $val = (string)($it[$k] ?? ''); ?>
    <?php if ($tc === 'select'): ?>
      <span class="et"><?= esc($et) ?></span><div class="iconos">
      <?php foreach (ICONOS_SERVICIO as $ik => $in): ?><label><input type="radio" name="<?= $k ?>" value="<?= $ik ?>"<?= ($val ?: 'arete') === $ik ? ' checked' : '' ?>><span title="<?= esc($in) ?>"><?= icono($ik, 22) ?></span></label><?php endforeach; ?>
      </div>
    <?php elseif ($tc === 'textarea'): ?>
      <label><?= esc($et) ?><textarea name="<?= $k ?>" maxlength="<?= $max ?>" rows="4" required><?= esc($val) ?></textarea></label>
    <?php else: ?>
      <label><?= esc($et) ?><input name="<?= $k ?>" maxlength="<?= $max ?>" value="<?= esc($val) ?>" required></label>
    <?php endif; ?>
  <?php endforeach; ?>
  <button class="btn">Guardar</button>
  <a class="btn o mt" href="/panel/?s=<?= esc($tipo) ?>">Cancelar</a>
</form>
<?php else: ?>
<?php if ($tipo === 'antes'): $fa = fotoAntes(); ?>
<div class="card centro">
  <img class="portada-foto" src="<?= esc($fa[0]) ?>" alt="" width="400" height="225">
  <label class="btn o mt subir-una" data-accion="foto_antes">Cambiar la foto de esta sección<input type="file" accept="image/*" hidden></label>
  <div class="estado" hidden></div>
</div>
<?php endif; ?>
<div class="card">
<?php if (!$l): ?><p class="ayuda">No hay ninguno.<?= $tipo === 'antes' ? ' La sección no se muestra en la página.' : ($tipo === 'pasos' ? ' La sección “Cómo funciona” no se muestra en la página.' : '') ?></p><?php endif; ?>
<?php foreach ($l as $i => $it): [$r1, $r2] = $def['res']; ?>
  <div class="it">
    <div class="it-t"><b><?= esc($it[$r1] ?? '') ?></b><?php if ($r2): ?><p><?= esc(mb_strimwidth((string)($it[$r2] ?? ''), 0, 90, '…')) ?></p><?php endif; ?></div>
    <div class="ac">
      <?php foreach (['arriba' => '&#8593;', 'abajo' => '&#8595;'] as $dir => $fl): if (($dir === 'arriba' && $i === 0) || ($dir === 'abajo' && $i === count($l) - 1)) { echo '<span class="vacio"></span>'; continue; } ?>
        <form method="post"><input type="hidden" name="accion" value="lista_mover"><?= campoCsrf() ?><input type="hidden" name="lista" value="<?= esc($tipo) ?>"><input type="hidden" name="n" value="<?= $i ?>"><input type="hidden" name="dir" value="<?= $dir ?>"><button class="mov" aria-label="Mover <?= $dir ?>"><?= $fl ?></button></form>
      <?php endforeach; ?>
      <a class="ed" href="/panel/?s=<?= esc($tipo) ?>&amp;e=<?= $i ?>">Editar</a>
      <form method="post" data-confirmar="¿Quitar “<?= esc($it[$r1] ?? '') ?>” de su página?"><input type="hidden" name="accion" value="lista_quitar"><?= campoCsrf() ?><input type="hidden" name="lista" value="<?= esc($tipo) ?>"><input type="hidden" name="n" value="<?= $i ?>"><button class="qt">Quitar</button></form>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php if (count($l) < $def['max']): ?><a class="btn o" href="/panel/?s=<?= esc($tipo) ?>&amp;e=nuevo">+ <?= esc($def['nuevo']) ?></a><?php endif; ?>
<p class="ayuda mt">Use las flechas para cambiar el orden.</p>
<?php endif; ?>
