# Oficina LevanteHUB

> **⚠️ PRIORIDAD (5-dic-2026, decisión del dueño): las webs WordPress se publican y arreglan SIN navegador**, con la cola de órdenes de `oficina/wordpress/README.md`. Esto sustituye a «Claude in Chrome» en cualquier tarea que hable de WordPress (artículos de Monika, arreglos de Tuerca, mejoras de Lumen, órdenes del Ejecutor). Claude in Chrome solo se usa para las fichas de Google y el Planificador de Google Ads, o si la cola no responde (dilo en la tarjeta). Si el ordenador del dueño no está conectado, eso NO es un fallo de nadie: lo que necesite Chrome se deja para la siguiente vez sin marcarlo como IMPORTANTE, salvo que lleve más de 2 días sin hacerse.

> **DATOS OFICIALES DE GOOGLE (6-dic-2026, decisión del dueño): la oficina YA TIENE ACCESO OFICIAL a Google** con la cuenta de servicio Recolector (API, solo lectura, sin Chrome ni ordenador): Search Console, Google Analytics y YouTube (`seguimiento/datos/ultimo/` de `Haruuth/levantehub-web`, flujo «Recolector de métricas») y Google Ads Keyword Planner (`seguimiento/datos/keywords/ultimo.json`, `"estado": "ok"` desde el 6-dic-2026). Todas las tareas usan SIEMPRE estos datos oficiales: no se piden accesos al dueño para datos de Google, no se usa Chrome para sacar datos y un volumen solo es «sin dato» si de verdad no está en la API. Si un día `ultimo.json` sale en `error`, se relanza el flujo una vez; no es aviso IMPORTANTE.
>
> **Erevan Print NO tiene ficha de Google (6-dic-2026, decisión del dueño): olvidadla de momento.** Nadie propone, revisa ni pide nada de una «ficha de Google de Erevan Print», y no es fallo ni aviso. Las órdenes que la pidan se cierran como «descartado: Erevan Print no tiene ficha».
>
> **Volúmenes de búsqueda (Keyword Planner) SIN Chrome (5-dic-2026):** los saca cada día a las 6:37 la API de Google Ads con la cuenta Recolector (solo lectura). Resultado en `Haruuth/levantehub-web` → `seguimiento/datos/keywords/ultimo.json`; para pedir palabras exactas, añádelas en `pedidas` de `seguimiento/keywords-semillas.json` y haz push. Solo si `ultimo.json` está en `error` se usa el Planificador con Chrome.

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
