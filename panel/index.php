<?php
// Panel privado: /panel
// Desde aqui el dueno cambia fotos, datos, servicios, preguntas, etc. sin tocar codigo.
require_once __DIR__ . '/../includes/panel-auth.php';
require_once __DIR__ . '/../includes/imagen.php';
require_once __DIR__ . '/../includes/galeria.php';

// Departamento elegido para una foto: '' es "Automatico (por la nota)"
function deptoElegido(): string {
    $d = $_POST['depto'] ?? '';
    return is_string($d) && isset(DEPARTAMENTOS[$d]) ? $d : '';
}
cabecerasPanel();

$s   = is_string($_GET['s'] ?? null) ? $_GET['s'] : '';
$acc = is_string($_POST['accion'] ?? null) ? $_POST['accion'] : '';
$ajax = isset($_GET['ajax']);
$error = '';

// Listas que se editan igual (servicios, preguntas, antes de la visita)
const LISTAS = [
    'servicios' => ['titulo' => 'Servicios', 'max' => 12, 'min' => 1, 'nuevo' => 'Agregar servicio',
        'campos' => ['titulo' => ['Nombre del servicio', 80, 'input'], 'texto' => ['Descripción', 300, 'textarea'], 'icono' => ['Ícono', 0, 'select']],
        'res' => ['titulo', 'texto']],
    'preguntas' => ['titulo' => 'Preguntas frecuentes', 'max' => 15, 'min' => 0, 'nuevo' => 'Agregar pregunta',
        'campos' => ['pregunta' => ['Pregunta', 150, 'input'], 'respuesta' => ['Respuesta', 700, 'textarea']],
        'res' => ['pregunta', 'respuesta']],
    'pasos' => ['titulo' => 'Cómo funciona', 'max' => 6, 'min' => 0, 'nuevo' => 'Agregar paso',
        'campos' => ['titulo' => ['Paso', 60, 'input'], 'texto' => ['Explicación', 200, 'textarea']],
        'res' => ['titulo', 'texto']],
    'antes' => ['titulo' => 'Antes de la visita', 'max' => 10, 'min' => 0, 'nuevo' => 'Agregar requisito',
        'campos' => ['texto' => ['Requisito', 120, 'input']],
        'res' => ['texto', null]],
];

// Lee un campo del formulario solo si es texto
function pstr(string $k): string { $v = $_POST[$k] ?? ''; return is_string($v) ? $v : ''; }

function limpio($v, int $max): string {
    $v = is_string($v) ? $v : '';
    $v = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $v) ?? '';
    $v = trim(preg_replace('/\s+/u', ' ', $v) ?? '');
    return mb_substr($v, 0, $max);
}

function ir(string $sec, string $ok = '', array $extra = []): void {
    $q = array_filter(['s' => $sec, 'ok' => $ok] + $extra, fn($x) => $x !== '');
    header('Location: /panel/' . ($q ? '?' . http_build_query($q) : ''), true, 303);
    exit;
}

function json(array $d, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($d, JSON_UNESCAPED_UNICODE);
    exit;
}

function cambiar(callable $fn): bool {
    $c = contenido();
    $fn($c);
    return guardarContenido($c);
}

// Recibe una foto subida y la guarda limpia en varios tamanos
function recibirFoto(array $salidas) {
    $f = $_FILES['foto'] ?? null;
    if (!is_array($f) || is_array($f['error'] ?? null)) return 'No llegó ninguna foto.';
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) return 'La foto es demasiado pesada.';
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) return 'La foto no se pudo subir. Intente de nuevo.';
    if ($f['size'] > 25 * 1024 * 1024) return 'La foto es demasiado pesada (máximo 25 MB).';
    return procesarFoto($f['tmp_name'], $salidas);
}

// ===================== Sin contrasena creada: crearla =====================
if (!claveCreada()) {
    $codigo = codigoInicio();
    if ($acc === 'crear') {
        if (($r = bloqueoRestante()) > 0) $error = 'Demasiados intentos. Espere ' . ceil($r / 60) . ' minutos.';
        elseif (!hash_equals($codigo, strtoupper(trim(pstr('codigo'))))) { registrarIntento(false); $error = 'El código de inicio no es correcto.'; }
        elseif ($e = claveValida(pstr('clave'))) $error = $e;
        elseif (pstr('clave') !== pstr('clave2')) $error = 'Las dos contraseñas no son iguales.';
        elseif (!guardarClave(pstr('clave'))) $error = 'No se pudo guardar. Revise que la carpeta privada se pueda escribir.';
        else { borrarCodigoInicio(); registrarIntento(true); iniciarSesion(true); ir('', 'bienvenida'); }
    }
    vista('crear', compact('error'));
}

