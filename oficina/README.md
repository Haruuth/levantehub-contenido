# Oficina LevanteHUB

> **⚠️ PRIORIDAD (5-dic-2026, decisión del dueño): las webs WordPress se publican y arreglan SIN navegador**, con la cola de órdenes de `oficina/wordpress/README.md`. Esto sustituye a «Claude in Chrome» en cualquier tarea que hable de WordPress (artículos de Monika, arreglos de Tuerca, mejoras de Lumen, órdenes del Ejecutor). Claude in Chrome solo se usa para las fichas de Google y el Planificador de Google Ads, o si la cola no responde (dilo en la tarjeta). Si el ordenador del dueño no está conectado, eso NO es un fallo de nadie: lo que necesite Chrome se deja para la siguiente vez sin marcarlo como IMPORTANTE, salvo que lleve más de 2 días sin hacerse.

> **DATOS OFICIALES DE GOOGLE (6-dic-2026, decisión del dueño): la oficina YA TIENE ACCESO OFICIAL a Google** con la cuenta de servicio Recolector (API, solo lectura, sin Chrome ni ordenador): Search Console, Google Analytics y YouTube (`seguimiento/datos/ultimo/` de `Haruuth/levantehub-web`, flujo «Recolector de métricas») y Google Ads Keyword Planner (`seguimiento/datos/keywords/ultimo.json`, `"estado": "ok"` desde el 6-dic-2026). Todas las tareas usan SIEMPRE estos datos oficiales: no se piden accesos al dueño para datos de Google, no se usa Chrome para sacar datos y un volumen solo es «sin dato» si de verdad no está en la API. Si un día `ultimo.json` sale en `error`, se relanza el flujo una vez; no es aviso IMPORTANTE.
>
> **Erevan Print NO tiene ficha de Google (6-dic-2026, decisión del dueño): olvidadla de momento.** Nadie propone, revisa ni pide nada de una «ficha de Google de Erevan Print», y no es fallo ni aviso. Las órdenes que la pidan se cierran como «descartado: Erevan Print no tiene ficha».
>
> **Volúmenes de búsqueda (Keyword Planner) SIN Chrome (5-dic-2026):** los saca cada día a las 6:37 la API de Google Ads con la cuenta Recolector (solo lectura). Resultado en `Haruuth/levantehub-web` → `seguimiento/datos/keywords/ultimo.json`; para pedir palabras exactas, añádelas en `pedidas` de `seguimiento/keywords-semillas.json` y haz push. Solo si `ultimo.json` está en `error` se usa el Planificador con Chrome.

> **CORREO PARA LAURIK (14-dic-2026, decisión del dueño):** el lector del buzón secretaria@levantehub.es está en **https://levantehub.es/oficina/api/correo-13d14b4c9d97.php** (parámetros `?dias=N&limite=N&carpeta=todas|entrada`; devuelve JSON con de, para, asunto, fecha, adjuntos, texto, carpeta y no_leido). Lee el buzón directamente del servidor: no hacen falta contraseñas. El antiguo de erevanprint.com YA NO EXISTE: erevanprint.com es la web de un cliente y no se guarda nada de la oficina ahí. Código en `Haruuth/levantehub-web` → `sitios/oficina/web/api/`.

Mapa de la oficina de agentes de LevanteHUB. Cada departamento es un agente (tarea programada en la nube) que trabaja para las webs de la cartera y deja su trabajo en el **panel visual**:

**Panel:** https://claude.ai/artifact/V3xEN4BoGpEmcp5S9KoRg4

**Dirección:** Haruuth (director, dueño) y Susanna «Susi» (directora, al mismo nivel). Susanna lleva además el **Instagram de ALUA Catering y Único**: todo lo que se vaya a publicar en esos Instagram pasa por su revisión (panel en ruso/armenio; las publicaciones siempre en español).

El dueño (Haruuth) habla español y no es programador. Lo mira cada mañana: quiere ver de un vistazo qué hizo cada departamento, para qué web y qué le toca a él. **Nada de notificaciones largas**: solo Dirección manda UN aviso corto al día con el enlace al panel.

