<?php
// /trazabilidad-bovina/{departamento}: una pagina por departamento o region (para Google)
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/bloques.php';
require_once __DIR__ . '/includes/galeria.php';

$slug = isset($_GET['d']) && is_string($_GET['d']) ? $_GET['d'] : '';
if (!isset(deptosActivos()[$slug])) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
[$depto, $cabecera] = DEPARTAMENTOS[$slug];
$es_region = strpos($slug, 'costa-caribe') === 0;
$en = $es_region ? 'en la ' . $depto : 'en ' . $depto;

$de = $es_region ? 'la ' . $depto : $depto;
$munis = MUNICIPIOS[$slug];
$clave = MUNICIPIOS_CLAVE[$slug];
$titulo = 'Areteo y enchapado de ganado ' . $en . ' | Trazabilidad bovina';
$descripcion = hab('Operador habilitado. ', '') . 'Areteo de ganado bovino ' . $en . ': ' . implode(', ', $clave) . ' y sus ' . count($munis) . ' municipios. Aretes (chapas), reposición y registro del ganado.';
$ruta = '/trazabilidad-bovina/' . $slug;
$activo = 'cobertura';
$foto_principal = true;
$ld = [[
    '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => SITIO_URL . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Trazabilidad bovina ' . $en, 'item' => SITIO_URL . $ruta],
    ],
], [
    '@context' => 'https://schema.org', '@type' => 'Service',
    'name' => 'Trazabilidad bovina: areteo y enchapado de ganado ' . $en,
    'serviceType' => 'Identificación y registro de ganado bovino (aretes oficiales)',
    'provider' => ['@type' => 'ProfessionalService', 'name' => MARCA, 'url' => SITIO_URL . '/'],
    'areaServed' => array_merge(
        [['@type' => 'AdministrativeArea', 'name' => $depto . ', Nicaragua']],
        array_map(fn($m) => ['@type' => 'City', 'name' => $m . ', ' . $depto . ', Nicaragua'], $munis)
    ),
]];
require __DIR__ . '/includes/header.php';
?>
<div class="mini-hero">
  <img src="/assets/img/ganado-potrero-900.jpg" alt="" width="900" height="600">
  <div class="wrap">
    <nav class="migas" aria-label="Ruta"><a href="/">Inicio</a> › Cobertura › <?= esc($depto) ?></nav>
    <h1>Areteo de ganado <span><?= esc($en) ?></span></h1>
    <p>Trazabilidad bovina: aretes oficiales, reposición y registro en el sistema del IPSA para productores de <?= esc(listaY(array_merge($clave, [($es_region ? 'toda ' : 'todo ') . $de]))) ?>. Coordinamos la visita a su finca, hasta las comunidades.</p>
    <div class="btns" style="display:flex;flex-wrap:wrap;gap:10px;margin-top:22px">
      <a class="btn btn-c" href="<?= esc(wa('Hola, tengo una finca ' . $en . ' y quiero información sobre la trazabilidad de mi ganado.')) ?>" target="_blank" rel="noopener"><?= icono('wa', 18) ?>Agendar por WhatsApp</a>
      <a class="btn btn-v" href="#servicios">Ver servicios</a>
    </div>
  </div>
</div>

<?php $fy = fotoYo(); ?>
<div class="wrap"><div class="quien-card">
  <img src="<?= esc($fy[0]) ?>" srcset="<?= esc($fy[0]) ?> 480w, <?= esc($fy[1]) ?> 800w" sizes="110px" width="480" height="600" alt="<?= esc(NOMBRE . ', ' . mb_strtolower(TITULO_PROF) . ', areteo y enchapado de ganado ' . $en) ?>" fetchpriority="high">
  <div><b><?= esc(NOMBRE) ?></b><small><?= esc(TITULO_PROF) ?></small><span>Yo mismo llego a su finca <?= esc($en) ?> a aretear su ganado.</span></div>
</div></div>

<section style="padding-bottom:20px"><div class="wrap texto rv">
  <p>Aretear el ganado (lo que muchos llaman enchapar) es ponerle a cada animal su par de aretes oficiales, las chapas, y hacer el registro del ganado en el sistema nacional de trazabilidad del IPSA. Si su ganado se va a vender o movilizar, la norma lo pide. Yo me encargo del trabajo en el corral y del reporte al sistema.</p>
  <p>Muchos productores me buscan como enchapador<?= hab('; soy operador habilitado por el IPSA', '') ?>. Atiendo fincas en <?= $es_region ? "toda" : "todo" ?> <?= esc($de) ?>. Si hay varias fincas cercanas, se organiza una sola visita y el trabajo sale más rápido para todos.</p>
</div></section>

<section class="munis-sec" id="municipios"><div class="wrap">
  <div class="tit rv"><h2>Municipios que atiendo <?= esc($en) ?></h2><p><?= $es_region ? esc('Región Autónoma de la ' . $depto . ' (' . ($slug === 'costa-caribe-norte' ? 'RACCN' : 'RACCS') . '). ') : '' ?>Llego a la finca en cualquiera de los <?= count($munis) ?> municipios y sus comarcas. Si su comunidad no aparece, escríbame igual.</p></div>
  <ul class="dps munis rv"><?php foreach ($munis as $m): ?><li><span><?= esc($m) ?></span></li><?php endforeach; ?></ul>
</div></section>

<?= bloqueServicios($de) ?>
<?= bloquePasos() ?>
<?= bloqueGaleria(6, $slug) ?>
<?= bloqueAntes() ?>
<?= bloqueCobertura($slug) ?>
<?= bloqueContacto($cabecera) ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
