# Cómo informar al panel de la oficina

Cada agente, al terminar (o al terminar cada entrega importante), deja **una tarjeta por entrega** en el panel. El dueño solo mira el panel: si no está en el panel, no existe.

Panel: https://claude.ai/artifact/V3xEN4BoGpEmcp5S9KoRg4 · slug `e329682e-9a42-4a74-8d51-b71a934fbac9`

## PASO 0 (obligatorio, ANTES de empezar): tus tareas programadas

El dueño asigna, edita y borra tareas a cada trabajador desde el panel. Antes de hacer nada:

1. Carga `mcp__claude-artifacts__db_get` y lee `equipo/<agente>` del artefacto `e329682e-9a42-4a74-8d51-b71a934fbac9` para **cada** agente que representas (tabla de abajo). Si no existe, no hay cambios.
   **Nombres e ids:** cada trabajador tiene un id igual a su nombre (Laurik → `laurik`). Si el documento que lees tiene `renombrado_a`, el dueño le cambió el nombre: sigue a `equipo/<renombrado_a>` (puede haber varios saltos) y usa ESE id en todo, también en el campo `agente` de tus tarjetas. El campo `antes_ids` guarda los 2 nombres e ids anteriores, solo como historial para recuperar; no los uses.
2. `despedido: true` → ese agente está despedido: no hagas NADA de su trabajo (si representas a varios, haz solo el de los demás).
3. `principal_activa: false` → NO hagas tu trabajo principal de siempre; haz solo las tareas programadas. Si `principal` tiene texto, esa es la versión que manda el dueño de tu trabajo principal.
3. Para cada elemento de `tareas` con `activa: true`:
   - `cuando: "siempre"` → hazla en cada ejecución.
   - `cuando: "una"` → hazla solo si no tiene `hecha`; al terminar, márcala: `db_get` del documento, y `update` con `ifVersion` reescribiendo el array `tareas` igual pero con `"hecha": "AAAA-MM-DD"` en esa tarea.
   - Deja una tarjeta por cada tarea hecha con `"tarea_id": "<id de la tarea>"` y `"agente"`: así sale en su historial.
4. Si una tarea no se puede hacer (falta acceso, es ambigua o requiere pagar), tarjeta `estado:"error"` con el motivo y `tarea_id`.

| Tarea programada | Agentes que representa |
|---|---|
| LevanteHUB · Día completo (6:03) | clara, ivan-mila, leo |
| Curso gratis semanal (lunes) | teo |
| Oficina · Marketing clientes | sara |
| Oficina · Google Business | lucia |
| Oficina · Herramientas gratis | pau |
| Oficina · Oportunidades | bea |
| Oficina · Dirección · Resumen de Susanna (9:07) | susanna |
| [NUBE] Las 5 webs · Informe semanal | marta |
| [NUBE] LevanteHUB presencia online | alex |
| SEO semanal Fachadas Levante | jordi |
| Oficina · Captación · Raúl (leads 7:34) | raul |
| Oficina · Secretaría · Laurik (correo, PC de casa 8:43) | laurik |

## Qué se le enseña al dueño: solo lo pendiente (decisión del dueño, 8-dic-2026)

El dueño no quiere volver a leer lo que ya está hecho. Reglas para TODOS (tarjetas, supervisiones de los jefes, avisos de Karen, resúmenes de Susanna y chats):

1. **Tarea de una sola vez ya hecha y aplicada → no se vuelve a enseñar ni a recordar.** Su tarjeta queda en `hecho` y desaparece de los avisos y resúmenes. Antes de avisar de algo, comprueba en las tarjetas, en `oficina/estado/acciones-hechas.md` y en la web real que de verdad sigue pendiente (ejemplo: si toby.am ya tiene Search Console y Analytics, no se vuelve a pedir).
2. **Solo se enseña lo que no se ha podido hacer o se ha quedado pendiente**, con: qué falta, por qué no se pudo y qué tiene que hacer el dueño (una frase). Se recuerda una vez al día hasta que se haga.
3. **Tareas programadas diarias o semanales:** si han terminado bien, se marcan `hecho` en una línea, sin repetir el detalle. Si han fallado: `error` con el porqué y qué hay que hacer.
4. **Cuando lo pendiente se resuelve** (lo hace solo la tarea en su siguiente ronda, lo arregla un jefe o el supervisor, o lo hace el dueño), la tarjeta pasa a `hecho`, se borra su `accion_tuya` (`{"__delete__":true}`) y deja de salir en avisos y resúmenes.
5. Nunca se marca `hecho` algo sin comprobarlo.

## Herramienta

