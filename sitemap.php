<?php
// Mapa del sitio para Google: /sitemap.xml (con las fotos de trabajo de cada pagina)
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/galeria.php';
header('Content-Type: application/xml; charset=utf-8');
$fecha = date('Y-m-d', max(@filemtime(__DIR__ . '/index.php') ?: time(), @filemtime(__DIR__ . '/includes/config.php') ?: 0, @filemtime(datosDir() . '/contenido.json') ?: 0, @filemtime(datosDir() . '/fotos.json') ?: 0));
$fotos = fotosLista();
// [direccion, prioridad, fotos]
$urls = [['/', '1.0', array_slice($fotos, 0, 12)]];
foreach (array_keys(deptosActivos()) as $s) $urls[] = ['/trazabilidad-bovina/' . $s, '0.7', array_slice(fotosDe($s), 0, 6)];
if ($fotos) $urls[] = ['/trabajo', '0.6', array_slice($fotos, 0, 1000)];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
foreach ($urls as [$u, $p, $imgs]) {
    echo '  <url><loc>' . esc(SITIO_URL . $u) . '</loc><lastmod>' . $fecha . '</lastmod><priority>' . $p . '</priority>';
    foreach ($imgs as $f) echo '<image:image><image:loc>' . esc(SITIO_URL . fotoUrl($f, 'g')) . '</image:loc></image:image>';
    echo "</url>\n";
}
echo '</urlset>' . "\n";
