<?php
// Secciones que se repiten en la portada y en las paginas de cada departamento
require_once __DIR__ . '/config.php';

function bloqueServicios(string $lugar = ''): string {
    $h = '<section id="servicios"><div class="wrap"><div class="tit rv"><h2>Servicios' . ($lugar ? ' en ' . esc($lugar) : '') . '</h2><p>Me encargo del trabajo en el corral y del reporte en el sistema oficial.</p></div><div class="svs">';
    foreach (servicios() as $i => [$ic, $t, $d]) {
        $h .= '<div class="sv rv' . ($i === 0 ? ' dest' : '') . '"' . ($i % 3 ? ' style="transition-delay:.' . ($i % 3) . 's"' : '') . '><div class="top"></div><div class="in"><span class="ic">' . icono($ic, $i === 0 ? 28 : 26) . '</span><h3>' . esc($t) . '</h3><p>' . esc($d) . '</p></div></div>';
    }
    return $h . '</div></div></section>';
}

function bloqueNumeros(): string {
    $n = [[count(deptosActivos()), '', 'Departamentos y regiones'], [2, '', 'Aretes oficiales por animal'], [5, '', 'Días máximo para reportar'], [count(servicios()), '', 'Servicios de trazabilidad']];
    $h = '<div class="nums"><div class="wrap g">';
    foreach ($n as $i => [$num, $suf, $txt]) {
        $h .= '<div class="rv"' . ($i ? ' style="transition-delay:.' . $i . 's"' : '') . '><b data-n="' . $num . '"' . ($suf ? ' data-suf="' . $suf . '"' : '') . '>' . $num . $suf . '</b><span>' . esc($txt) . '</span></div>';
    }
    return $h . '</div></div>';
}

function bloquePasos(): string {
    $p = [['Me escribe por WhatsApp', 'Cuántos animales tiene y dónde está su finca.'],
          ['Coordinamos la visita', 'Acordamos el día y le confirmo el precio antes de ir.'],
          ['Trabajo en su finca', 'Coloco los aretes y tomo los datos de cada animal.'],
          ['Registro oficial', 'Reporto todo al sistema del IPSA en el plazo que pide la norma.']];
    $h = '<section id="como" style="background:var(--fondo)"><div class="wrap"><div class="tit rv"><h2>Cómo funciona</h2></div><div class="pasos">';
    foreach ($p as $i => [$t, $d]) {
        $h .= '<div class="ps rv"' . ($i ? ' style="transition-delay:.' . ($i * 12) . 's"' : '') . '><div class="n">' . ($i + 1) . '</div><h3>' . esc($t) . '</h3><p>' . esc($d) . '</p></div>';
    }
    return $h . '</div></div></section>';
}

function bloqueCobertura(string $actual = ''): string {
    $h = '<section id="cobertura" style="padding-top:10px"><div class="wrap"><div class="tit rv"><h2>Cobertura</h2><p>Atiendo en toda Nicaragua. Coordinamos la fecha según la zona.</p></div><div class="dps rv">';
    foreach (deptosActivos() as $slug => [$nom]) {
        $h .= '<a href="/trazabilidad-bovina/' . $slug . '"' . ($slug === $actual ? ' class="on" aria-current="page"' : '') . '>' . esc($nom) . '</a>';
    }
    $h .= '</div>';
    if ($actual === '') {
        // Buscador de municipio y la lista completa (Google tambien la lee)
        $total = 0; $lista = '';
        foreach (deptosActivos() as $slug => [$nom]) {
            $total += count(MUNICIPIOS[$slug]);
            $lista .= '<div><h3><a href="/trazabilidad-bovina/' . $slug . '">' . esc($nom) . '</a></h3><p>' . esc(implode(', ', MUNICIPIOS[$slug])) . '</p></div>';
        }
        $h .= '<div class="bmun rv"><label for="bmun">¿Llego a su municipio? Escriba el nombre</label>'
            . '<input id="bmun" type="search" autocomplete="off" placeholder="Ej.: Río Blanco, Siuna, Paiwas" data-wa="' . esc(wa('Hola, ¿atiende en mi municipio? Mi finca está en ')) . '">'
            . '<div id="bmun-r" class="bmun-r" aria-live="polite"></div></div>'
            . '<details class="munis-todos rv"><summary>Ver los ' . $total . ' municipios donde atiendo</summary><div class="mt">' . $lista . '</div></details>';
    }
    return $h . '</div></section>';
}

function bloquePreguntas(): string {
    if (!preguntas()) return '';
    $h = '<section id="preguntas" style="background:var(--fondo)"><div class="wrap"><div class="tit rv"><h2>Preguntas frecuentes</h2></div><div class="faq rv">';
    foreach (preguntas() as $i => [$q, $a]) {
        $h .= '<details' . ($i === 0 ? ' open' : '') . '><summary>' . esc($q) . '</summary><p>' . esc($a) . '</p></details>';
    }
    return $h . '</div></div></section>';
}

function ldPreguntas(): array {
    return ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($p) => [
        '@type' => 'Question', 'name' => $p[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $p[1]]], preguntas())];
}

function bloqueContacto(string $municipio = ''): string {
    $ops = '';
    foreach (servicios() as $s) $ops .= '<option>' . esc($s[1]) . '</option>';
    return '<section class="ct" id="contacto"><div class="wrap g">
  <div class="rv iz"><h2>Agende su <span>visita hoy.</span></h2><p style="margin-top:12px">Llene los datos y se abre WhatsApp con su mensaje listo para enviar.</p>
    <p style="margin-top:18px"><a class="btn btn-c" href="' . esc(wa()) . '" target="_blank" rel="noopener">' . icono('wa', 18) . esc(TELEFONO_VER) . '</a></p></div>
  <form class="rv de" id="form-visita" data-wa="' . esc(WHATSAPP) . '" novalidate>
    <div class="fila"><label>Nombre<input name="nombre" autocomplete="name" placeholder="Su nombre" required maxlength="80"></label><label>Municipio<input name="municipio" placeholder="Ej.: Juigalpa" maxlength="80" value="' . esc($municipio) . '"></label></div>
    <div class="fila"><label>Servicio<select name="servicio">' . $ops . '</select></label><label>Cantidad de animales<input name="animales" inputmode="numeric" placeholder="Ej.: 25" maxlength="6"></label></div>
    <label>Mensaje (opcional)<textarea name="mensaje" placeholder="Cuénteme lo que necesita" maxlength="500"></textarea></label>
    <button class="btn btn-c" type="submit">' . icono('wa', 18) . 'Enviar por WhatsApp</button>
  </form>
</div></section>';
}

function bloqueAntes(): string {
    $l = array_filter(array_map(fn($x) => trim((string)($x['texto'] ?? '')), contenido()['antes']));
    if (!$l) return '';
    $h = '<section><div class="wrap foto-txt"><img class="rv iz" src="/assets/img/enchapado-manga-900.jpg" srcset="/assets/img/enchapado-manga-900.jpg 900w, /assets/img/enchapado-manga.jpg 1600w" sizes="(min-width:800px) 560px, 100vw" width="900" height="518" alt="Colocación de aretes a un bovino en la manga" loading="lazy">'
       . '<div class="rv de"><h2>Antes de la visita</h2><p style="color:var(--gris)">Con esto el trabajo en su finca es más rápido. Si le falta algo, escríbame y lo vemos juntos.</p><ul class="lst">';
    foreach ($l as $x) $h .= '<li><span class="ic">' . icono('check', 13) . '</span>' . esc($x) . '</li>';
    return $h . '</ul></div></div></section>';
}