Usa `mcp__claude-artifacts__db_write` (si está diferida, cárgala con ToolSearch `select:mcp__claude-artifacts__db_write,mcp__claude-artifacts__db_get,mcp__claude-artifacts__db_query`). Un `db_write` cada vez, con todas las tarjetas del agente en `ops` (máx. 50).

- Tarjeta nueva: `{"op":"set","path":"tareas/<AAAA-MM-DD>_<depto>_<corto>","data":{...}}` sin `ifVersion`.
- Si el documento ya existe (por ejemplo, actualizar de `trabajando` a `hecho`): léelo antes con `db_get` y usa `{"op":"update", ..., "ifVersion": <versión>}`.

## Formato de la tarjeta (`data`)

```json
{
  "fecha": "2026-11-25",              // día de Madrid, obligatorio
  "hora": "07:52",                    // hora de Madrid al terminar
  "depto": "marketing",               // direccion | contenido | marketing | google | seo | herramientas | captacion | oportunidades
  "agente": "sara",                   // quién lo hizo (ver lista abajo); el panel coloca la tarjeta en su mesa
  "web": "aluacatering",              // levantehub | erevanprint | unicovalencia | aluacatering | fachadaslevante | todas
  "tipo": "reel",                     // guia | traduccion | curso | reel | short | video | post | resena | informe | herramienta | lead | oportunidad | seo
  "estado": "tu-ok",                  // hecho | tu-ok (espera revisión o que lo suba él) | trabajando | error
  "tarea": "Reel: menú de Navidad para empresas",   // título corto, máx. 70 caracteres
  "resumen": "Qué es y por qué, en 1-2 frases sencillas (máx. 200 caracteres).",
  "accion_tuya": "Subir a Instagram de ALUA a las 13:00",   // solo si el dueño tiene que hacer algo; si no, omítelo
  "enlaces": [{"t": "Descargar reel", "u": "https://..."}]  // solo https; 1-3 enlaces
}
```

Valores de `agente`: susanna, laurik, mher (sede) · clara, monica-y-mila, dr-joan, leo, sara (Nuri) · marta, alex, bea (Lumen) · nico, jordi, pau (Tuerca) · lucia, elena, raul (Rumbo).

## Vídeos e imágenes: que se vean DENTRO del panel (obligatorio)

El dueño y Susanna revisan reels, Shorts, posts y stories en el reproductor del panel, sin descargar nada. Para cada vídeo (.mp4) o imagen (.jpg/.png) que entregues:
1. Súbelo al panel con `mcp__claude-artifacts__upload_asset` (cárgala con ToolSearch): `slug` del panel y `files: [{"name": "AAAA-MM-DD-<web>-reel.mp4", "path": "<ruta local>"}]`. Máx. 32 MiB por archivo y 10 por llamada. Si te pide `shared_live`, repite la llamada con `"shared_live": "users"`.
2. Añade a la tarjeta el campo `"media": [{"tipo": "video"|"imagen", "url": "<url /_blob/... que devuelve>", "t": "Reel" | "Post 1" | "Story 1"...}]`. Máximo 8 elementos por tarjeta (el vídeo primero).
3. Mantén también el enlace al LEEME para copiar los textos.

Reglas:
- **Un vídeo = una tarjeta** con `tipo` `reel`, `short` o `video` y el enlace directo al .mp4 como **primer** enlace (el panel lo muestra como vídeo con ▶).
- Lenguaje de dueño de negocio, nada técnico. Sin markdown dentro de los textos.
- Si algo falla: tarjeta con `estado:"error"`, el motivo exacto en `resumen` y qué hacer en `accion_tuya`.
- No escribas en `dias/…`: eso es solo de Dirección.

## Accesos directos en cada tarjeta (obligatorio)

El dueño abre cada tarjeta y tiene que poder ver TODO lo que has hecho sin buscar. En `enlaces` pon un enlace por cada cosa que hayas creado, con un nombre claro (`t`) y la URL pública real (`u`, siempre https):

- Pieza publicada en la web: la URL española y, en la tarjeta de traducciones, la inglesa y la rusa.
- Vídeos: la copia en raw.githubusercontent.com del .mp4 (además del asset en `media`).
- Documento de textos (LEEME) en github.com.
- Informes, hojas de leads, oportunidades, PR: su enlace directo.

Traducciones: la URL usa el slug TRADUCIDO, el campo `slug` de `traducciones/<en|ru>/<slug_es>.json`, nunca el español. Rutas: `/en/guides/<slug>` o `/en/radar/<slug>`, `/ru/rukovodstva/<slug>` o `/ru/radar/<slug>`. Un 200 no basta: la web devuelve la portada con 200 cuando la ruta no existe. Comprueba con WebFetch que el título de la página es el del artículo; si sale la portada, la tarjeta va con `estado:"error"` y el motivo.

