<form class="card" method="post"><input type="hidden" name="accion" value="datos"><?= campoCsrf() ?>
  <label>Número de habilitación del IPSA<input name="habilitacion" maxlength="30" value="<?= esc($c['habilitacion']) ?>"><span class="ayuda">Si lo deja vacío, la página no dice “habilitado”.</span></label>
  <label class="sw"><span>Es un número de prueba<span class="ayuda">Mientras esté marcado, Google no guarda su página.</span></span><input type="checkbox" name="hab_prueba" value="1"<?= $c['hab_prueba'] ? ' checked' : '' ?>><i></i></label>
  <hr>
  <label>WhatsApp (con 505 adelante)<input name="whatsapp" inputmode="numeric" maxlength="20" value="<?= esc($c['whatsapp']) ?>" required><span class="ayuda">Ejemplo: 50588887777. A este número llegan los mensajes de la página.</span></label>
  <label>Teléfono como se muestra<input name="telefono_ver" maxlength="30" value="<?= esc($c['telefono_ver']) ?>" required></label>
  <label>Su título<input name="titulo_prof" maxlength="60" value="<?= esc($c['titulo_prof']) ?>" required><span class="ayuda">Ejemplo: Técnico veterinario, Médico veterinario.</span></label>
  <hr>
  <label>Código de Google Search Console<input name="google_verif" maxlength="300" value="<?= esc($c['google_verif']) ?>" autocomplete="off"><span class="ayuda">Opcional. Pegue aquí la etiqueta “meta” que le da Google para comprobar que la página es suya.</span></label>
  <button class="btn">Guardar cambios</button>
</form>
