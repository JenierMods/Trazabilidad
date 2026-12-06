<?php require_once __DIR__ . '/config.php'; ?>
</main>

<footer><div class="wrap">
  <div class="g">
    <div>
      <a class="marca" href="/"><?= logo(44) ?><span><b style="font-size:1.1rem">Jenier</b><small>Trazabilidad Bovina</small></span></a>
      <p style="margin-top:12px"><?= esc(NOMBRE) ?>, técnico veterinario. <?= hab('Operador de trazabilidad bovina habilitado por el IPSA (N.º ' . esc(HABILITACION) . ')', 'Servicio de trazabilidad bovina') ?>, con atención en toda Nicaragua.</p>
    </div>
    <div><h4>Servicios</h4><ul><?php foreach (array_slice(SERVICIOS, 0, 5) as $s): ?><li><a href="/#servicios"><?= esc($s[1]) ?></a></li><?php endforeach; ?></ul></div>
    <div><h4>Contacto</h4><ul>
      <li><a href="<?= esc(wa()) ?>" target="_blank" rel="noopener">WhatsApp: <?= esc(TELEFONO_VER) ?></a></li>
      <li><a href="tel:+<?= esc(WHATSAPP) ?>">Llamar: <?= esc(TELEFONO_VER) ?></a></li>
      <li><a href="/#cobertura">Toda Nicaragua</a></li>
    </ul></div>
  </div>
  <p class="aviso">Servicio independiente<?= hab(' de un operador habilitado por el', ', no pertenece al') ?> Instituto de Protección y Sanidad Agropecuaria (IPSA). Esta página no es del IPSA. El código de finca lo genera el sistema oficial del IPSA; la carta de venta y la guía de movimiento (GUMA) las emite la alcaldía.</p>
  <p class="aviso" style="border:0;margin-top:6px;padding-top:0">Fotos: ganado Brahman, Bernard Gagnon (dominio público, CC0) · Enchapado en manga, Loren Kerns (<a href="https://creativecommons.org/licenses/by/2.0/deed.es" target="_blank" rel="noopener license">CC BY 2.0</a>), recortada. · © <?= date('Y') ?> <?= esc(NOMBRE) ?></p>
</div></footer>

<a class="flot" href="<?= esc(wa()) ?>" target="_blank" rel="noopener" aria-label="Escribir por WhatsApp"><?= icono('wa', 32) ?></a>
</body>
</html>
