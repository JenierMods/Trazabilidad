<?php
// Galeria "Mi trabajo".
// Para agregar fotos: subalas a la carpeta /fotos (en Hostinger, Administrador de archivos).
// La pagina crea sola una copia liviana en /fotos/min (sin datos de ubicacion del celular)
// y muestra primero las mas nuevas. Si la carpeta esta vacia, la seccion no aparece.
// Consejo: ponga a la foto un nombre que la describa, por ejemplo
// "enchapado-boaco.jpg"; ese nombre se usa como descripcion para Google.
require_once __DIR__ . '/config.php';

const FOTOS_DIR = __DIR__ . '/../fotos';

// Crea la copia liviana (maximo 1000 px, JPG) y quita los datos ocultos de la foto
function fotoMin(string $orig, string $dest): bool {
    if (!function_exists('imagecreatefromstring')) return false;
    @ini_set('memory_limit', '256M');
    $img = @imagecreatefromstring((string)@file_get_contents($orig));
    if (!$img) return false;
    // Fotos del celular que vienen giradas
    if (function_exists('exif_read_data') && preg_match('/\.jpe?g$/i', $orig)) {
        $o = (int)(@exif_read_data($orig)['Orientation'] ?? 1);
        $giro = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($giro) { $r = imagerotate($img, $giro, 0); if ($r) { imagedestroy($img); $img = $r; } }
    }
    $w = imagesx($img); $h = imagesy($img);
    $f = min(1, 1000 / max($w, $h));
    $nw = max(1, (int)round($w * $f)); $nh = max(1, (int)round($h * $f));
    $out = imagecreatetruecolor($nw, $nh);
    imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
    imagecopyresampled($out, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
    imageinterlace($out, true);
    $ok = imagejpeg($out, $dest, 80);
    imagedestroy($img); imagedestroy($out);
    return $ok;
}

function fotosTrabajo(int $max = 12): array {
    if (!is_dir(FOTOS_DIR)) return [];
    $min = FOTOS_DIR . '/min';
    if (!is_dir($min)) @mkdir($min, 0755);
    $lista = [];
    foreach (scandir(FOTOS_DIR) ?: [] as $a) {
        if (!preg_match('/^([A-Za-z0-9][A-Za-z0-9 _.\-]{0,90})\.(jpe?g|png|webp)$/i', $a, $m)) continue;
        $lista[] = [$a, $m[1], (int)@filemtime(FOTOS_DIR . '/' . $a)];
    }
    usort($lista, fn($x, $y) => $y[2] <=> $x[2]);
    $fotos = []; $hechas = 0;
    foreach ($lista as [$a, $base, $t]) {
        if (count($fotos) >= $max) break;
        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($base)), '-') ?: 'foto';
        $dest = $min . '/' . $slug . '.jpg';
        if (!is_file($dest) || filemtime($dest) < $t) {
            if ($hechas >= 3) continue;   // las demas se preparan en la siguiente visita
            $hechas++;
            if (!fotoMin(FOTOS_DIR . '/' . $a, $dest)) continue;
        }
        $tam = @getimagesize($dest);
        if (!$tam) continue;
        $alt = preg_match('/^(img|dsc|pxl|whatsapp|foto|image)/i', $base) || !preg_match('/[a-z]{4,}/i', $base)
            ? 'Trabajo de trazabilidad bovina'
            : ucfirst(trim(preg_replace('/[-_ ]+/', ' ', preg_replace('/\d{6,}/', '', $base))));
        $fotos[] = ['/fotos/min/' . $slug . '.jpg?v=' . filemtime($dest), $tam[0], $tam[1], $alt];
    }
    return $fotos;
}

function bloqueGaleria(): string {
    $fotos = fotosTrabajo();
    if (!$fotos) return '';
    $h = '<section id="trabajo"><div class="wrap"><div class="tit rv"><h2>Mi trabajo</h2><p>Fotos de visitas a fincas.</p></div><div class="gal">';
    foreach ($fotos as $i => [$src, $w, $hh, $alt]) {
        $h .= '<a class="rv" href="' . esc($src) . '"' . ($i % 3 ? ' style="transition-delay:.' . ($i % 3) . 's"' : '') . '><img src="' . esc($src) . '" width="' . $w . '" height="' . $hh . '" alt="' . esc($alt) . '" loading="lazy" decoding="async"></a>';
    }
    return $h . '</div></div></section>';
}
