# Estudio previo · Curso 30-nov-2026 · Dr. Joan
Tema (de Marta, informe S48): «Mide tu web y tu ficha de Google gratis». Personaje: Tuerca. Datos de hoy no lo contradicen.

## Datos propios (Haruuth/levantehub-web, seguimiento/datos/ultimo/search_console.json, estado sin errores)
- levantehub.es, 28 d (30-oct a 26-nov): 878 impresiones, 2 clics, posición media 55,7.
- «alta en google maps valencia» 42 impr. pos. 68,6; «alta en google my business valencia» 31 impr.; consultas de medición con 1-2 impresiones («check mobile site speed», «analytics seo», «analizar web google»).
- Marta (S48): «google insights mobile» 51 impr. pos. 21,2; PageSpeed EN 70, Search Console EN 56, rendimiento ficha 32. Trends: sin dato. No hay curso de medición en cursos/.

## SERP analizada (WebSearch + lectura; «search console para qué sirve»)
| Resultado | Fecha | Cubre | Huecos / desactualizado |
|---|---|---|---|
| HubSpot ES | act. 29-mar-2022 | alta, verificación, www/sin www, sitemaps, métricas, 23 usos | menús antiguos (Cobertura, Uso móvil, AMP, «versión anterior»); nada de ficha ni SEO local ni CWV |
| Arsys | 22-abr-2024 | alta (dominio/prefijo, DNS TXT, Yoast), un H3 por informe | «Usabilidad móvil» como vigente, CWV sin INP, sin ficha ni España |
| Neil Patel ES | sin fecha | consultas, backlinks, Fetch as Google, AMP | traducción antigua; Search Analytics/Fetch as Google obsoletos, ejemplos EE. UU. |
| Tiendanube | pub. 2023, act. oct-2026 | qué es, métricas, 5 pasos de alta | definición de «Posición» confusa; Latinoamérica; sin sitemaps ni CWV |
| Semrush ES | 20-ago-2024 | 8 herramientas (GSC, GA4, ficha, PSI, Trends…) | GSC superficial; prueba móvil retirada; sin INP; varias de pago; ejemplos EE. UU. |
Hueco común: ninguno junta web + ficha en una rutina de medición, ninguno da ejemplos de España ni decisiones («si veo X, hago Y»), y varios usan nombres de informes antiguos. El curso cubre alta/verificación, Rendimiento, PSI/CWV (con INP), ficha, y añade rutina y tabla de decisiones.

## Preguntas reales (no se pudo extraer «la gente también pregunta» ni autocompletado: WebSearch devuelve solo títulos)
Derivadas de la SERP y de Search Console: ¿para qué sirve?, ¿es gratis?, ¿cómo verifico?, ¿dominio o prefijo?, ¿qué son clics/impresiones/CTR/posición?, ¿por qué impresiones sin clics?, ¿qué es una buena velocidad móvil?, ¿qué son LCP/INP/CLS?, ¿cuántos días de datos?, ¿cómo veo llamadas e indicaciones de mi ficha?, ¿difiere de Analytics? Todas están en lecciones o FAQ.

## Fuentes primarias leídas (30-nov-2026)
- support.google.com/webmasters/answer/7576553: métricas Clicks/Impressions/CTR/Average position; pestañas Queries, Pages, Countries, Devices, Search appearance, Dates; vista por defecto 3 meses.
- developers.google.com/search/docs/monitor-debug/debugging-search-traffic-drops (act. 10-dic-2025): filtro «Last 16 months», comparar periodos.
- developers.google.com/search/docs/monitor-debug/search-console-start: primer paso «Verify site ownership».
- developers.google.com/speed/docs/insights/v5/about (act. 21-oct-2024): lab Lighthouse, campo CrUX 28 días, percentil 75, caída a origen; umbrales y puntuación 90/50.
- web.dev/articles/vitals (act. 31-oct-2024): LCP ≤2,5 s, INP ≤200 ms, CLS ≤0,1; INP sustituye a FID.
- developers.google.com/search/docs/appearance/core-web-vitals (act. 10-dic-2025): mismos umbrales.
- support.google.com/business/answer/9918094: Performance > Apply; Maps > Business > See more; métricas Interactions/Searches/Views/Directions/Calls/Website clicks/Messages; Searches se actualiza a inicio de mes (hasta 5 días); solo perfiles verificados.
- seroundtable.com (23-oct-2026): Google prueba informes avanzados de rendimiento de ficha (Overview, Engagement, Reviews, Audience, Search trends); es una prueba, no despliegue: no se incluye como paso.

## No verificado (no incluido como hecho)
Retraso exacto de datos de Search Console; nombres exactos en español de cada menú actual (se usan los de las guías ya publicadas, que citan la ayuda en español); propiedad de dominio vs prefijo viene de Arsys/Tiendanube (terceros) y se describe en general. Nombres de pasos como «Añadir propiedad» y «Verificar» salen de HubSpot/Tiendanube.
