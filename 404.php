<?php
require_once __DIR__ . '/includes/config.php';
// Direcciones que no existen (por ejemplo las de la pagina anterior): 410 = ya no existe,
// asi Google las quita mas rapido. Si la llama otra pagina del sitio, queda en 404.
if (!headers_sent()) http_response_code((($_SERVER['REDIRECT_STATUS'] ?? '') === '404') ? 410 : 404);
$titulo = 'Página no encontrada | Jenier · Trazabilidad Bovina';
$descripcion = 'La página que busca no existe.';
$ruta = '/';
$noindex = true;
require __DIR__ . '/includes/header.php';
?>
<div class="err wrap">
  <b>404</b>
  <h1 style="font-size:1.6rem;margin:12px 0 8px">Esta página no existe</h1>
  <p style="color:var(--gris);margin-bottom:22px">Puede que el enlace esté mal escrito o que la página se haya movido.</p>
  <a class="btn btn-v" href="/">Ir al inicio</a>
  <a class="btn btn-c" href="<?= esc(wa()) ?>" target="_blank" rel="noopener" style="margin-left:6px"><?= icono('wa', 18) ?>Escribir por WhatsApp</a>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
