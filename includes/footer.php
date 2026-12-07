<?php require_once __DIR__ . '/config.php'; ?>
</main>

<footer><div class="wrap">
  <div class="g">
    <div>
      <a class="marca" href="/"><?= logo(44) ?><span><b style="font-size:1.1rem">Trazabilidad Bovina</b><small><?= esc(NOMBRE) ?></small></span></a>
      <p style="margin-top:12px"><?= esc(NOMBRE) ?>, <?= esc(mb_strtolower(TITULO_PROF)) ?>. <?= hab('Operador de trazabilidad bovina habilitado por el IPSA (N.º ' . esc(HABILITACION) . ')', 'Servicio de trazabilidad bovina') ?>, con atención en toda Nicaragua.</p>
    </div>
    <div><h2>Servicios</h2><ul><?php foreach (array_slice(servicios(), 0, 5) as $s): ?><li><a href="/#servicios"><?= esc($s[1]) ?></a></li><?php endforeach; ?></ul></div>
    <div><h2>Contacto</h2><ul>
      <li><a href="<?= esc(wa()) ?>" target="_blank" rel="noopener">WhatsApp: <?= esc(TELEFONO_VER) ?></a></li>
      <li><a href="tel:+<?= esc(WHATSAPP) ?>">Llamar: <?= esc(TELEFONO_VER) ?></a></li>
      <li><a href="/#cobertura">Toda Nicaragua</a></li>
    </ul></div>
  </div>
  <p class="aviso">Servicio independiente<?= hab(' de un operador habilitado por el', ', no pertenece al') ?> Instituto de Protección y Sanidad Agropecuaria (IPSA). Esta página no es del IPSA.</p>
  <p class="aviso" style="border:0;margin-top:6px;padding-top:0">Fotos: ganado Brahman, Bernard Gagnon (dominio público, CC0)<?php if (strpos(fotoPortada(1)[0], '/assets/') === 0 || strpos(fotoAntes()[0], '/assets/') === 0): ?> · Enchapado en manga, Loren Kerns (<a href="https://creativecommons.org/licenses/by/2.0/deed.es" target="_blank" rel="noopener license">CC BY 2.0</a>), recortada<?php endif; ?>. · © <?= date('Y') ?> <?= esc(NOMBRE) ?></p>
</div></footer>

<a class="flot" href="<?= esc(wa()) ?>" target="_blank" rel="noopener" aria-label="Escribir por WhatsApp"><?= icono('wa', 32) ?></a>
</body>
</html>