// ===================== Sin sesion: entrar =====================
if (!sesionActual()) {
    if ($ajax) json(['error' => 'Su sesión se cerró. Vuelva a entrar.'], 401);
    if ($acc === 'entrar') {
        if (($r = bloqueoRestante()) > 0) $error = 'Demasiados intentos. Espere ' . ceil($r / 60) . ' minutos.';
        elseif (!claveCorrecta(pstr('clave'))) {
            registrarIntento(false);
            $error = ($r = bloqueoRestante()) > 0 ? 'Demasiados intentos. Espere ' . ceil($r / 60) . ' minutos.' : 'Contraseña incorrecta.';
        } else { registrarIntento(true); iniciarSesion(!empty($_POST['recordar'])); ir(''); }
    }
    vista('entrar', compact('error'));
}

// ===================== Con sesion: acciones =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfOk()) {
        $msg = empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0 ? 'La foto es demasiado pesada para el servidor.' : 'La página estaba vieja. Intente de nuevo.';
        if ($ajax) json(['error' => $msg], 400);
        $error = $msg;
    } else switch ($acc) {

    case 'salir':
        cerrarSesion(); ir('');

    case 'datos':
        $hab = limpio($_POST['habilitacion'] ?? '', 30);
        $wa = preg_replace('/\D/', '', pstr('whatsapp'));
        if ($hab !== '' && !preg_match('/^[A-Za-z0-9 .\/-]+$/', $hab)) { $error = 'El número de habilitación solo puede tener letras, números y guiones.'; break; }
        if (strlen($wa) < 8 || strlen($wa) > 15) { $error = 'Revise el número de WhatsApp (con 505 adelante, por ejemplo 50588887777).'; break; }
        $tel = limpio($_POST['telefono_ver'] ?? '', 30); $tit = limpio($_POST['titulo_prof'] ?? '', 60);
        if ($tel === '' || $tit === '') { $error = 'El teléfono y el título no pueden quedar vacíos.'; break; }
        // Acepta el codigo solo o la etiqueta completa que da Google
        $gv = trim(pstr('google_verif'));
        if (preg_match('/content=["\']([^"\']+)/', $gv, $m)) $gv = $m[1];
        if ($gv !== '' && !preg_match('/^[A-Za-z0-9_-]{10,100}$/', $gv)) { $error = 'El código de Google no es válido. Copie solo el código o la etiqueta completa que le da Search Console.'; break; }
        cambiar(function (&$c) use ($hab, $wa, $tel, $tit, $gv) {
            $c['google_verif'] = $gv;
            $c['habilitacion'] = $hab; $c['hab_prueba'] = !empty($_POST['hab_prueba']);
            $c['whatsapp'] = $wa; $c['telefono_ver'] = $tel; $c['titulo_prof'] = $tit;
        }) ? ir('datos', 'guardado') : $error = 'No se pudo guardar.';
        break;

    case 'yo':
        $txt = limpio($_POST['yo_texto'] ?? '', 600);
        $pts = array_slice(array_values(array_filter(array_map(fn($x) => limpio($x, 100), preg_split('/\R/', pstr('yo_puntos')) ?: []))), 0, 8);
        if ($txt === '') { $error = 'El texto no puede quedar vacío.'; break; }
        cambiar(function (&$c) use ($txt, $pts) { $c['yo_texto'] = $txt; $c['yo_puntos'] = $pts; }) ? ir('yo', 'guardado') : $error = 'No se pudo guardar.';
        break;

    case 'portada':
        $p = [];
        for ($i = 0; $i < 2; $i++) {
            $p[$i] = ['titulo' => limpio($_POST["titulo$i"] ?? '', 60), 'linea2' => limpio($_POST["linea2$i"] ?? '', 60), 'texto' => limpio($_POST["texto$i"] ?? '', 250)];
            if ($p[$i]['titulo'] === '') { $error = 'El título de cada foto no puede quedar vacío.'; break 2; }
        }
        cambiar(function (&$c) use ($p) { foreach ($p as $i => $x) $c['portada'][$i] = $x + ['foto' => $c['portada'][$i]['foto'] ?? '']; }) ? ir('portada', 'guardado') : $error = 'No se pudo guardar.';
        break;

    case 'foto_yo':
    case 'foto_portada':
    case 'foto_antes':
        $id = bin2hex(random_bytes(6));
        $dir = fotosDir('sitio');
        $i = $acc === 'foto_portada' ? max(0, min(1, (int)($_POST['i'] ?? 0))) : 0;
        $pre = $acc === 'foto_antes' ? 'antes' : 'portada';
        $sal = $acc === 'foto_yo' ? ["$dir/yo-$id-800.jpg" => 1000, "$dir/yo-$id-480.jpg" => 600] : ["$dir/$pre-$id-1600.jpg" => 1600, "$dir/$pre-$id-900.jpg" => 900];
        $r = recibirFoto($sal);
        if (is_string($r)) json(['error' => $r], 400);
        $viejo = '';
        cambiar(function (&$c) use ($acc, $i, $id, &$viejo) {
            if ($acc === 'foto_yo') { $viejo = $c['yo_foto']; $c['yo_foto'] = $id; }
            elseif ($acc === 'foto_antes') { $viejo = $c['antes_foto']; $c['antes_foto'] = $id; }
            else { $viejo = $c['portada'][$i]['foto'] ?? ''; $c['portada'][$i]['foto'] = $id; }
        });
        if (preg_match('/^[a-f0-9]{12}$/', (string)$viejo)) foreach (glob($dir . '/*-' . $viejo . '-*.jpg') ?: [] as $v) @unlink($v);
        json(['ok' => true]);

    case 'subir_foto':
        $fotos = fotosLista();
        if (count($fotos) >= 3000) json(['error' => 'Llegó al máximo de 3000 fotos. Borre algunas primero.'], 400);
        $id = bin2hex(random_bytes(6));
        $dir = fotosDir('trabajo');
        $r = recibirFoto(["$dir/$id-g.jpg" => 1600, "$dir/$id-m.jpg" => 700]);
        if (is_string($r)) json(['error' => $r], 400);
        $m = @getimagesize("$dir/$id-m.jpg") ?: [700, 700];
        $nota = limpio($_POST['nota'] ?? '', 120); $depto = deptoElegido();
        conCandado(function () use ($id, $nota, $depto, $m) {
            $l = fotosLista();
            array_unshift($l, ['id' => $id, 'nota' => $nota, 'depto' => $depto, 'mw' => $m[0], 'mh' => $m[1], 'fecha' => date('c')]);
            escribirJson('fotos.json', $l);
        });
        json(['ok' => true, 'id' => $id]);

    case 'borrar_foto':
        $id = pstr('id');
        if (preg_match('/^[a-f0-9]{12}$/', $id)) {
            conCandado(function () use ($id) {
                escribirJson('fotos.json', array_values(array_filter(fotosLista(), fn($f) => $f['id'] !== $id)));
            });
            @unlink(RAIZ . "/fotos/trabajo/$id-g.jpg"); @unlink(RAIZ . "/fotos/trabajo/$id-m.jpg");
        }
        ir('fotos', 'borrada', ['pag' => ctype_digit(pstr('pag')) ? pstr('pag') : '']);

    case 'nota_foto':
        $id = pstr('id'); $nota = limpio($_POST['nota'] ?? '', 120); $depto = deptoElegido();
        conCandado(function () use ($id, $nota, $depto) {
            $l = fotosLista();
            foreach ($l as &$f) if ($f['id'] === $id) { $f['nota'] = $nota; $f['depto'] = $depto; }
            escribirJson('fotos.json', $l);
        });
        ir('fotos', 'nota', ['pag' => ctype_digit(pstr('pag')) ? pstr('pag') : '']);

    case 'lista_guardar':
    case 'lista_mover':
    case 'lista_quitar':
        $tipo = pstr('lista');
        if (!isset(LISTAS[$tipo])) break;
        $def = LISTAS[$tipo];
        $l = contenido()[$tipo];
        $n = pstr('n');
        $idx = ctype_digit((string)$n) && isset($l[(int)$n]) ? (int)$n : null;
        if ($acc === 'lista_guardar') {
            $item = [];
            foreach ($def['campos'] as $k => [$et, $max, $tipoC]) {
                $item[$k] = $tipoC === 'select' ? (isset(ICONOS_SERVICIO[pstr($k)]) ? pstr($k) : 'arete') : limpio($_POST[$k] ?? '', $max);
                if ($tipoC !== 'select' && $item[$k] === '') { $error = 'Llene todos los campos.'; break 2; }
            }
            if ($idx === null) { if (count($l) >= $def['max']) { $error = 'Llegó al máximo de ' . $def['max'] . '.'; break; } $l[] = $item; }
            else $l[$idx] = $item;
        } elseif ($idx !== null && $acc === 'lista_mover') {
            $j = $idx + (($_POST['dir'] ?? '') === 'arriba' ? -1 : 1);
            if (isset($l[$j])) [$l[$idx], $l[$j]] = [$l[$j], $l[$idx]];
        } elseif ($idx !== null && $acc === 'lista_quitar') {
            if (count($l) <= $def['min']) { $error = 'Debe quedar al menos ' . $def['min'] . '.'; break; }
            array_splice($l, $idx, 1);
        }
        cambiar(function (&$c) use ($tipo, $l) { $c[$tipo] = array_values($l); }) ? ir($tipo, 'guardado') : $error = 'No se pudo guardar.';
        break;

    case 'cobertura':
        $on = array_intersect(array_keys(DEPARTAMENTOS), array_filter((array)($_POST['d'] ?? []), 'is_string'));
        if (!$on) { $error = 'Deje al menos un departamento.'; break; }
        cambiar(function (&$c) use ($on) { $c['deptos_off'] = array_values(array_diff(array_keys(DEPARTAMENTOS), $on)); }) ? ir('cobertura', 'guardado') : $error = 'No se pudo guardar.';
        break;

    case 'clave':
        if (($r = bloqueoRestante()) > 0) { $error = 'Demasiados intentos. Espere ' . ceil($r / 60) . ' minutos.'; break; }
        if (!claveCorrecta(pstr('actual'))) { registrarIntento(false); $error = 'La contraseña actual no es correcta.'; break; }
        if ($e = claveValida(pstr('clave'))) { $error = $e; break; }
        if (pstr('clave') !== pstr('clave2')) { $error = 'Las dos contraseñas nuevas no son iguales.'; break; }
        if (!guardarClave(pstr('clave'))) { $error = 'No se pudo guardar.'; break; }
        cerrarSesion(true);          // cierra el panel en todos los telefonos
        iniciarSesion(true);
        ir('', 'clave');

    case 'restaurar':
        $a = pstr('copia');
        $f = datosDir() . '/copias/' . $a;
        if (!preg_match('/^contenido-\d{8}-\d{6}-[a-f0-9]{4}\.json$/', $a) || !is_file($f)) { $error = 'No se encontró esa copia.'; break; }
        $d = json_decode((string)file_get_contents($f), true);
        if (!is_array($d)) { $error = 'Esa copia está dañada.'; break; }
        $d = array_replace(contenidoBase(), $d);
        $act = contenido();
        $d['yo_foto'] = $act['yo_foto'];                       // las fotos se quedan como estan
        $d['antes_foto'] = $act['antes_foto'];
        foreach ([0, 1] as $i) $d['portada'][$i]['foto'] = $act['portada'][$i]['foto'] ?? '';
        guardarContenido($d) ? ir('copias', 'restaurada') : $error = 'No se pudo restaurar.';
        break;
    }
    if ($ajax) json(['error' => $error ?: 'Acción no válida.'], 400);
}

