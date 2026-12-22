# Cómo publica y arregla la oficina las webs WordPress (sin navegador)

Decisión del dueño (5-dic-2026): **la oficina no depende de su ordenador ni de su Chrome**. Para cualquier cambio en las webs WordPress
(unicovalencia.com, aluacatering.es, fachadaslevante.es, erevanprint.com, charliebrownie.es, lapizcadesal.es) se usa esta cola,
NO Claude in Chrome. Chrome solo queda para lo que la cola no puede hacer (fichas de Google, Planificador de Google Ads).

## Cómo funciona
1. Añade la orden al final de `oficina/wordpress/<web>.json` (una lista JSON) con un `id` único (`AAAA-MM-DD-<agente>-<algo>`), git pull --rebase, commit y push a main.
2. Pide a la web que la ejecute ya: `curl -s -X POST https://<web>/wp-json/lh-oficina/v1/procesar` (si responde `nuevas: {}` espera 1-5 minutos —GitHub tarda en servir el cambio— y repite; la web también lo revisa sola cada 5 minutos).
3. Lee el resultado: `curl -s "https://<web>/wp-json/lh-oficina/v1/resultado?id=<id>"` → `ok`, `link`, `id` del post o el `error`.
4. Comprueba siempre la página pública (curl 200, y que se ve bien).

Nunca repitas un `id`: cada id se ejecuta una sola vez. No borres órdenes antiguas (sirven de registro).

## Órdenes
- **guardar** (crear o actualizar una entrada/página):
  `{"id":"…","accion":"guardar","tipo":"post","estado":"publish","titulo":"…","slug":"…","contenido_archivo":"oficina/wordpress/contenido/<web>/<slug>.html","extracto":"…","seo_titulo":"…","seo_desc":"…","categorias":[1],"imagen_url":"https://…/foto.jpg","imagen_alt":"…"}`
  Para actualizar una existente añade `"post_id":123`. El contenido largo va en un archivo `.html` del repo (`contenido_archivo`); también vale `"contenido":"…"` corto.
- **reemplazar** (arreglar un enlace o texto exacto; si no das `post_id`, lo cambia en todas las entradas, páginas, plantillas de Elementor —cabecera/pie— y menús donde aparezca):
  `{"id":"…","accion":"reemplazar","buscar":"https://web.es/pagina-rota/","poner":"https://web.es/pagina-buena/"}`
- **papelera** (reversible): `{"id":"…","accion":"papelera","post_id":123}`
- **meta** (solo con la versión 1.1 del plugin instalada; si no, se gasta el id con «Acción desconocida»): ocultar de Google o el título de la plantilla, sin tocar el diseño:
  `{"id":"…","accion":"meta","post_id":123,"meta":{"_yoast_wpseo_meta-robots-noindex":"1"}}` · título de la plantilla oculto: `{"site-post-title":"disabled"}` · `""` lo deshace.
- **redireccion** (solo con la versión 1.1): `{"id":"…","accion":"redireccion","de":"/pagina-vieja/","a":"/"}` (301 solo si la vieja da 404; `"quitar":true` la deshace).
- **purgar** (limpiar caché): `{"id":"…","accion":"purgar"}`

## Para leer (sin cola)
- `GET https://<web>/wp-json/lh-oficina/v1/buscar?texto=<enlace o texto>` → qué páginas publicadas (o plantillas/menús) lo contienen.
- `GET https://<web>/wp-json/lh-oficina/v1/leer?slug=<slug>` (o `?id=`) → contenido en bruto de una página publicada, para copiar el diseño de los artículos que ya existen.
- La API normal de WordPress (`/wp-json/wp/v2/posts`, `/pages`, `/categories`, `/media`) para listar.

## Reglas

- **Idioma de los textos de LevanteHUB (orden del dueño, 22-dic):** todo lo que la oficina ponga en una web (pie «Desarrollado por», avisos, botones, globos) va en el idioma de la página que lee el visitante, nunca en español si la web no es española. erevanprint.com: armenio, ruso e inglés según la página. El pie se traduce en el servidor con lh-credito-idioma.php.
- **SIN TÍTULO DE PLANTILLA NI «POR ADMIN / FECHA» (orden del dueño, repetida muchas veces; última el 22-dic-2026, muy enfadado): toda página o artículo de cualquier web WordPress lleva SIEMPRE la orden `meta` con `{"site-post-title":"disabled"}` justo después de `guardar`**, también al mejorar una que ya existe. Así desaparecen el título gris de la plantilla de Astra y la línea «Por admin / fecha»; la página muestra solo su propio H1. Antes de dar nada por hecho, comprueba en `/wp-json/wp/v2/pages` y `/posts` (`_fields=id,slug,meta`) que ninguna publicada tiene `site-post-title` distinto de `disabled`.
- **ANCHO COMPLETO DE VERDAD (orden del dueño, 16-dic-2026, repetida muchas veces): toda página o artículo nuevo, mejorado o actualizado ocupa todo el ancho también en pantallas grandes (su monitor es de 2560 px).** Ningún contenedor con ancho fijo en píxeles (prohibido `max-width:1160px`, `1240px`, `1280px`, `width:min(1180px,…)`…): usa `width:calc(100% - clamp(28px,6vw,160px))` o `max-width:none` con `padding` de 5vw. Secciones, fondos, rejillas, tarjetas y tablas de lado a lado; solo los párrafos largos pueden tener ancho de lectura (máx. 75ch). Antes de darla por hecha: revisa el código y pide a «Tuerca · Manos en el PC de casa» (colección `chrome_pendiente` de la oficina, tipo `otro`) que mida a 2560 px qué % del ancho usa el contenido (85 % o más) y que mire el móvil.
- **MÓVIL PRIMERO Y RESPONSIVE (orden del dueño, 16-dic-2026): todo artículo o página nueva se escribe primero para el móvil** (una columna, letra de 16 px o más, botones de 44 px de alto como mínimo y a todo el ancho, nada que se salga de la pantalla ni barra lateral de desplazamiento) y se amplía con `@media (min-width:…)` para tableta, ordenador y pantallas de 2560 px, donde ocupa todo el ancho (regla de arriba). Antes de darla por hecha: capturas a 390 px (móvil), 768 px (tableta), 1440 px y 2560 px, y comprobación de que `scrollWidth` no pasa del ancho de la pantalla en ninguna.
- Diseño: los artículos nuevos copian la estructura y los estilos del último artículo bien diseñado de esa web (léelo con `leer`); nunca texto plano. Comentarios siempre cerrados (lo fuerza un plugin).
- Nunca cambies plantilla, cabecera, pie, menús completos ni ajustes de Astra/Elementor: `reemplazar` es solo para enlaces o textos rotos concretos.
- charliebrownie.es y lapizcadesal.es: solo lo que el dueño haya aprobado (botón Aplicar).