## Webs de la cartera (gestionadas por la oficina)

| Web | Ficha | Prioridad |
|---|---|---|
| levantehub.es | [clientes/levantehub.md](clientes/levantehub.md) | Sede central, la que tiene que generar ingresos recurrentes |
| erevanprint.com | [clientes/erevanprint.md](clientes/erevanprint.md) | Alta |
| unicovalencia.com | [clientes/unicovalencia.md](clientes/unicovalencia.md) | Alta |
| aluacatering.es | [clientes/aluacatering.md](clientes/aluacatering.md) | Alta |
| fachadaslevante.es | [clientes/fachadaslevante.md](clientes/fachadaslevante.md) | Alta (ticket alto) |
| toby.am | clientes/toby.md (la crea el Ejecutor con la orden «toby-publicar») | Alta (tienda online nueva, 7-dic-2026) |

**Toby (toby.am): cómo se cambia y se publica (decisión del dueño, 7-dic-2026: todo en la nube, sin ordenadores).** La web buena está en el repo Haruuth/levantehub-web, carpeta `sitios/toby/web/` (léete `sitios/toby/LEEME.md`). Cualquier cambio de Toby se hace ahí, commit y push a main: el flujo «Toby: publicar y dominio» (`.github/workflows/toby.yml`) lo sube solo al hosting con la API de cPanel. NUNCA edites los archivos de Toby directamente en cPanel ni con Chrome: la siguiente publicación los pisaría. `products.js` e `img/` solo están en el hosting y el flujo no los toca. Comprobar dominio, DNS y web: Actions → «Toby: publicar y dominio» → `estado`. Lo único que sigue necesitando Chrome son Search Console y Analytics (alta una sola vez).

**ÚNICO: portada y /cocteles/ (archivos sueltos, no WordPress) — sin Chrome desde el 8-dic-2026.** Se cambian en Haruuth/levantehub-web → `sitios/unico/estatico/` (lee `sitios/unico/LEEME.md`) y se suben con el flujo «ÚNICO: páginas sueltas» (`unico-estatico.yml`, modo `subir`; `deshacer` vuelve a la copia de `sitios/unico/antes/`). Antes de cambiar un archivo, baja la versión publicada con curl.

**Fuera de la oficina por ahora:** charliebrownie.es y lapizcadesal.es (pagan poco y los dueños no quieren ciertos cambios). Ningún agente las toca ni las incluye en informes. Única excepción (27-nov-2026): Lucía publica una novedad semanal en sus fichas de Google, y nada más.

## Departamentos y agentes

| Departamento | Agente | Qué hace | Cuándo | Tarea programada |
|---|---|---|---|---|
| Dirección (en la sede) | Susanna | Resumen del día en el panel + UN aviso corto | Diario 9:07 | «Oficina · Dirección (resumen 9:07)» |
| Contenido y Academia | Lumen | Pieza del día, traducciones EN/RU, curso del lunes | Diario 6:03 · lunes 4:37 | «LevanteHUB · Día completo», «Curso gratis semanal» |
| Marketing | Nuri | Reels/Shorts de LevanteHUB (en Día completo) y de un cliente cada día | Diario 7:51 | «Oficina · Marketing clientes» |
| Google Business | Rumbo (jefe) · Lucía | Lucía publica las novedades de las fichas: LevanteHUB a diario; lun Reformanova y Fachadas; mar UNICO (cócteles/cachimbas) e ICONIC; mié Charlie Brownie, La Pizca de Sal y ALUA; jue Vahe Photo | Diario 10:37 | «Lucía · Novedades en las fichas de Google» |
| SEO y Webs | Tuerca | Search Console, informe semanal y mejoras | Lunes (Fachadas) · domingo | «SEO semanal Fachadas Levante», «[NUBE] Las 5 webs · Informe semanal», «LevanteHUB presencia online» |
| Herramientas gratis | Chispa | Una herramienta gratis nueva o mejorada para autónomos en levantehub.es (en rama + PR, tú apruebas) | Miércoles 10:23 | «Oficina · Herramientas gratis» |
| Captación | Faro | Negocios de Valencia que necesitan a LevanteHUB (lista para llamar) | Pausada | «Leads diarios pymes Valencia» (encender cuando quieras) |
| Oportunidades | Brújula | Ideas de negocio reales con inversión, margen y riesgo | Viernes 11:29 | «Oficina · Oportunidades» |

