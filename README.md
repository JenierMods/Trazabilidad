# Jenier · Trazabilidad Bovina

Página de servicio de trazabilidad bovina en Nicaragua (jeniermods.com), hecha en PHP sin base de datos.

## Archivos
- `index.php`: página principal.
- `departamento.php`: una página por departamento o región (`/trazabilidad-bovina/chontales`, etc.).
- `404.php`: página de "no existe".
- `sitemap.php`: mapa del sitio para Google (`/sitemap.xml`).
- `includes/config.php`: **datos del sitio** (nombre, WhatsApp, número de habilitación, servicios, departamentos y preguntas).
- `includes/header.php`, `includes/footer.php`, `includes/bloques.php`: partes que se repiten.
- `assets/`: estilos, animaciones e imágenes.
- `.htaccess`: direcciones bonitas, https, seguridad y caché.

## Panel privado (/panel)
Desde `https://jeniermods.com/panel` el dueño cambia fotos, número de habilitación, WhatsApp, textos, servicios, preguntas, requisitos y departamentos, sin tocar código.

- La primera vez pide un **código de inicio**: está en la carpeta privada `datos-traza` (al lado de `public_html`), archivo `codigo-de-inicio.txt`.
- La contraseña se guarda cifrada en `datos-traza/clave.json`. Si la olvida, borre ese archivo y entre de nuevo al panel.
- Los datos van en `datos-traza/contenido.json` y `datos-traza/fotos.json`. Cada cambio deja una copia en `datos-traza/copias/`.
- Las fotos que sube el panel quedan en `fotos/` (se crea sola).
- Si el hosting no deja crear `datos-traza`, se usa `datos/` dentro del sitio, bloqueada desde internet.

## Archivos del panel
- `panel/index.php`, `panel/panel.css`, `panel/panel.js`
- `includes/datos.php` (guardar y leer datos), `includes/panel-auth.php` (seguridad), `includes/imagen.php` (fotos), `includes/panel/` (pantallas)
- `trabajo.php`: página con todas las fotos (`/trabajo`)
