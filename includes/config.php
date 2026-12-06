<?php
// Datos del sitio. Lo que cambie aqui se actualiza en todas las paginas.
if (!defined('SITIO')) {
    define('SITIO', true);
    date_default_timezone_set('America/Managua');

    define('SITIO_URL', 'https://jeniermods.com');
    define('NOMBRE', 'Jenier Alvarado Ortega');
    define('MARCA', 'Jenier · Trazabilidad Bovina');
    define('WHATSAPP', '50577530939');           // sin + ni espacios
    define('TELEFONO_VER', '+505 7753 0939');     // como se muestra

    // Numero de habilitacion del IPSA. Mientras este vacio, la pagina NO dice
    // "habilitado por el IPSA". Cuando le entreguen su numero, escribalo aqui.
    define('HABILITACION', '');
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

// Servicios: [icono, titulo, descripcion]
const SERVICIOS = [
    ['arete',   'Enchapado de ganado',      'Colocación del par de aretes oficiales (bandera y botón) en su finca, con el registro de cada animal en el sistema oficial.'],
    ['repone',  'Reposición de aretes',     'Si un animal perdió la bandera o el botón, se repone y el animal no pierde su trazabilidad.'],
    ['mas',     'Registro de nacimientos',  'Identificación y registro de los terneros nacidos en su finca. La norma lo pide desde los seis meses de edad, o antes si van a salir de la finca.'],
    ['menos',   'Reporte de bajas',         'Reporte de animales muertos, consumidos o perdidos, para mantener su inventario al día en el sistema.'],
    ['finca',   'Registro de su finca',     'Inscripción de su finca y de usted como productor para obtener el código de finca (CUE). Si alquila la finca, se registra como arrendatario.'],
    ['traspaso','Traspasos y movimientos',  'Reporte al sistema de los traslados de animales entre fincas. La carta de venta y la guía de movimiento (GUMA) las emite la alcaldía.'],
];

// Preguntas frecuentes (tambien van a Google como datos estructurados)
function preguntas(): array {
    return [
        ['¿Por qué tengo que enchapar mi ganado?', 'La norma de trazabilidad (NTON 11 004) pide identificar a los bovinos con el par de aretes oficiales desde los seis meses de edad, o antes si salen de la finca. Para venderlos, movilizarlos o llevarlos al matadero deben portar ambos aretes y estar registrados en el sistema nacional.'],
        ['¿Qué pasa si mi animal perdió un arete?', 'Si perdió solo la bandera o solo el botón, se hace la reposición y el animal no pierde su trazabilidad. Si perdió los dos y no se puede demostrar cuál era su arete, se identifica como animal nuevo.'],
        ['¿Cuánto cuesta el servicio?', 'Depende de la cantidad de animales y de la zona. Escríbame por WhatsApp y le confirmo el precio del servicio antes de la visita. Yo no vendo aretes: los aretes oficiales se entregan a nombre de su finca.'],
        ['¿Atiende en mi departamento?', 'Sí, atiendo en toda Nicaragua. Coordinamos la fecha según la zona, y si hay varias fincas cercanas se organiza una sola visita.'],
        ['¿Usted es del IPSA?', hab('No. Soy un operador independiente habilitado por el IPSA para hacer el trabajo de trazabilidad. El código de finca lo genera el sistema oficial del IPSA.', 'No. Ofrezco un servicio independiente de trazabilidad bovina. El código de finca lo genera el sistema oficial del IPSA.')],
    ];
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
