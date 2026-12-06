<?php
// Galeria "Mi trabajo". Las fotos se suben y se borran desde el panel (/panel).
require_once __DIR__ . '/config.php';

function fotoHtml(array $f, int $i): string {
    $id = $f['id'];
    $alt = trim((string)($f['nota'] ?? '')) ?: 'Trabajo de trazabilidad bovina';
    return '<a class="rv" href="/fotos/trabajo/' . $id . '-g.jpg"' . ($i % 3 ? ' style="transition-delay:.' . ($i % 3) . 's"' : '') . '><img src="/fotos/trabajo/' . $id . '-m.jpg" width="' . (int)($f['mw'] ?? 700) . '" height="' . (int)($f['mh'] ?? 700) . '" alt="' . esc($alt) . '" loading="lazy" decoding="async"></a>';
}

function bloqueGaleria(int $max = 12): string {
    $fotos = fotosLista();
    if (!$fotos) return '';
    $h = '<section id="trabajo"><div class="wrap"><div class="tit rv"><h2>Mi trabajo</h2><p>Fotos de visitas a fincas.</p></div><div class="gal">';
    foreach (array_slice($fotos, 0, $max) as $i => $f) $h .= fotoHtml($f, $i);
    $h .= '</div>';
    if (count($fotos) > $max) $h .= '<p style="text-align:center;margin-top:22px"><a class="btn btn-v" href="/trabajo">Ver todas las fotos (' . count($fotos) . ')</a></p>';
    return $h . '</div></section>';
}
