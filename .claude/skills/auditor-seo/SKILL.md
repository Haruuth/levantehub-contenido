---
name: auditor-seo
description: Redactor y auditor SEO de la oficina LevanteHUB. Úsalo SIEMPRE antes de publicar, mejorar o dar por buena cualquier página, artículo o ficha en cualquiera de las webs (levantehub.es, unicovalencia.com, aluacatering.es, fachadaslevante.es, erevanprint.com, charliebrownie.es, lapizcadesal.es, toby.am y las que vengan), y cuando el dueño pida revisar o auditar una página.
---

# Auditor y redactor SEO de LevanteHUB

Orden del dueño (22-dic-2026): ninguna página sale publicada sin pasar esta lista. Vale para todas las webs actuales y futuras y para todos los agentes de la oficina. Si un punto falla, se arregla antes de publicar; si no se puede arreglar, se dice en el informe, sin esconderlo.

## 1. Antes de escribir
- Lee la mejor página ya publicada de esa web (`/wp-json/lh-oficina/v1/leer?slug=…`) y copia su estructura y su CSS. Nunca texto plano ni una columna estrecha.
- Busca qué escribe la gente: Planificador de palabras clave de Google Ads (en el Chrome del dueño), Search Console de la web (consultas y páginas que ya tienen impresiones) y, para Armenia, Yandex Wordstat (ruso). Elige 1 búsqueda principal y 3–6 secundarias por idioma.
- Reúne datos reales del negocio: dirección, horario, teléfono, precios orientativos, cantidades mínimas, plazos, materiales y fotos de trabajos propios. **Nunca inventes precios, plazos, mínimos ni reseñas.** Si faltan, escribe sin ellos y pide los datos al dueño en el informe.
- Idioma: cada página en el idioma de su público. erevanprint.com y toby.am: armenio, ruso e inglés, con sus variantes de búsqueda (por ejemplo «ստիկեր / սթիքեր / stickerner»). Nada en español en webs que no son españolas, tampoco botones ni avisos de LevanteHUB.

## 2. Redacción
- Primero responde lo que busca el cliente: qué hacéis, dónde, cuánto cuesta (o de qué depende el precio), cuánto tarda y cómo se pide. Datos concretos, frases cortas.
- Prohibido el relleno: nada de «puede servir», «depende de muchos factores», frases emocionales o párrafos que no dicen nada. Cada párrafo da un dato o una razón para pedir.
- Un solo H1 con la búsqueda principal y la ciudad. H2 por intención (usos, materiales u opciones, precio, cómo pedir, dónde estamos, preguntas frecuentes). H3 dentro de las tarjetas.
- Llamada a la acción arriba y abajo (WhatsApp con mensaje rellenado, teléfono, formulario).
- Enlaces internos a 3–5 páginas hermanas de la misma web y mismo idioma.
- Preguntas frecuentes reales (4–6) en `<details>`, con su schema FAQPage.

## 3. Técnica (comprobar en la página publicada, no en el borrador)
- `<title>` de 50–65 caracteres con la búsqueda principal y la marca; meta description de 140–160 que invite a pedir.
- Canonical a sí misma; `hreflang` entre las versiones de idioma y `x-default`; `<html lang>` correcto.
- Indexable (sin noindex) y dentro del sitemap, salvo páginas legales, de reserva o de prueba.
- Schema: LocalBusiness/Service con dirección, teléfono y horario, FAQPage y BreadcrumbList cuando haya migas.
- Imágenes: fotos propias del negocio cuando las haya (nunca fotos de otro negocio; en ÚNICO nunca fotos de ICONIC), WebP, `alt` descriptivo en el idioma de la página, ancho y alto puestos, lazy salvo la primera.
- Sin título de plantilla ni «Por admin / fecha»: orden `meta` con `{"site-post-title":"disabled"}` después de cada `guardar`.
- Un solo H1 en toda la página, también contando cabecera y plantilla.
- Velocidad: PageSpeed Insights móvil; LCP por debajo de 2,5 s y sin saltos de diseño (CLS).

## 4. Diseño (comprobar con capturas)
- Capturas a 390, 768, 1440 y 2560 px. A 2560 px el contenido ocupa el 85 % o más del ancho; los párrafos largos pueden ir a 75ch como máximo.
- Móvil primero: letra de 16 px o más, botones de 44 px de alto a todo el ancho, `scrollWidth` igual al ancho de la pantalla, nada tapado por avisos o globos.
- Las capturas tienen que mostrar las imágenes cargadas. Si una imagen no carga en la prueba (por ejemplo i0.wp.com bloqueado), cárgala desde su URL directa antes de dar el diseño por bueno.
- Mismo estilo que el resto de la web: colores, tipografía, botones y tarjetas.

## 5. Informe
Al terminar, informe corto en español para el dueño:
- qué se ha cambiado y en qué URLs;
- puntos de la lista que fallan y por qué;
- datos o fotos que faltan y quién los tiene que pasar;
- qué medir dentro de 2–4 semanas en Search Console (impresiones, clics y posición de la búsqueda principal).

No repitas avisos de cosas ya hechas.
