
## 2026-11-25 (Susi)
- AVISO · hreflang: no aparece `hreflang` en el HTML de https://levantehub.es/radar/boton-mensaje-google-maps ni en sitemap.xml (curl, 25-nov). Archivo probable: levantehub-web (layout/metadata de páginas con traducción). Revisar.
- AVISO · Traducciones EN/RU de google-ads-negocio-local y publicaciones-ficha-google-black-friday-navidad: rutas de menú de Google Ads y de «Posts» sin nombre oficial verificado en inglés/ruso.
- AVISO · Windsor.ai (prueba) solo ofrece 30 días de histórico: no hay comparación con los 28 días anteriores.

## 2026-11-26
- Sin hreflang visible en /academia/guias/google-ads-negocio-local (código levantehub-web).
- support.google.com bloqueado para WebFetch/curl: tutoriales sin rutas de menú verificadas.
- 27-nov: ElevenLabs sin créditos (16 de 131000). Ampliar plan. hreflang no visible en HTML de piezas (levantehub-web).

## 29-nov-2026
- Fuentes oficiales del .es (dominios.es, administracion.gob.es) no legibles desde esta ejecución (WebFetch PROVENANCE_REQUIRED; el shell bloquea dominios externos). El tutorial «comprar-dominio-es» solo afirma pasos generales; revisarlo con la fuente oficial.
- hreflang ES de la pieza de hoy apuntaba a /servicios-web/guias/comprar-dominio-es (es_path de traducciones corregido a /servicios-web/comprar-dominio-es).

## 30-nov-2026
- Ayuda oficial de Google (inspección de URL, FAQ de rastreo) no legible desde la nube (curl 403 del proxy; WebFetch PROVENANCE_REQUIRED). El tutorial «comprobar-indexacion-web» usa solo pasos ya verificados en el tutorial de sitemap (22-nov) y lo dice. Revisar contra support.google.com/webmasters/answer/9012289.
- hreflang (alternate) sin aparecer en el HTML de la pieza de hoy en ES, EN y RU (levantehub-web). Persiste desde el 27-nov.
- Herramientas db_write/upload_asset de la Oficina no disponibles en la tarea de las 6:03: tarjetas en oficina/estado/2026-11-30/pendientes.json.
- Panel: el script de panel.html quedaba roto al insertar los datos (el marcador aparecía dos veces). Arreglado el 30-nov: ahora usa /*"+"DATOS*/. Si el panel salió en blanco el 29-nov, era por esto.