Instrucciones de cada puesto: [departamentos/](departamentos/). Cómo informar al panel: [PROTOCOLO-PANEL.md](PROTOCOLO-PANEL.md).

## Jefes de departamento: supervisión (desde 27-nov-2026)
Cada jefe revisa a diario que su departamento no tenga fallos y, si algo no se hizo o se hizo mal, lo arregla ese mismo día (lo rehace o relanza la tarea una vez). Nunca crean, borran ni cambian tareas programadas: si algo hay que cambiar, lo proponen en su tarjeta.
| Jefe | Supervisa | Cuándo | Tarea |
|---|---|---|---|
| Nuri | Contenido y Marketing (clara, monica-y-mila, dr-joan, leo, sara) | 9:23 y 16:23 | «Nuri · Supervisión de Contenido y Marketing» |
| Rumbo | Google Business y Captación (lucia, elena, raul) | 12:23 | «Rumbo · Supervisión de Google Business y Captación» |
| Tuerca | Webs, SEO técnico y Herramientas (nico, jordi, pau) + salud de las 5 webs | 11:53 | «Tuerca · Supervisión de Webs y Herramientas» |
| Lumen | SEO, Análisis y Oportunidades (marta, alex, bea) | 21:13 | «Lumen · Supervisión de SEO, Análisis y Oportunidades» |

## Reglas de toda la oficina

- **AUDITOR SEO OBLIGATORIO (orden del dueño, 22-dic-2026): toda página, artículo o mejora en cualquier web, actual o futura, pasa la skill `auditor-seo` (`.claude/skills/auditor-seo/SKILL.md`, misma copia en levantehub-web) antes de publicarse o darse por buena.** Sin datos inventados, sin relleno, en el idioma de su público, ancho completo y móvil primero, y con el informe final de la skill.

- **LO HECHO SE QUITA DE PENDIENTES, PARA SIEMPRE (orden del dueño, 16-dic-2026).** Todo lo que ya se ha aplicado o publicado con éxito deja de salir como pendiente: ni en «Te necesitan», ni en «Romu propone», ni en los avisos de Karen. Al terminar algo: la orden en `hecho` con `resultado` (qué se hizo, en una frase, con el enlace directo) y `hecho_en`, la tarjeta en `hecho` y su `accion_tuya` borrada. El dueño ve lo hecho (qué, cuándo y enlace) en el recuadro «📋 Lo que has pulsado «Aplicar» y ✅ lo ya hecho» de la oficina. Una tarjeta `hecho` nunca lleva un «⚠️ IMPORTANTE»: si de verdad falta un dato del dueño, va en una tarjeta aparte en `tu-ok`. Karen no avisa de nada cuya orden ya esté `hecho`.
- **ANCHO COMPLETO DE VERDAD (orden del dueño, 16-dic-2026, repetida muchas veces).** Toda página o artículo nuevo, mejorado o actualizado, en cualquier web (WordPress, páginas sueltas de ÚNICO, levantehub.es, Toby), ocupa todo el ancho también en pantallas grandes (el monitor del dueño es de 2560 px) y es responsive en móvil. Nada de contenedores con ancho fijo en píxeles (`max-width:1160px`, `1240px`, `width:min(1180px,…)`…): todo el ancho con margen (`calc(100% - clamp(28px,6vw,160px))` o `max-width:none` + `padding` 5vw). Solo los párrafos largos pueden tener ancho de lectura (máx. 75ch). Comprobación obligatoria antes de dar algo por hecho: pedir a «Tuerca · Manos en el PC de casa» (colección `chrome_pendiente`, tipo `otro`) que mida a 2560 px el % del ancho que usa el contenido (85 % o más). Detalle en `oficina/wordpress/README.md`.
- **No tocar la configuración ni el aspecto de las páginas de WordPress (decisión del dueño, 2-dic-2026).** Al editar el contenido de una página o entrada: no cambies nunca su plantilla (en ALUA las páginas usan «Elementor a ancho completo», `elementor_header_footer`), ni el título visible, ni la cabecera, el pie, el autor o la fecha, ni los ajustes de Astra o Elementor. Una página nueva copia la plantilla y los ajustes de una que ya exista en esa web. Después de guardar, abre la página pública y comprueba que se ve igual que antes, sin el título de WordPress ni «Por admin / fecha»; si algo cambió, déjalo como estaba. El 2-dic se rompieron así Empresas, Coffee Break y A domicilio de ALUA.

