<?php
// Encabezado comun. Antes de incluirlo, cada pagina define:
// $titulo, $descripcion, $ruta (ej. '/' o '/trazabilidad-bovina/boaco'), $activo (opcional), $ld (opcional)
require_once __DIR__ . '/config.php';
$canonical = SITIO_URL . ($ruta ?? '/');
$activo = $activo ?? '';
$v = @filemtime(__DIR__ . '/../assets/css/estilo.css') ?: 1;
$vj = @filemtime(__DIR__ . '/../assets/js/sitio.js') ?: 1;
// La imagen al compartir lleva ?v= para que WhatsApp y Facebook tomen la nueva si cambia
$og_img = SITIO_URL . '/assets/img/og-imagen.jpg?v=' . (@filemtime(__DIR__ . '/../assets/img/og-imagen.jpg') ?: 1);
$negocio = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => MARCA,
    'description' => 'Enchapador de ganado y servicio de trazabilidad bovina en Nicaragua: areteo y enchapado de ganado, reposición de aretes y registro en el sistema oficial.',
    'url' => SITIO_URL . '/',
    'telephone' => '+' . WHATSAPP,
    'image' => $og_img,
    'logo' => SITIO_URL . '/favicon-192.png',
    'areaServed' => array_merge([['@type' => 'Country', 'name' => 'Nicaragua']],
        array_map(fn($d) => ['@type' => 'AdministrativeArea', 'name' => $d[0] . ', Nicaragua'], array_values(deptosActivos()))),
    'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'Servicios de trazabilidad bovina', 'itemListElement' =>
        array_map(fn($x) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $x[1], 'description' => $x[2]]], servicios())],
    // Mismo horario que el Perfil de Empresa de Google (lunes a sabado, 8 a 5; domingo cerrado)
    'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], 'opens' => '08:00', 'closes' => '17:00']],
    'founder' => ['@type' => 'Person', 'name' => NOMBRE, 'jobTitle' => TITULO_PROF, 'image' => SITIO_URL . fotoYo()[1]],
];
?><!doctype html>
<html lang="es-NI">
<head>
<meta charset="utf-8">
<script>document.documentElement.className+=" js"</script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($titulo) ?></title>
<meta name="description" content="<?= esc($descripcion) ?>">
<?php if (contenido()['google_verif'] !== ''): ?><meta name="google-site-verification" content="<?= esc(contenido()['google_verif']) ?>"><?php endif; ?>
<link rel="canonical" href="<?= esc($canonical) ?>">
<?php if (!empty($noindex) || HAB_PRUEBA): ?><meta name="robots" content="noindex, follow"><?php else: ?><meta name="robots" content="index, follow, max-image-preview:large"><?php endif; ?>
<meta name="theme-color" content="#2e7d32">
<meta property="og:type" content="website">
<meta property="og:locale" content="es_NI">
<meta property="og:site_name" content="<?= esc(MARCA) ?>">
<meta property="og:title" content="<?= esc($titulo) ?>">
<meta property="og:description" content="<?= esc($descripcion) ?>">
<meta property="og:url" content="<?= esc($canonical) ?>">
<meta property="og:image" content="<?= esc($og_img) ?>">
<meta property="og:image:alt" content="Jenier · Trazabilidad Bovina: arete oficial de Nicaragua y ganado en el potrero">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/favicon.ico?v=2" sizes="48x48">
<link rel="icon" href="/favicon-96.png?v=2" sizes="96x96" type="image/png">
<link rel="icon" href="/favicon-32.png?v=2" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="/apple-touch-icon.png?v=2">
<link rel="manifest" href="/site.webmanifest?v=2">
<link rel="preload" href="/assets/fonts/inter-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/css/estilo.css?v=<?= $v ?>">
<?php if (!empty($precarga)): ?><link rel="preload" as="image" href="<?= esc($precarga) ?>"><?php endif; ?>
<script type="application/ld+json"><?= json_encode($negocio, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php if (($ruta ?? '/') === '/'): ?><script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => MARCA, 'alternateName' => 'Jenier Trazabilidad Bovina', 'url' => SITIO_URL . '/'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endif; ?>
<?php if (!empty($foto_principal)): $tfy = @getimagesize(RAIZ . fotoYo()[1]) ?: [800, 1000]; ?><script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'WebPage', 'url' => $canonical, 'name' => $titulo,
    'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => SITIO_URL . fotoYo()[1], 'width' => $tfy[0], 'height' => $tfy[1], 'caption' => NOMBRE . ', ' . mb_strtolower(TITULO_PROF)]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endif; ?>
<?php foreach (($ld ?? []) as $x): ?><script type="application/ld+json"><?= json_encode($x, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<script src="/assets/js/sitio.js?v=<?= $vj ?>" defer></script>
</head>
<body>
<a class="saltar" href="#contenido">Ir al contenido</a>

<header class="hd"><div class="wrap">
  <a class="marca" href="/" title="Ir al inicio"><?= logo() ?><span><b>Trazabilidad Bovina</b><small><?= esc(NOMBRE) ?></small></span></a>
  <div class="hd-info">
    <div><span class="ic"><?= icono('lugar', 18) ?></span><span><b>Toda Nicaragua</b>Visitas a su finca</span></div>
    <div><span class="ic"><?= icono('birrete', 18) ?></span><span><b><?= esc(TITULO_PROF) ?></b>Trazabilidad bovina</span></div>
    <?php if (habilitado()): ?><div><span class="ic"><?= icono('escudo', 18) ?></span><span><b>Habilitado por el IPSA</b>N.º <?= esc(HABILITACION) ?></span></div><?php endif; ?>
  </div>
  <button class="menu-btn ic" type="button" aria-label="Abrir menú" aria-controls="menu" aria-expanded="false"><?= icono('menu', 22) ?></button>
</div></header>

<nav class="nv" id="menu" aria-label="Menú principal"><div class="wrap">
  <button class="nv-x ic" type="button" aria-label="Cerrar menú"><?= icono('cerrar', 22) ?></button>
  <a href="/"<?= $activo === 'inicio' ? ' class="on" aria-current="page"' : '' ?>>Inicio</a>
  <a href="/#servicios">Servicios</a>
  <?php if (pasos()): ?><a href="/#como">Cómo funciona</a><?php endif; ?>
  <a href="/#cobertura"<?= $activo === 'cobertura' ? ' class="on" aria-current="page"' : '' ?>>Cobertura</a>
  <?php if (fotosLista()): ?><a href="/#trabajo">Mi trabajo</a><?php endif; ?>
  <?php if (preguntas()): ?><a href="/#preguntas">Preguntas</a><?php endif; ?>
  <a href="/#contacto">Contacto</a>
  <a class="wa" href="<?= esc(wa('Hola, quiero agendar una visita para trazabilidad de mi ganado.')) ?>" target="_blank" rel="noopener">Agendar visita</a>
</div></nav>
<div class="nv-fondo"></div>

<main id="contenido">
