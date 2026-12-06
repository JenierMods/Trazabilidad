<?php
// /trabajo: todas las fotos de trabajo, de 24 en 24
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/galeria.php';
$fotos = fotosLista();
if (!$fotos) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$por = 24;
$paginas = (int)ceil(count($fotos) / $por);
$p = max(1, (int)($_GET['p'] ?? 1));
if ($p > $paginas) { http_response_code(404); require __DIR__ . '/404.php'; exit; }
$titulo = 'Fotos de mi trabajo' . ($p > 1 ? ' (página ' . $p . ')' : '') . ' | Trazabilidad bovina - Jenier';
$descripcion = 'Fotos de visitas a fincas: enchapado de ganado, reposición de aretes y registro de bovinos en Nicaragua.';
$ruta = '/trabajo' . ($p > 1 ? '?p=' . $p : '');
require __DIR__ . '/includes/header.php';
?>
<section><div class="wrap">
  <nav class="migas" aria-label="Ruta" style="color:var(--gris);margin-bottom:14px"><a href="/">Inicio</a> › Mi trabajo</nav>
  <div class="tit"><h1 style="font-size:1.8rem">Mi trabajo</h1><p><?= count($fotos) ?> fotos de visitas a fincas.</p></div>
  <div class="gal">
  <?php foreach (array_slice($fotos, ($p - 1) * $por, $por) as $i => $f) echo fotoHtml($f, $i); ?>
  </div>
  <?php if ($paginas > 1): ?><nav class="paginas" aria-label="Páginas">
    <?php for ($i = 1; $i <= $paginas; $i++): ?><a href="/trabajo<?= $i > 1 ? '?p=' . $i : '' ?>"<?= $i === $p ? ' class="on" aria-current="page"' : '' ?>><?= $i ?></a><?php endfor; ?>
  </nav><?php endif; ?>
  <p style="text-align:center;margin-top:28px"><a class="btn btn-c" href="<?= esc(wa()) ?>" target="_blank" rel="noopener"><?= icono('wa', 18) ?>Agendar por WhatsApp</a></p>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
