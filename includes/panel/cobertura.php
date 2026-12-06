<form class="card" method="post"><input type="hidden" name="accion" value="cobertura"><?= campoCsrf() ?>
  <p class="ayuda">Marque los departamentos donde atiende. Los que quite dejan de aparecer en su página.</p>
  <?php foreach (DEPARTAMENTOS as $k => [$n]): ?>
    <label class="chk fila"><input type="checkbox" name="d[]" value="<?= $k ?>"<?= in_array($k, (array)$c['deptos_off'], true) ? '' : ' checked' ?>> <?= esc($n) ?></label>
  <?php endforeach; ?>
  <button class="btn mt">Guardar cambios</button>
</form>
