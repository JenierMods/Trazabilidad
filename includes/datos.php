<?php
// Datos que se cambian desde el panel (/panel). Se guardan en archivos JSON en una
// carpeta privada, fuera de public_html cuando el hosting lo permite.
// No hace falta base de datos.

const RAIZ = __DIR__ . '/..';

// Carpeta privada: primero intenta fuera de public_html; si no se puede, usa /datos
// dentro del sitio, protegida con .htaccess (nadie la puede abrir desde internet).
function datosDir(): string {
    static $dir = null;
    if ($dir !== null) return $dir;
    $fuera = dirname(realpath(RAIZ) ?: RAIZ) . '/datos-traza';
    if ((@is_dir($fuera) || @mkdir($fuera, 0700)) && @is_writable($fuera)) return $dir = $fuera;
    $dentro = RAIZ . '/datos';
    if (!@is_dir($dentro)) @mkdir($dentro, 0700);
    if (!is_file($dentro . '/.htaccess')) @file_put_contents($dentro . '/.htaccess', "Require all denied\n");
    return $dir = $dentro;
}

function leerJson(string $nombre, $def = []) {
    $f = datosDir() . '/' . $nombre;
    if (!is_file($f)) return $def;
    $d = json_decode((string)@file_get_contents($f), true);
    return is_array($d) ? $d : $def;
}

// Escribe de forma segura: primero a un archivo temporal y luego lo reemplaza
function escribirJson(string $nombre, array $datos): bool {
    $f = datosDir() . '/' . $nombre;
    $tmp = $f . '.' . bin2hex(random_bytes(4)) . '.tmp';
    $j = json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    if ($j === false || @file_put_contents($tmp, $j, LOCK_EX) === false) return false;
    @chmod($tmp, 0600);
    return @rename($tmp, $f);
}

// Bloqueo para que dos cambios al mismo tiempo no se pisen
function conCandado(callable $fn) {
    $h = @fopen(datosDir() . '/.candado', 'c');
    if ($h) flock($h, LOCK_EX);
    try { return $fn(); } finally { if ($h) { flock($h, LOCK_UN); fclose($h); } }
}

// Contenido que viene de fabrica. Lo guardado en el panel tiene prioridad.
function contenidoBase(): array {
    return [
        'habilitacion' => '00000',
        'hab_prueba'   => true,
        'whatsapp'     => '50577530939',
        'telefono_ver' => '+505 7753 0939',
        'titulo_prof'  => 'Técnico veterinario',
        'yo_texto'     => 'Llego a su finca para colocar los aretes oficiales a su ganado y registrarlo en el sistema, para que pueda venderlo y movilizarlo sin problemas.',
        'yo_puntos'    => ['Atención directa, sin intermediarios', 'Precio claro antes de cada visita', 'Servicio en toda Nicaragua'],
        'yo_foto'      => '',
        'portada'      => [
            ['titulo' => 'Areteo de su ganado', 'linea2' => 'en toda Nicaragua', 'texto' => 'Trazabilidad bovina: coloco los aretes oficiales, repongo los perdidos y registro su ganado en el sistema del IPSA, en su finca.', 'foto' => ''],
            ['titulo' => 'Su ganado identificado', 'linea2' => 'y en regla', 'texto' => 'Coloco el par de aretes oficiales y reporto cada animal al IPSA en el plazo que pide la norma.', 'foto' => ''],
        ],
        'servicios' => [
            ['icono' => 'arete',    'titulo' => 'Areteo de ganado',        'texto' => 'Enchapado: colocación del par de aretes oficiales en su finca y registro de cada animal en el sistema.'],
            ['icono' => 'repone',   'titulo' => 'Reposición de aretes',    'texto' => 'Si un animal perdió la bandera o el botón, se repone y no pierde su trazabilidad.'],
            ['icono' => 'mas',      'titulo' => 'Registro de nacimientos', 'texto' => 'Aretes y registro para sus terneros, desde los seis meses de edad o antes si salen de la finca.'],
            ['icono' => 'menos',    'titulo' => 'Reporte de bajas',        'texto' => 'Reporte de animales muertos, consumidos o perdidos, para tener su inventario al día.'],
            ['icono' => 'finca',    'titulo' => 'Registro de su finca',    'texto' => 'Inscripción de su finca en el sistema para obtener su código (CUE).'],
            ['icono' => 'traspaso', 'titulo' => 'Traspasos y movimientos', 'texto' => 'Reporte al sistema de los traslados de animales entre fincas.'],
        ],
        'preguntas' => [
            ['pregunta' => '¿Qué es la trazabilidad bovina?', 'respuesta' => 'Es el sistema que permite seguir a cada animal desde la finca donde nació, en sus ventas y traslados, hasta el matadero. Cada animal lleva un par de aretes oficiales (chapas) con un número único y queda registrado en el sistema nacional del IPSA.'],
            ['pregunta' => '¿Por qué tengo que aretear (enchapar) mi ganado?', 'respuesta' => 'La norma pide identificar al ganado con el par de aretes oficiales desde los seis meses de edad. Para venderlo, movilizarlo o llevarlo al matadero, cada animal debe llevar sus dos aretes y estar registrado.'],
            ['pregunta' => '¿Qué pasa si mi animal perdió un arete?', 'respuesta' => 'Si perdió solo uno, se repone y el animal no pierde su trazabilidad. Si perdió los dos y no se puede comprobar cuál era su número, se identifica como animal nuevo.'],
            ['pregunta' => '¿Cuánto cuesta el servicio?', 'respuesta' => 'Depende de la cantidad de animales y de la zona. Escríbame por WhatsApp y le confirmo el precio antes de la visita.'],
            ['pregunta' => '¿Atiende en mi municipio?', 'respuesta' => 'Sí, atiendo en los 153 municipios de Nicaragua, también en las comarcas. Coordinamos la fecha según la zona, y si hay varias fincas cercanas se organiza una sola visita.'],
            ['pregunta' => '¿Usted es del IPSA?', 'respuesta' => 'No. Soy un técnico independiente, no trabajo para el IPSA.'],
        ],
        'pasos' => [
            ['titulo' => 'Me escribe por WhatsApp', 'texto' => 'Cuántos animales tiene y dónde está su finca.'],
            ['titulo' => 'Coordinamos la visita', 'texto' => 'Acordamos el día y le confirmo el precio antes de ir.'],
            ['titulo' => 'Trabajo en su finca', 'texto' => 'Coloco los aretes y tomo los datos de cada animal.'],
            ['titulo' => 'Registro oficial', 'texto' => 'Reporto todo al sistema del IPSA en el plazo que pide la norma.'],
        ],
        'antes_foto' => '',
        'antes' => [['texto' => 'Cédula del dueño'], ['texto' => 'Código de la finca (CUE) o documento de la propiedad'], ['texto' => 'Matrícula de fierro'], ['texto' => 'Cartas de venta de los animales comprados'], ['texto' => 'Ganado reunido en el corral o la manga']],
        'deptos_off' => [],
        'google_verif' => '',
    ];
}

