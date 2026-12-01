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

## Cuando le den el número de habilitación del IPSA
En `includes/config.php`, cambie:

    define('HABILITACION', '');

por su número, por ejemplo:

    define('HABILITACION', '12345');

Así la página mostrará "Operador habilitado por el IPSA · N.º 12345". Mientras esté vacío, la página no dice que está habilitado.

## Fotos
Las fotos actuales son de prueba, con licencia libre (créditos en el pie de página). Para cambiarlas, reemplace los archivos de `assets/img/` con el mismo nombre y tamaño parecido.