vista($s, compact('error'));

// ===================== Vistas =====================
function vista(string $s, array $v): void {
    $error = $v['error'] ?? '';
    $oks = ['guardado' => 'Cambios guardados. Ya se ven en su página.', 'borrada' => 'Foto borrada.', 'nota' => 'Foto guardada. Ya se ve en su página.', 'restaurada' => 'Listo, la página volvió a como estaba en esa copia.',
            'clave' => 'Contraseña cambiada. Se cerró el panel en los demás teléfonos.', 'bienvenida' => 'Contraseña creada. Bienvenido a su panel.'];
    $ok = is_string($_GET['ok'] ?? null) ? ($oks[$_GET['ok']] ?? '') : '';
    $secciones = ['fotos' => 'Fotos de trabajo', 'datos' => 'Habilitación y datos', 'yo' => 'Quién lo atiende', 'portada' => 'Portada',
                  'servicios' => 'Servicios', 'pasos' => 'Cómo funciona', 'preguntas' => 'Preguntas frecuentes', 'antes' => 'Antes de la visita', 'cobertura' => 'Cobertura',
                  'clave' => 'Contraseña', 'copias' => 'Copias'];
    $adentro = !in_array($s, ['crear', 'entrar'], true);
    if ($adentro && $s !== '' && !isset($secciones[$s])) $s = '';
    $c = contenido();
    $vcss = @filemtime(__DIR__ . '/panel.css') ?: 1; $vjs = @filemtime(__DIR__ . '/panel.js') ?: 1;
    ?><!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow"><meta name="theme-color" content="#2e7d32">
<title><?= $adentro && $s ? esc($secciones[$s]) . ' · ' : '' ?>Mi panel</title>
<link rel="icon" href="/favicon.ico?v=2" sizes="48x48"><link rel="icon" href="/favicon-32.png?v=2" sizes="32x32" type="image/png"><link rel="apple-touch-icon" href="/apple-touch-icon.png?v=2"><link rel="stylesheet" href="/panel/panel.css?v=<?= $vcss ?>">
<script src="/panel/panel.js?v=<?= $vjs ?>" defer></script></head>
<body data-csrf="<?= esc($adentro ? csrf() : '') ?>">
<?php if (!$adentro): ?>
  <div class="logo-c"><img src="/assets/img/logo-arete-192.png" alt="" width="70" height="92"><h1>Mi panel</h1><p>Solo para el dueño de la página</p></div>
  <div class="wrap">
  <?php if ($error): ?><div class="err"><?= esc($error) ?></div><?php endif; ?>
  <?php if ($s === 'crear'): ?>
    <div class="aviso">Es la primera vez. Para crear su contraseña necesita el <b>código de inicio</b>: en Hostinger, abra el <b>Administrador de archivos</b>, entre a la carpeta <b><?= esc(basename(datosDir())) ?></b> (está al lado de <b>public_html</b>) y abra el archivo <b>codigo-de-inicio.txt</b>.</div>
    <form class="card" method="post" autocomplete="off"><input type="hidden" name="accion" value="crear">
      <label>Código de inicio<input name="codigo" required maxlength="8" autocapitalize="characters" spellcheck="false"></label>
      <label>Nueva contraseña<input type="password" name="clave" required minlength="10" autocomplete="new-password"><span class="ayuda">Mínimo 10 letras o números. Ejemplo de idea: tres palabras y un número.</span></label>
      <label>Repita la contraseña<input type="password" name="clave2" required minlength="10" autocomplete="new-password"></label>
      <label class="chk"><input type="checkbox" class="ver-clave"> Mostrar contraseña</label>
      <button class="btn v">Crear contraseña y entrar</button></form>
  <?php else: ?>
    <form class="card" method="post"><input type="hidden" name="accion" value="entrar">
      <label>Contraseña<input type="password" name="clave" required autocomplete="current-password" autofocus></label>
      <label class="chk"><input type="checkbox" class="ver-clave"> Mostrar contraseña</label>
      <label class="chk"><input type="checkbox" name="recordar" value="1" checked> Recordarme en este teléfono</label>
      <button class="btn v">Entrar</button></form>
    <p class="ayuda centro">Si alguien falla varias veces, el panel se bloquea un rato.</p>
  <?php endif; ?>
  </div>
<?php else: ?>
  <?php if ($s === ''): ?>
    <div class="top"><img src="/assets/img/logo-arete-96.png" alt="" width="26" height="34"><span><b>Mi panel</b><small><?= esc(MARCA) ?></small></span>
      <form method="post" class="sal"><input type="hidden" name="accion" value="salir"><input type="hidden" name="csrf" value="<?= esc(csrf()) ?>"><button>Salir</button></form></div>
  <?php else: ?>
    <div class="top"><a class="back" href="/panel/" aria-label="Volver">&#8249;</a><span><b><?= esc($secciones[$s]) ?></b><small>Mi panel</small></span></div>
  <?php endif; ?>
  <div class="wrap">
  <?php if ($ok): ?><div class="ok"><?= esc($ok) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="err"><?= esc($error) ?></div><?php endif; ?>
  <?php if (HAB_PRUEBA && in_array($s, ['', 'datos'], true)): ?><div class="aviso">El número de habilitación está marcado <b>de prueba</b>: Google no guarda su página. Cuando tenga el número real, póngalo en <a href="/panel/?s=datos">Habilitación y datos</a> y quite la marca.</div><?php endif; ?>
  <?php
    $f = RAIZ . '/includes/panel/' . ($s === '' ? 'inicio' : $s) . '.php';
    $tipo = $s;
    include $f;
  ?>
  </div>
<?php endif; ?>
</body></html>
<?php
    exit;
}