Textos para redes (campo `publicar`): uno por plataforma, adaptado y optimizado para su buscador: Instagram con gancho en la primera línea, palabras clave en el texto y máx. 5 hashtags; YouTube con título de 70 caracteres máximo con la palabra clave al principio y descripción con enlace y #Shorts; TikTok con texto corto y 3-5 hashtags si se publica allí.

## Reels, Shorts y posts que el director sube a mano: campo `publicar` (obligatorio)

Toda tarjeta con `estado: "tu-ok"` que haya que subir a una red lleva un campo `publicar`: una entrada por cada sitio donde va. El panel enseña el vídeo, un botón para descargarlo, el texto listo para copiar y un botón «Ya publicado aquí». Cuando el director marca todos, la tarjeta pasa sola a `hecho`.

```json
"publicar": [
  {"red": "instagram", "tipo": "Reel", "cuenta": "LevanteHUB", "texto": "Texto completo con emojis, enlace y hashtags"},
  {"red": "youtube", "tipo": "Short", "cuenta": "LevanteHUB", "titulo": "Título del Short", "texto": "Descripción con enlace y #Shorts"}
]
```

- `red`: `instagram`, `youtube`, `tiktok`, `facebook` o `google` (ficha de Google).
- `cuenta`: el nombre de la cuenta donde va (LevanteHUB, ALUA Catering, Único Valencia, Erevan Print, Fachadas Levante).
- `texto` (y `titulo` en YouTube): el texto final, completo, en español, para copiar y pegar tal cual. No pongas «ver LEEME».
- No hace falta hora: el director publica cuando puede.
- El vídeo tiene que estar subido como asset y puesto en `media` (sección anterior).
- `accion_tuya`: una frase corta, por ejemplo «Subir el reel a Instagram de LevanteHUB».

## ALUA Catering y ÚNICO Valencia: revisión de Susi (obligatorio)

Susi revisa todo lo que se va a publicar en **aluacatering** y **unicovalencia** desde la pestaña «Revisión de Susi» del panel. Ella **no lee español**: lee ruso o armenio. Por eso, en toda tarjeta con `web` = `aluacatering` o `unicovalencia` que lleve algo para publicar (reel, short, post, texto de web, publicación de ficha):

- `"texto"`: el texto EXACTO que se publicará, en español (caption del post, texto de la ficha, título y meta...). Máx. 1.500 caracteres. Las publicaciones siempre van en español.
- `"traduccion"`: `{"ru": "...", "hy": "..."}` con la traducción fiel al ruso y al armenio de `tarea` + `texto` (y del guion de voz si es un vídeo), para que entienda qué se publica. Lenguaje sencillo.
- `estado: "tu-ok"`.

Su respuesta queda en la colección `revisiones/<id de la tarjeta>` (`{"estado":"ok"|"cambios","nota"}`). Antes de preparar algo nuevo para esas dos webs, lee las revisiones de los últimos 7 días con `db_list` y aplica lo que pidió en `nota`.

## Si el panel no responde

Si `db_write` falla dos veces, guarda las mismas tarjetas como lista JSON en `oficina/estado/<AAAA-MM-DD>/<depto>.json` de este repo (commit y push). Dirección las sube al panel a las 9:07.

## Nombres de las tareas programadas (desde el 29-nov-2026)
Formato fijo, para que el dueño las reconozca en la lista: «<emoji> OFICINA · <Nombre del trabajador> · <qué hace> · <día/hora>»; jefes: «👔<emoji> JEFE · <Nombre> · Supervisa <área> · <hora>». Emojis: 🏛️ sede · 🟣 Nuri (contenido y marketing) · 🔵 Lumen (SEO y análisis) · 🟠 Tuerca (webs y herramientas) · 🟢 Rumbo (Google y captación). El nombre del trabajador es SIEMPRE el actual del panel (equipo/<id>.nombre). Cada mañana, la tarea de Susanna (9:07) compara los nombres de las tareas con el panel y, si el dueño ha renombrado a alguien, cambia el nombre de su tarea. No se usan nombres en clave (Chispa, Brújula, Romu…): cada tarea habla con el nombre del trabajador del panel.

