<?php
// Datos del sitio. Lo que cambie aqui se actualiza en todas las paginas.
if (!defined('SITIO')) {
    define('SITIO', true);
    date_default_timezone_set('America/Managua');
    require_once __DIR__ . '/datos.php';

    define('SITIO_URL', 'https://www.jeniermods.com');
    define('NOMBRE', 'Jenier Alvarado Ortega');
    define('MARCA', 'Jenier · Trazabilidad Bovina');

    // Estos datos se cambian desde el panel (/panel), no aqui.
    $c = contenido();
    define('WHATSAPP', preg_replace('/\D/', '', (string)$c['whatsapp']));  // sin + ni espacios
    define('TELEFONO_VER', (string)$c['telefono_ver']);                    // como se muestra
    define('TITULO_PROF', (string)$c['titulo_prof']);
    // Numero de habilitacion del IPSA. Si esta vacio, la pagina NO dice "habilitado".
    // Mientras este marcado como "de prueba", Google no guarda la pagina (noindex).
    define('HABILITACION', trim((string)$c['habilitacion']));
    define('HAB_PRUEBA', (bool)$c['hab_prueba']);
    unset($c);
}

function esc($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function habilitado(): bool { return HABILITACION !== ''; }

// Texto segun si ya tiene la habilitacion
function hab(string $si, string $no): string { return habilitado() ? $si : $no; }

// Enlace de WhatsApp con un mensaje ya escrito
function wa(string $texto = 'Hola, quiero información sobre el servicio de trazabilidad bovina.'): string {
    return 'https://wa.me/' . WHATSAPP . '?text=' . rawurlencode($texto);
}

// Departamentos y regiones de Nicaragua, con su cabecera
const DEPARTAMENTOS = [
    'boaco'              => ['Boaco', 'Boaco'],
    'carazo'             => ['Carazo', 'Jinotepe'],
    'chinandega'         => ['Chinandega', 'Chinandega'],
    'chontales'          => ['Chontales', 'Juigalpa'],
    'esteli'             => ['Estelí', 'Estelí'],
    'granada'            => ['Granada', 'Granada'],
    'jinotega'           => ['Jinotega', 'Jinotega'],
    'leon'               => ['León', 'León'],
    'madriz'             => ['Madriz', 'Somoto'],
    'managua'            => ['Managua', 'Managua'],
    'masaya'             => ['Masaya', 'Masaya'],
    'matagalpa'          => ['Matagalpa', 'Matagalpa'],
    'nueva-segovia'      => ['Nueva Segovia', 'Ocotal'],
    'rio-san-juan'       => ['Río San Juan', 'San Carlos'],
    'rivas'              => ['Rivas', 'Rivas'],
    'costa-caribe-norte' => ['Costa Caribe Norte', 'Bilwi'],
    'costa-caribe-sur'   => ['Costa Caribe Sur', 'Bluefields'],
];

// Los 153 municipios de Nicaragua por departamento o region (para que Google
// encuentre la pagina cuando buscan el servicio en su municipio)
const MUNICIPIOS = [
    'boaco'              => ['Boaco', 'Camoapa', 'San José de los Remates', 'San Lorenzo', 'Santa Lucía', 'Teustepe'],
    'carazo'             => ['Jinotepe', 'Diriamba', 'Dolores', 'El Rosario', 'La Conquista', 'La Paz de Carazo', 'San Marcos', 'Santa Teresa'],
    'chinandega'         => ['Chinandega', 'Chichigalpa', 'Cinco Pinos', 'Corinto', 'El Realejo', 'El Viejo', 'Posoltega', 'Puerto Morazán', 'San Francisco del Norte', 'San Pedro del Norte', 'Santo Tomás del Norte', 'Somotillo', 'Villanueva'],
    'chontales'          => ['Juigalpa', 'Acoyapa', 'Comalapa', 'Cuapa', 'El Coral', 'La Libertad', 'San Pedro de Lóvago', 'Santo Domingo', 'Santo Tomás', 'Villa Sandino'],
    'esteli'             => ['Estelí', 'Condega', 'La Trinidad', 'Pueblo Nuevo', 'San Juan de Limay', 'San Nicolás'],
    'granada'            => ['Granada', 'Diriá', 'Diriomo', 'Nandaime'],
    'jinotega'           => ['Jinotega', 'El Cuá', 'La Concordia', 'San José de Bocay', 'San Rafael del Norte', 'San Sebastián de Yalí', 'Santa María de Pantasma', 'Wiwilí de Jinotega'],
    'leon'               => ['León', 'Achuapa', 'El Jicaral', 'El Sauce', 'La Paz Centro', 'Larreynaga (Malpaisillo)', 'Nagarote', 'Quezalguaque', 'Santa Rosa del Peñón', 'Telica'],
    'madriz'             => ['Somoto', 'Las Sabanas', 'Palacagüina', 'San José de Cusmapa', 'San Juan de Río Coco', 'San Lucas', 'Telpaneca', 'Totogalpa', 'Yalagüina'],
    'managua'            => ['Managua', 'Ciudad Sandino', 'El Crucero', 'Mateare', 'San Francisco Libre', 'San Rafael del Sur', 'Ticuantepe', 'Tipitapa', 'Villa El Carmen'],
    'masaya'             => ['Masaya', 'Catarina', 'La Concepción', 'Masatepe', 'Nandasmo', 'Nindirí', 'Niquinohomo', 'San Juan de Oriente', 'Tisma'],
    'matagalpa'          => ['Matagalpa', 'Ciudad Darío', 'El Tuma-La Dalia', 'Esquipulas', 'Matiguás', 'Muy Muy', 'Rancho Grande', 'Río Blanco', 'San Dionisio', 'San Isidro', 'San Ramón', 'Sébaco', 'Terrabona'],
    'nueva-segovia'      => ['Ocotal', 'Ciudad Antigua', 'Dipilto', 'El Jícaro', 'Jalapa', 'Macuelizo', 'Mozonte', 'Murra', 'Quilalí', 'San Fernando', 'Santa María', 'Wiwilí de Nueva Segovia'],
    'rio-san-juan'       => ['San Carlos', 'El Almendro', 'El Castillo', 'Morrito', 'San Juan de Nicaragua', 'San Miguelito'],
    'rivas'              => ['Rivas', 'Altagracia', 'Belén', 'Buenos Aires', 'Cárdenas', 'Moyogalpa', 'Potosí', 'San Jorge', 'San Juan del Sur', 'Tola'],
    'costa-caribe-norte' => ['Bilwi (Puerto Cabezas)', 'Bonanza', 'Mulukukú', 'Prinzapolka', 'Rosita', 'Siuna', 'Waslala', 'Waspam'],
    'costa-caribe-sur'   => ['Bluefields', 'Corn Island', 'Desembocadura de Río Grande', 'El Ayote', 'El Rama', 'El Tortuguero', 'Kukra Hill', 'La Cruz de Río Grande', 'Laguna de Perlas', 'Muelle de los Bueyes', 'Nueva Guinea', 'Paiwas'],
];

// Municipios mas ganaderos de cada zona: se nombran primero en el titulo y la descripcion
const MUNICIPIOS_CLAVE = [
    'boaco' => ['Camoapa', 'Boaco', 'Teustepe', 'San Lorenzo'],
    'carazo' => ['Jinotepe', 'Diriamba', 'Santa Teresa', 'La Conquista'],
    'chinandega' => ['Villanueva', 'Somotillo', 'El Viejo', 'San Pedro del Norte'],
    'chontales' => ['Juigalpa', 'Acoyapa', 'Santo Tomás', 'Villa Sandino'],
    'esteli' => ['Estelí', 'Condega', 'San Juan de Limay', 'La Trinidad'],
    'granada' => ['Nandaime', 'Granada', 'Diriomo', 'Diriá'],
    'jinotega' => ['San José de Bocay', 'El Cuá', 'Wiwilí', 'Pantasma'],
    'leon' => ['El Sauce', 'Achuapa', 'Malpaisillo', 'Nagarote'],
    'madriz' => ['Somoto', 'San Juan de Río Coco', 'Telpaneca', 'Palacagüina'],
    'managua' => ['Tipitapa', 'San Francisco Libre', 'Villa El Carmen', 'San Rafael del Sur'],
    'masaya' => ['Tisma', 'Masaya', 'Nindirí', 'Masatepe'],
    'matagalpa' => ['Río Blanco', 'Matiguás', 'Muy Muy', 'El Tuma-La Dalia'],
    'nueva-segovia' => ['Jalapa', 'Quilalí', 'Wiwilí', 'El Jícaro'],
    'rio-san-juan' => ['San Carlos', 'El Almendro', 'San Miguelito', 'El Castillo'],
    'rivas' => ['Rivas', 'Cárdenas', 'Tola', 'Belén'],
    'costa-caribe-norte' => ['Siuna', 'Mulukukú', 'Waslala', 'Rosita'],
    'costa-caribe-sur' => ['Nueva Guinea', 'Paiwas', 'El Rama', 'Muelle de los Bueyes'],
];

function listaY(array $a): string {
    return count($a) > 1 ? implode(', ', array_slice($a, 0, -1)) . ' y ' . end($a) : implode('', $a);
}

// Iconos que se pueden escoger para un servicio
const ICONOS_SERVICIO = ['arete' => 'Arete', 'repone' => 'Reponer', 'mas' => 'Agregar', 'menos' => 'Quitar', 'finca' => 'Finca', 'traspaso' => 'Traslado', 'escudo' => 'Escudo', 'lugar' => 'Lugar', 'check' => 'Visto'];

// Servicios: [icono, titulo, descripcion]
function servicios(): array {
    return array_map(fn($s) => [isset(ICONOS_SERVICIO[$s['icono'] ?? '']) ? $s['icono'] : 'arete', (string)($s['titulo'] ?? ''), (string)($s['texto'] ?? '')], contenido()['servicios']);
}

// Preguntas frecuentes (tambien van a Google como datos estructurados)
function preguntas(): array {
    return array_map(fn($p) => [(string)($p['pregunta'] ?? ''), (string)($p['respuesta'] ?? '')], contenido()['preguntas']);
}

// Pasos de "Como funciona": [titulo, texto]
function pasos(): array {
    return array_map(fn($p) => [(string)($p['titulo'] ?? ''), (string)($p['texto'] ?? '')], (array)contenido()['pasos']);
}

// Departamentos que se muestran (se pueden quitar desde el panel)
function deptosActivos(): array {
    $off = (array)contenido()['deptos_off'];
    return array_filter(DEPARTAMENTOS, fn($k) => !in_array($k, $off, true), ARRAY_FILTER_USE_KEY);
}

function icono(string $n, int $t = 26): string {
    $p = [
        'arete'    => '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 3h10l2 6-7 12L5 9l2-6z"/><circle cx="12" cy="8" r="1.8" fill="#f9c22e"/></svg>',
        'repone'   => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5 9a7 7 0 0113-2M19 15a7 7 0 01-13 2"/></svg>',
        'mas'      => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>',
        'menos'    => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M5 12h14"/></svg>',
        'finca'    => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
        'traspaso' => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>',
        'lugar'    => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.7 16.7L13.4 21a2 2 0 01-2.8 0l-4.3-4.3a8 8 0 1111.4 0z"/><circle cx="12" cy="11" r="3"/></svg>',
        'escudo'   => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.6-4A12 12 0 0112 3a12 12 0 01-8.6 3A12 12 0 003 9c0 5.6 3.8 10.3 9 11.6 5.2-1.3 9-6 9-11.6 0-1-.1-2-.4-3z"/></svg>',
        'tel'      => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5a2 2 0 012-2h3.3a1 1 0 01.9.7l1.5 4.5a1 1 0 01-.5 1.2L8 10.5a11 11 0 005.5 5.5l1.1-2.2a1 1 0 011.2-.5l4.5 1.5a1 1 0 01.7.9V19a2 2 0 01-2 2h-1C9.7 21 3 14.3 3 6V5z"/></svg>',
        'birrete'  => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m-6-9.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5"/></svg>',
        'check'    => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>',
        'izq'      => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>',
        'der'      => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>',
        'menu'     => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>',
        'cerrar'   => '<svg width="%1$d" height="%1$d" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>',
        'wa'       => '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm5.3 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.5-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.4.6-.4.4c-.1.2-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.1 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.7-.1l1.9.9c.3.1.5.2.5.3.1.2.1.7-.1 1.3z"/></svg>',
    ];
    return sprintf($p[$n] ?? '', $t);
}

// Logo: circulo verde con la chapa amarilla
// Logo: el arete oficial de Nicaragua (bandera amarilla con boton). Los numeros
// son de ejemplo (12345 / 6789), no son de un animal real.
function logo(int $t = 54): string {
    $w = (int)round($t * 617 / 815);
    return '<img class="logo-arete" src="/assets/img/logo-arete-96.png" srcset="/assets/img/logo-arete-96.png 1x, /assets/img/logo-arete-192.png 2x" width="' . $w . '" height="' . $t . '" alt="">';
}

// Foto de "Quien lo atiende": [chica, grande]. Si no subio una en el panel, usa la de fabrica.
function fotoYo(): array {
    $id = (string)contenido()['yo_foto'];
    if (preg_match('/^[a-f0-9]{12}$/', $id) && is_file(RAIZ . "/fotos/sitio/yo-$id-800.jpg")) return ["/fotos/sitio/yo-$id-480.jpg", "/fotos/sitio/yo-$id-800.jpg"];
    return ['/assets/img/jenier-480.jpg', '/assets/img/jenier-800.jpg'];
}

// Fotos de la portada: [chica, grande, ancho, alto]
function fotoPortada(int $i): array {
    $id = (string)(contenido()['portada'][$i]['foto'] ?? '');
    if (preg_match('/^[a-f0-9]{12}$/', $id) && ($t = @getimagesize(RAIZ . "/fotos/sitio/portada-$id-1600.jpg"))) return ["/fotos/sitio/portada-$id-900.jpg", "/fotos/sitio/portada-$id-1600.jpg", $t[0], $t[1]];
    return $i === 0 ? ['/assets/img/ganado-potrero-900.jpg', '/assets/img/ganado-potrero.jpg', 1600, 1067] : ['/assets/img/enchapado-manga-900.jpg', '/assets/img/enchapado-manga.jpg', 1600, 921];
}

// Foto de "Antes de la visita": [chica, grande, ancho, alto]
function fotoAntes(): array {
    $id = (string)contenido()['antes_foto'];
    if (preg_match('/^[a-f0-9]{12}$/', $id) && ($t = @getimagesize(RAIZ . "/fotos/sitio/antes-$id-1600.jpg"))) return ["/fotos/sitio/antes-$id-900.jpg", "/fotos/sitio/antes-$id-1600.jpg", $t[0], $t[1]];
    return ['/assets/img/enchapado-manga-900.jpg', '/assets/img/enchapado-manga.jpg', 1600, 921];
}
