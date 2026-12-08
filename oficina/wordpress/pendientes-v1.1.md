# Pendiente hasta que las webs tengan la cola v1.2 (6-dic-2026)

v1.2 = v1.1 + «actualizar_archivo»: después de esta subida, las próximas versiones de la cola y de lh-*.php las instala la oficina sola con una orden {"accion":"actualizar_archivo","archivo":"levantehub-oficina-cola.php"}. Ya no hace falta cPanel.

Aprobado por el dueño el 6-dic. La cola instalada (v1.0) no sabe cambiar «ocultar de Google», el título de la plantilla ni redirecciones.
Cuando `oficina/widgets/wordpress/levantehub-oficina-cola.php` (v1.1) esté subido a wp-content/mu-plugins de cada web, el Ejecutor mete estas órdenes en la cola:

- aluacatering.es: `meta` post 2744 (/pedir-presupuesto/) `{"_yoast_wpseo_meta-robots-noindex":"1"}`.
- charliebrownie.es: `redireccion` /restaurante-en-extramurs-valencia-2/ → / y /charlie-brownie/ → /.
- charliebrownie.es: `meta` `{"site-post-title":"disabled"}` en portada 218, Contacto 153, Aviso legal 190, Cookies 111 y Privacidad 103 (queda solo el título del diseño; comprobar que se ve igual). **HECHO 6-dic 23:20.**
- erevanprint.com: subir también `media/seo/lh-seo-ajustes.php` v1.2 (el título de /en/ lo fija ese archivo; en Yoast ya está el nuevo).
- fachadaslevante.es: la línea pequeña «Rehabilitación y pintura de fachadas en Valencia» la mete dentro del H1 un complemento de la web (clase flsl-kicker), no el contenido: hay que cambiarlo en ese complemento.

Ya hechos el 6-dic: /presupuesto-whatsapp/ de ALUA y de Fachadas ya estaban ocultas de Google (noindex).

Añadido el 6-dic (20:25) por el Ejecutor (órdenes del panel de métricas; las webs siguen en v1.0: la cola contestó «Acción desconocida: redireccion» en charliebrownie.es y unicovalencia.com):
- charliebrownie.es: repetir las 2 redirecciones con ids nuevos (los ids 2026-12-06-ejecutor-charlie-redir-* ya se gastaron).
- unicovalencia.com: `redireccion` /eventos/ → /reservas-para-grupos-valencia/, /galeria/ → /, /dardos/ → /dardos-en-valencia/ (ids nuevos; los 2026-12-06-ejecutor-unico-redir-* ya se gastaron).
- unicovalencia.com: página «Dardos en Valencia» creada en BORRADOR (post 20096). Falta: `meta` 20096 {"site-post-title":"disabled"} y luego `guardar` con post_id 20096 y estado publish; comprobar que se ve como la de Navidad (sin título de WordPress). El enlace desde la portada no se puede poner con la cola: la portada de ÚNICO es un archivo estático (index.html) fuera de WordPress.

Actualizado el 8-dic (Ejecutor): las redirecciones de ÚNICO (/eventos/, /galeria/, /dardos/) ya funcionan (301 comprobado). La portada y /cocteles/ de ÚNICO ya NO necesitan Chrome: se cambian en Haruuth/levantehub-web → sitios/unico/estatico/ con el flujo «ÚNICO: páginas sueltas» (unico-estatico.yml, modo subir; deshacer sube sitios/unico/antes/). Antes de cambiar un archivo, baja la versión publicada.