## Errores graves y avisos importantes: Karen (desde el 29-nov-2026)
- Si un trabajador NO puede publicar o terminar su trabajo (falta acceso, sesión cerrada, web caída, sin créditos, datos que faltan), su tarjeta va en estado "error" y el título empieza por «⚠️ IMPORTANTE ·», con accion_tuya en una frase exacta (qué tiene que hacer el dueño y dónde).
- Si el trabajo de otras webs no depende de lo que falta, se publica igualmente; solo se para lo que está bloqueado.
- Karen, director de mantenimiento en Tuerca (🟠 OFICINA · Karen · 13:47 y 21:47), junta todos los problemas del día y manda UNA notificación «⚠️ IMPORTANTE — …» solo cuando hay algo nuevo y grave. Los demás trabajadores no mandan notificaciones salvo Romu y Mher, que avisan al publicar.

## Leer páginas web: nunca con WebFetch (decisión del dueño, 10-dic-2026)

La herramienta WebFetch de Claude pide permiso al dueño en cada tarea programada y la oficina se queda esperando. **Ningún agente usa WebFetch.** Para leer cualquier página pública (nuestras webs, la competencia, empresas para captar clientes) se usa el lector por GitHub, autorizado por el dueño para investigaciones SEO y revisiones:

```
gh repo clone Haruuth/levantehub-web -- --depth 1   # si no lo tienes ya (add_repo access push)
cd levantehub-web && ./scripts/leer-web.sh https://unicovalencia.com/ https://otra-web.es/pagina   # máx. 15 por llamada
```

Devuelve, por página: estado, dirección final, título, descripción, canonical, robots, H1-H3, enlaces y texto. WebSearch se sigue usando igual. Si una página no se puede leer, se apunta «sin dato» y se sigue: nunca se para la tarea esperando al dueño.


## Sugerencias de Romu aparte (dueño, 22-dic-2026)
Todas las propuestas (`tipo:"propuesta"`) salen SOLO en el recuadro «🔎 Sugerencias de Romu · todas las webs» del panel, no en «Te necesitan» ni en «Te toca a ti». Romu sigue investigando y proponiendo; el dueño elige en cada una:
- **Aplicar** → orden normal en `ordenes`.
- **Posponer 7 días** → la tarjeta lleva `pospuesta_hasta: "AAAA-MM-DD"`. Hasta esa fecha nadie la aplica ni la recuerda; después vuelve a salir sola.
- **Ignorar** → orden `accion:"ignorar"` en `hecho` (como antes).
- **Eliminar** → la tarjeta lleva `archivado` (fecha) y `eliminada_por_dueno: true`. No se aplica nunca ni se vuelve a proponer igual. Se puede recuperar en «Apartadas» (el panel quita esos campos y pone `recuperada`).
Tuerca y Romu: una propuesta con `archivado` o con `pospuesta_hasta` mayor que hoy NO se aplica sola ni se avisa por ella.

## Chat de órdenes (decisión del dueño, 22-dic-2026)

En el panel, cada tarjeta abierta (en «Te necesitan» y en «Lo que has pulsado Aplicar») tiene un botón **💬 Chat**, y abajo a la izquierda hay un chat general.
Cada mensaje del dueño es una orden en `ordenes` con `origen:"chat"`, `accion:"otra"` y `tarjeta:<id de la tarjeta>` (en el chat general, `tarjeta:"chat"`). La orden es el campo `texto`: es una corrección o instrucción concreta sobre ESA tarjeta, y manda sobre lo que se hubiera hecho antes en ella.
Quien la procese (Tuerca o el agente de la tarjeta) contesta SIEMPRE en esa misma orden: `prevision_texto` al empezar, `resultado` al terminar (con enlace si lo hay), `que_falta` si necesita al dueño, y `estado` (`trabajando`, `hecho`, `tu-ok` o `error`). El dueño lo lee como respuesta en el chat. Cuando la última orden de una tarjeta queda en `hecho`, la tarjeta y su chat desaparecen del panel; el historial queda en `ordenes`.

## Informes del repositorio privado (decisión del dueño, 22-dic-2026)

levantehub-web es privado: los enlaces `https://github.com/Haruuth/levantehub-web/blob/main/<ruta>` dan 404 al dueño. El panel los abre dentro, leyendo la copia del documento `informes/<id>` del artefacto, donde `<id>` es la ruta con todo lo que no sea letra, número, `_`, `.` o `-` cambiado por `_` (ejemplo: `seguimiento/oportunidades/toby/2026-12-22.md` → `informes/seguimiento_oportunidades_toby_2026-12-22.md`).
**Obligatorio:** quien ponga en una tarjeta un enlace a un archivo de levantehub-web, guarda también su copia con `db_write` (`set`): `{"ruta":"<ruta>","repo":"levantehub-web","contenido":"<texto del archivo, máx. 150 KB>","copiado":"AAAA-MM-DD"}`. Si el archivo cambia, vuelve a guardarlo. Los de levantehub-contenido (público) no hace falta.
