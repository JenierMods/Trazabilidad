<?php
// Seguridad del panel: contrasena cifrada, bloqueo de intentos, sesion y codigo anti-engaños (CSRF).
require_once __DIR__ . '/config.php';

const COOKIE_PANEL = 'panel_jt';
const SESION_CORTA = 43200;      // 12 horas si no marca "recordarme"
const SESION_LARGA = 2592000;    // 30 dias con "recordarme"

function esHttps(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443);
}

function cabecerasPanel(): void {
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' blob: data:; style-src 'self'; script-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'none'");
}

// ---------- Contrasena ----------
function claveCreada(): bool { return is_file(datosDir() . '/clave.json'); }

function guardarClave(string $clave): bool {
    $h = password_hash($clave, PASSWORD_DEFAULT);
    return escribirJson('clave.json', ['hash' => $h, 'cambiada' => date('c')]);
}

function claveCorrecta(string $clave): bool {
    $h = (string)(leerJson('clave.json')['hash'] ?? '');
    if ($h === '' || !password_verify($clave, $h)) return false;
    if (password_needs_rehash($h, PASSWORD_DEFAULT)) guardarClave($clave);
    return true;
}

function claveValida(string $c): ?string {
    if (mb_strlen($c) < 10) return 'La contraseña debe tener al menos 10 letras o números.';
    if (mb_strlen($c) > 200) return 'La contraseña es demasiado larga.';
    return null;
}

// Codigo de inicio: solo se usa la primera vez (o si borra clave.json en Hostinger).
// Se guarda en un archivo de la carpeta privada que solo usted puede abrir en Hostinger.
function codigoInicio(): string {
    $f = datosDir() . '/codigo-de-inicio.txt';
    $c = is_file($f) ? trim((string)@file_get_contents($f)) : '';
    if (!preg_match('/^[A-Z0-9]{8}$/', $c)) {
        $l = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789'; $c = '';
        for ($i = 0; $i < 8; $i++) $c .= $l[random_int(0, strlen($l) - 1)];
        @file_put_contents($f, $c . "\n", LOCK_EX);
        @chmod($f, 0600);
    }
    return $c;
}
function borrarCodigoInicio(): void { @unlink(datosDir() . '/codigo-de-inicio.txt'); }

// ---------- Bloqueo de intentos ----------
function ipCliente(): string { return hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? '') . '|jt'); }

// Devuelve los segundos que faltan de bloqueo (0 = puede intentar)
function bloqueoRestante(): int {
    $d = leerJson('intentos.json');
    $ahora = time();
    $ip = $d['ip'][ipCliente()] ?? null;
    $r = $ip ? max(0, (int)$ip['hasta'] - $ahora) : 0;
    $glob = array_filter((array)($d['global'] ?? []), fn($t) => $t > $ahora - 3600);
    if (count($glob) >= 30) $r = max($r, (int)max($glob) + 900 - $ahora);
    return max(0, $r);
}

function registrarIntento(bool $ok): void {
    conCandado(function () use ($ok) {
        $d = leerJson('intentos.json');
        $ahora = time(); $k = ipCliente();
        $d['ip'] = array_filter((array)($d['ip'] ?? []), fn($x) => ($x['ultimo'] ?? 0) > $ahora - 86400 * 2);
        if ($ok) { unset($d['ip'][$k]); escribirJson('intentos.json', $d); return; }
        $x = $d['ip'][$k] ?? ['fallos' => 0, 'hasta' => 0];
        $x['fallos']++; $x['ultimo'] = $ahora;
        if ($x['fallos'] >= 5 && $x['fallos'] % 5 === 0) {
            $x['hasta'] = $ahora + min(86400, 900 * (2 ** (intdiv($x['fallos'], 5) - 1)));   // 15 min, 30, 60... hasta 1 dia
        }
        $d['ip'][$k] = $x;
        $d['global'] = array_values(array_filter((array)($d['global'] ?? []), fn($t) => $t > $ahora - 3600));
        $d['global'][] = $ahora;
        escribirJson('intentos.json', $d);
    });
}

// ---------- Sesion ----------
function sesiones(): array {
    $s = leerJson('sesiones.json');
    return array_filter($s, fn($x) => is_array($x) && ($x['vence'] ?? 0) > time());
}

function iniciarSesion(bool $recordar): void {
    $token = bin2hex(random_bytes(32));
    $dur = $recordar ? SESION_LARGA : SESION_CORTA;
    conCandado(function () use ($token, $dur) {
        $s = sesiones();
        $s[hash('sha256', $token)] = ['vence' => time() + $dur, 'dur' => $dur, 'csrf' => bin2hex(random_bytes(32))];
        escribirJson('sesiones.json', $s);
    });
    ponerCookie($token, $recordar ? time() + $dur : 0);
}

function ponerCookie(string $valor, int $vence): void {
    setcookie(COOKIE_PANEL, $valor, ['expires' => $vence, 'path' => '/panel', 'secure' => esHttps(), 'httponly' => true, 'samesite' => 'Strict']);
}

// Devuelve los datos de la sesion activa o null
function sesionActual(): ?array {
    static $ses = false;
    if ($ses !== false) return $ses;
    $t = (string)($_COOKIE[COOKIE_PANEL] ?? '');
    if (!preg_match('/^[a-f0-9]{64}$/', $t)) return $ses = null;
    $k = hash('sha256', $t);
    $x = sesiones()[$k] ?? null;
    if (!$x) return $ses = null;
    // Si la usa, se alarga (solo una vez por hora para no escribir siempre)
    if ($x['vence'] - time() < $x['dur'] - 3600) {
        conCandado(function () use ($k, &$x) {
            $s = sesiones();
            if (isset($s[$k])) { $s[$k]['vence'] = time() + $s[$k]['dur']; escribirJson('sesiones.json', $s); }
        });
    }
    $x['clave'] = $k;
    return $ses = $x;
}

function cerrarSesion(bool $todas = false): void {
    $s = sesionActual();
    conCandado(function () use ($s, $todas) {
        $l = sesiones();
        if ($todas) $l = []; elseif ($s) unset($l[$s['clave']]);
        escribirJson('sesiones.json', $l);
    });
    ponerCookie('', time() - 3600);
}

function csrf(): string { return (string)(sesionActual()['csrf'] ?? ''); }

function csrfOk(): bool {
    $t = (string)($_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF'] ?? '');
    return csrf() !== '' && hash_equals(csrf(), $t);
}

function campoCsrf(): string { return '<input type="hidden" name="csrf" value="' . esc(csrf()) . '">'; }

// Icono de cada seccion del panel
function iconoPanel(string $s): string {
    $cam = '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8a2 2 0 012-2h2l2-2h6l2 2h2a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><circle cx="12" cy="13" r="3.5"/></svg>';
    $llave = '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="M11 12l9-9m-3 3l3 3"/></svg>';
    $preg = '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M9 9a3 3 0 115 2.2c-1 .7-2 1.3-2 2.8M12 18h.01"/></svg>';
    return ['fotos' => $cam, 'datos' => icono('escudo', 20), 'yo' => icono('birrete', 20), 'portada' => icono('finca', 20), 'servicios' => icono('arete', 20),
            'preguntas' => $preg, 'antes' => icono('check', 18), 'pasos' => icono('traspaso', 20), 'cobertura' => icono('lugar', 20), 'clave' => $llave, 'copias' => icono('repone', 20)][$s] ?? '';
}