function contenido(): array {
    static $c = null;
    if ($c === null) $c = migrarTextos(array_replace(contenidoBase(), leerJson('contenido.json')));
    return $c;
}

// Cambio de "enchapado" a "areteo" (dic. 2026): cambia solo los textos que siguen
// exactamente como venian de fabrica. Lo que el dueno haya escrito distinto no se toca.
// Se guarda en el archivo la proxima vez que se guarde algo desde el panel.
function migrarTextos(array $c): array {
    if (($c['portada'][0]['titulo'] ?? '') === 'Enchapado de su ganado') $c['portada'][0]['titulo'] = 'Areteo de su ganado';
    foreach ((array)$c['servicios'] as $i => $sv) {
        if (!is_array($sv) || ($sv['titulo'] ?? '') !== 'Enchapado de ganado') continue;
        $c['servicios'][$i]['titulo'] = 'Areteo de ganado';
        if (($sv['texto'] ?? '') === 'Colocación del par de aretes oficiales en su finca y registro de cada animal en el sistema.')
            $c['servicios'][$i]['texto'] = 'Enchapado: colocación del par de aretes oficiales en su finca y registro de cada animal en el sistema.';
    }
    foreach ((array)$c['preguntas'] as $i => $pr) {
        if (is_array($pr) && ($pr['pregunta'] ?? '') === '¿Por qué tengo que enchapar mi ganado?') $c['preguntas'][$i]['pregunta'] = '¿Por qué tengo que aretear (enchapar) mi ganado?';
        // Decia "habilitado" sin tener todavia el numero: se cambia hasta que ponga su numero en el panel
        if (is_array($pr) && ($pr['respuesta'] ?? '') === 'No. Soy un operador independiente habilitado por el IPSA para hacer la trazabilidad de su ganado.' && trim((string)($c['habilitacion'] ?? '')) === '')
            $c['preguntas'][$i]['respuesta'] = 'No. Soy un técnico independiente, no trabajo para el IPSA.';
    }
    return $c;
}

// Guarda el contenido y deja una copia del anterior (se guardan las ultimas 40)
function guardarContenido(array $nuevo): bool {
    return conCandado(function () use ($nuevo) {
        $dir = datosDir();
        if (!is_dir($dir . '/copias')) @mkdir($dir . '/copias', 0700);
        if (is_file($dir . '/contenido.json')) {
            @copy($dir . '/contenido.json', $dir . '/copias/contenido-' . date('Ymd-His') . '-' . bin2hex(random_bytes(2)) . '.json');
            $copias = glob($dir . '/copias/contenido-*.json') ?: [];
            sort($copias);
            foreach (array_slice($copias, 0, max(0, count($copias) - 40)) as $v) @unlink($v);
        }
        return escribirJson('contenido.json', $nuevo);
    });
}

// Fotos de trabajo: [{id, nota, w, h, fecha}], la mas nueva primero
function fotosLista(): array {
    return array_values(array_filter(leerJson('fotos.json'), fn($f) => is_array($f) && isset($f['id']) && preg_match('/^[a-f0-9]{12}$/', $f['id'])));
}