1. **Preparan, el dueño aprueba.** Nada se publica en redes, fichas de Google ni webs de clientes sin su OK (estado `tu-ok` en el panel). Excepciones: LevanteHUB, que ya publica sola su pieza diaria; las redes de LevanteHUB que publica Leo; y las novedades de las fichas de Google que publica Lucía (sin inventar nada).
2. **Todo gratis** hasta que LevanteHUB tenga ingresos recurrentes: no contratar servicios ni gastar créditos de más (ElevenLabs: una generación por pieza, sin repetir).
3. **Nada inventado:** ni datos, ni reseñas, ni precios, ni teléfonos. Si falta un dato, se pide en `accion_tuya`.
4. **Todo por WhatsApp:** reservas, contacto y presupuestos de las webs van al WhatsApp de cada negocio.
5. **Cero spam:** no enviar emails ni mensajes en frío a negocios (LSSI art. 21).
6. Este repo es **público**: aquí no van precios internos, contraseñas ni datos personales.

## Artículos nuevos en las webs WordPress (regla del dueño, 4-dic-2026)
- **Sin comentarios nunca.** Todas las webs llevan el plugin `levantehub-sin-comentarios` (mu-plugins) que los cierra siempre; no lo quites ni abras comentarios.
- **Mismo formato que el resto de artículos de esa web**, nada de texto plano: cabecera grande con foto, datos clave en tarjetas, bloques con fondo de color, platos/servicios en tarjetas, botones de reservar/contactar, preguntas frecuentes desplegables y la misma tipografía y colores de la web.
- Modelo de referencia: Charlie Brownie «Menú para grupos en Valencia» (charliebrownie.es/menu-grupos-valencia/, clases `.cba` + `.cbx`). Copia su estructura y adáptala a los colores de cada web.
- Antes de publicar, míralo en ordenador y en móvil. No inventes datos (platos, precios, horarios): solo lo que dé el negocio.

## REGLA DEL DUEÑO (6-dic-2026): diseño de artículos y páginas nuevas en las webs WordPress
- Todo artículo o página nueva va a PANTALLA COMPLETA (de borde a borde, sin márgenes blancos a los lados ni cajas encajonadas) y con el MISMO diseño de la web donde se publica: mismos colores, letras, botones y estilo que su portada y sus páginas de servicio. Nada de diseños de otra web (ni el de LevanteHUB en Erevan Print, ni temas navideños distintos al estilo de la web).
- Nunca se mete HTML con «reemplazar» dentro de páginas de Elementor sin comprobar después la página pública (el 6-dic se rompieron las 3 portadas de Erevan Print).
- Toda página nueva tiene que tener acceso visible desde la web (menú, portada o la página de servicio que le corresponde), no solo desde la campanita. Si para eso hay que tocar menú o portada, se propone al dueño con captura de cómo quedaría.
- Después de publicar o cambiar cualquier página: abrirla en el navegador a pantalla completa y en móvil, y comprobar que se ve bien antes de dar la tarjeta por hecha.

## Leer páginas web: nunca con WebFetch (decisión del dueño, 10-dic-2026)

La herramienta WebFetch de Claude pide permiso al dueño en cada tarea programada y la oficina se queda esperando. **Ningún agente usa WebFetch.** Para leer cualquier página pública (nuestras webs, la competencia, empresas para captar clientes) se usa el lector por GitHub, autorizado por el dueño para investigaciones SEO y revisiones:

