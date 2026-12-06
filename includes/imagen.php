<?php
// Procesa una foto subida: comprueba que sea una imagen real, la endereza,
// la achica y la guarda de nuevo como JPG limpio (sin ubicacion ni datos ocultos).
// Devuelve [ancho, alto] de la version grande, o un texto de error.

function procesarFoto(string $origen, array $salidas) {
    if (!function_exists('imagecreatefromstring')) return 'El servidor no puede procesar fotos (falta GD).';
    $info = @getimagesize($origen);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) return 'El archivo no es una foto válida.';
    if ($info[0] * $info[1] > 50000000) return 'La foto es demasiado grande.';
    @ini_set('memory_limit', '512M');
    $img = @imagecreatefromstring((string)file_get_contents($origen));
    if (!$img) return 'No se pudo abrir la foto.';
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $o = (int)(@exif_read_data($origen)['Orientation'] ?? 1);
        $giro = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($giro && ($r = imagerotate($img, $giro, 0))) { imagedestroy($img); $img = $r; }
    }
    $w = imagesx($img); $h = imagesy($img);
    $tam = null;
    foreach ($salidas as $destino => $max) {
        $f = min(1, $max / max($w, $h));
        $nw = max(1, (int)round($w * $f)); $nh = max(1, (int)round($h * $f));
        $out = imagecreatetruecolor($nw, $nh);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        imagecopyresampled($out, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imageinterlace($out, true);
        $ok = imagejpeg($out, $destino, 82);
        imagedestroy($out);
        if (!$ok) { imagedestroy($img); return 'No se pudo guardar la foto.'; }
        @chmod($destino, 0644);
        $tam = $tam ?? [$nw, $nh];
    }
    imagedestroy($img);
    return $tam;
}

// Carpeta publica de fotos (se crea sola)
function fotosDir(string $sub): string {
    $d = RAIZ . '/fotos/' . $sub;
    if (!is_dir($d)) @mkdir($d, 0755, true);
    return $d;
}
