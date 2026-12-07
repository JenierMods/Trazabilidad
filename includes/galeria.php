<?php
// Galeria "Mi trabajo". Las fotos se suben y se borran desde el panel (/panel).
// Para Google, cada foto usa la nota que escribe el dueño: en el texto alternativo,
// en el pie de la foto, en el nombre del archivo y para ubicarla en su departamento.
require_once __DIR__ . '/config.php';

// Texto simple para comparar: minusculas y sin tildes
function sinTildes(string $t): string {
    $t = mb_strtolower($t, 'UTF-8');
    return strtr($t, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n']);
}

// "Enchapado en Río Blanco" -> "enchapado-en-rio-blanco"
function slugTexto(string $t, int $max = 60): string {
    $s = trim(preg_replace('/[^a-z0-9]+/', '-', sinTildes($t)), '-');
    return trim(substr($s, 0, $max), '-');
}

// Busca en la nota un municipio o departamento. Devuelve el slug del departamento o ''.
function lugarDeNota(string $nota): string {
    static $nombres = null;
    if ($nombres === null) {
        $nombres = [];
        foreach (MUNICIPIOS as $slug => $lista) {
            foreach ($lista as $m) {
                // "Bilwi (Puerto Cabezas)" cuenta como "bilwi" y como "puerto cabezas"
                foreach (preg_split('/\s*[()]\s*/', $m, -1, PREG_SPLIT_NO_EMPTY) as $n) $nombres[sinTildes($n)] = $slug;
            }
            $nombres[sinTildes(DEPARTAMENTOS[$slug][0])] ??= $slug;
        }
        $nombres['raccn'] = 'costa-caribe-norte';
        $nombres['raccs'] = 'costa-caribe-sur';
        // Primero los nombres largos: "Santa María de Pantasma" antes que "Santa María"
        uksort($nombres, fn($a, $b) => strlen($b) <=> strlen($a));
    }
    $t = ' ' . preg_replace('/[^a-z0-9]+/', ' ', sinTildes($nota)) . ' ';
    // Junta todos los lugares nombrados (sin encimarse) con su posicion en el texto
    $hallados = [];
    foreach ($nombres as $n => $slug) {
        $buscar = ' ' . trim(preg_replace('/[^a-z0-9]+/', ' ', (string)$n)) . ' ';
        $pos = strpos($t, $buscar);
        if ($pos === false) continue;
        $t = substr_replace($t, ' ' . str_repeat('#', strlen($buscar) - 2) . ' ', $pos, strlen($buscar));
        $hallados[$pos] = [$slug, sinTildes(DEPARTAMENTOS[$slug][0]) === (string)$n];
    }
    if (!$hallados) return '';
    ksort($hallados);
    // Si nombra un departamento, manda ese ("Finca La Libertad, Río Blanco, Matagalpa").
    // Si no, el ultimo lugar: el nombre de la finca suele ir antes que el municipio.
    $elegido = null;
    foreach ($hallados as [$slug, $esDepto]) if ($esDepto) $elegido = $slug;
    $elegido ??= end($hallados)[0];
    return isset(deptosActivos()[$elegido]) ? $elegido : '';
}

// Departamento de una foto: el que eligio en el panel o, si dejo "Automatico", el de la nota
function lugarFoto(array $f): string {
    $d = (string)($f['depto'] ?? '');
    if ($d !== '') return isset(deptosActivos()[$d]) ? $d : '';
    return lugarDeNota((string)($f['nota'] ?? ''));
}

// Direccion de la foto con la nota en el nombre (el .htaccess la lleva al archivo real)
function fotoUrl(array $f, string $tam): string {
    $s = slugTexto((string)($f['nota'] ?? ''));
    return '/fotos/trabajo/' . ($s !== '' ? $s . '-' : '') . $f['id'] . '-' . $tam . '.jpg';
}

function fechaCorta(string $iso): string {
    $t = strtotime($iso);
    if (!$t) return '';
    $m = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    return date('j', $t) . ' ' . $m[(int)date('n', $t) - 1] . ' ' . date('Y', $t);
}

function fotoHtml(array $f, bool $enlaceLugar = true): string {
    $nota = trim((string)($f['nota'] ?? ''));
    $alt = $nota !== '' ? $nota : 'Trabajo de trazabilidad bovina en finca';
    $lugar = lugarFoto($f);
    $info = [];
    if ($lugar !== '' && $enlaceLugar) $info[] = '<a href="/trazabilidad-bovina/' . $lugar . '">' . esc(DEPARTAMENTOS[$lugar][0]) . '</a>';
    if (($fe = fechaCorta((string)($f['fecha'] ?? ''))) !== '') $info[] = '<time datetime="' . esc(substr((string)$f['fecha'], 0, 10)) . '">' . $fe . '</time>';
    return '<figure><a class="ver" href="' . esc(fotoUrl($f, 'g')) . '"><img src="' . esc(fotoUrl($f, 'm')) . '" width="' . (int)($f['mw'] ?? 700) . '" height="' . (int)($f['mh'] ?? 700)
        . '" alt="' . esc($alt) . '" loading="lazy" decoding="async"></a><figcaption>' . esc($nota !== '' ? $nota : 'Trabajo en finca')
        . ($info ? '<small>' . implode(' · ', $info) . '</small>' : '') . '</figcaption></figure>';
}

// Fotos de un departamento (elegido o segun la nota), o todas si $depto es ''
function fotosDe(string $depto = ''): array {
    $f = fotosLista();
    return $depto === '' ? $f : array_values(array_filter($f, fn($x) => lugarFoto($x) === $depto));
}

function rejillaFotos(array $fotos, bool $enlaceLugar = true): string {
    $h = '<div class="gal n' . min(count($fotos), 3) . '">';
    foreach ($fotos as $f) $h .= fotoHtml($f, $enlaceLugar);
    return $h . '</div>';
}

function bloqueGaleria(int $max = 12, string $depto = ''): string {
    $fotos = fotosDe($depto);
    if (!$fotos) return '';
    $titulo = 'Mi trabajo' . ($depto !== '' ? (strpos($depto, 'costa-caribe') === 0 ? ' en la ' : ' en ') . DEPARTAMENTOS[$depto][0] : '');
    $mostradas = array_slice($fotos, 0, $max);
    $h = '<section id="trabajo" class="sec-trabajo"><div class="wrap"><div class="tit"><h2>' . esc($titulo) . '</h2></div>'
        . rejillaFotos($mostradas, $depto === '');
    $total = count(fotosLista());
    if ($total > count($mostradas)) $h .= '<p class="mas"><a class="btn btn-v" href="/trabajo">Ver todas las fotos (' . $total . ')</a></p>';
    return $h . '</div></section>';
}
