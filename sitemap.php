<?php
// Mapa del sitio para Google: /sitemap.xml
require_once __DIR__ . '/includes/config.php';
header('Content-Type: application/xml; charset=utf-8');
$fecha = date('Y-m-d', max(@filemtime(__DIR__ . '/index.php') ?: time(), @filemtime(__DIR__ . '/includes/config.php') ?: 0, @filemtime(datosDir() . '/contenido.json') ?: 0));
$urls_extra = fotosLista() ? [['/trabajo', '0.6']] : [];
$urls = [['/', '1.0']];
foreach (array_keys(deptosActivos()) as $s) $urls[] = ['/trazabilidad-bovina/' . $s, '0.7'];
$urls = array_merge($urls, $urls_extra);
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$u, $p]) {
    echo '  <url><loc>' . esc(SITIO_URL . $u) . '</loc><lastmod>' . $fecha . '</lastmod><priority>' . $p . "</priority></url>\n";
}
echo '</urlset>' . "\n";
