<form class="card" method="post" autocomplete="off"><input type="hidden" name="accion" value="clave"><?= campoCsrf() ?>
  <label>Contraseña actual<input type="password" name="actual" required autocomplete="current-password"></label>
  <label>Nueva contraseña<input type="password" name="clave" required minlength="10" autocomplete="new-password"><span class="ayuda">Mínimo 10 letras o números.</span></label>
  <label>Repita la nueva contraseña<input type="password" name="clave2" required minlength="10" autocomplete="new-password"></label>
  <label class="chk"><input type="checkbox" class="ver-clave"> Mostrar contraseñas</label>
  <button class="btn">Cambiar contraseña</button>
  <p class="ayuda mt">Al cambiarla, el panel se cierra en cualquier otro teléfono donde esté abierto.</p>
</form>
<div class="card"><h3>¿Olvidó su contraseña?</h3><p class="ayuda">En Hostinger, abra el Administrador de archivos, entre a la carpeta <b><?= esc(basename(datosDir())) ?></b> y borre el archivo <b>clave.json</b>. Luego entre a este panel: le pedirá un código nuevo que estará en esa misma carpeta, en <b>codigo-de-inicio.txt</b>.</p></div>