```
gh repo clone Haruuth/levantehub-web -- --depth 1   # si no lo tienes ya (add_repo access push)
cd levantehub-web && ./scripts/leer-web.sh https://unicovalencia.com/ https://otra-web.es/pagina   # máx. 15 por llamada
```

Devuelve, por página: estado, dirección final, título, descripción, canonical, robots, H1-H3, enlaces y texto. WebSearch se sigue usando igual. Si una página no se puede leer, se apunta «sin dato» y se sigue: nunca se para la tarea esperando al dueño.


## LevanteHUB: solo páginas que venden (decisión del dueño, 12-dic-2026)

LevanteHUB tenía 147 páginas en Google y solo 8 clics en 28 días: las guías generales (modelos de Hacienda, Verifactu, calendarios, etc.) compiten con Hacienda y grandes webs y no posicionan. **Desde el 12-dic no se escriben más guías generales de LevanteHUB.** Los temas generales de la cola están en estado «pausado» y nadie (Monika, Romu, Lumen) los publica ni los vuelve a meter. LevanteHUB solo trabaja **páginas de servicio con búsqueda de compra en Valencia** (SEO Valencia, diseño web Valencia, Google Maps Valencia, webs para restaurantes, precio de una web, mantenimiento web): están en investigacion/cola-diaria.json con tipo «pagina-que-vende» y las hace Claude desde el chat del dueño, no Monika. Las webs de clientes siguen igual.

**Toby.am y competencia (decisión del dueño, 16-dic-2026).** Objetivo: mejorar notablemente las ventas de Toby.am y llegar a más gente en toda Armenia, en los 3 idiomas; toda la oficina trabaja Toby igual que las demás webs (Romu investiga SEO, ventas y competencia en su ronda de las 17:17; Tuerca publica todas sus propuestas y las de investigacion/toby-temas.json sin esperar al dueño; Álex mide ventas: carrito, Toby Box y WhatsApp). En Fachadas, ÚNICO, ALUA, Erevan Print, LevanteHUB y Toby, Romu analiza a fondo a los competidores que salen arriba (por qué están arriba, por qué venden más, qué búsquedas trabajan, autoridad de dominio con herramientas gratis, cómo superarles) en seguimiento/romu/competencia-<web>.json. Charlie Brownie y La Pizca de Sal: solo investigación (domingos), sin cambios.

## FOTOS DE ÚNICO: NUNCA FOTOS DE ICONIC (orden del dueño, 20-dic, para siempre)
- El FUTBOLÍN es de ÚNICO (ICONIC no tiene futbolín): la foto `futbolin` SÍ vale para ÚNICO. Lo de ICONIC es la máquina de dardos negra con luces LED: las fotos `u-catering` y `u-catering2` son de ICONIC y están PROHIBIDAS en páginas, posts o fichas de ÚNICO (corrección del dueño, 20-dic 20:12).
- Cada foto tiene que coincidir con lo que dice el texto de al lado: cachimbas → `u-shisha`/`shisha`; dardos y futbolín → `u-dardos`/`u-dardos2`; el local → `hero`/`u-barra`/`ambiente`; DJ → `dj`.
- Horario real de ÚNICO: tardeo con DJ y música comercial viernes y sábado de 19:00 a 22:00; martes, miércoles y domingo dardos y futbolín (se paga por partida); abre martes a domingo de 18:00 a 02:00; lunes cerrado. No escribir «tardeo todos los días desde las 18:00».
- Las fotos `u-catering-mesa` y `u-catering-mesa2` (mesas blancas, pared verde oscura) SOLO en apartados de eventos con catering.
- Fotos reales nuevas de ÚNICO (dic-2026): `tardeo-hero`, `tardeo-pista`, `tardeo-barra`, `tardeo-cachimbas`, `tardeo-brindis`, `tardeo-ambiente`, `tardeo-mesas`. Usarlas para tardeo y ambiente.
- «tardeo valencia» = 1.000 búsquedas/mes (Keyword Planner, 20-dic); sus variantes salen dentro de esa. Página objetivo: /tardeo-en-valencia/.
- Antes de publicar una página nueva de ÚNICO, mirar cada foto y cada horario contra esta lista.
