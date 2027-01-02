<?php
/**
 * Plugin Name: LevanteHUB · Ajustes de títulos y descripciones
 * Description: Títulos y descripciones de Google mejorados por LevanteHUB a partir de los datos de Search Console. Un mapa por web y página; para deshacer un cambio, borra su línea.
 * Version: 3.24 (2-ene-2027: órdenes del dueño: portada de Erevan, xerox near me, empresas, cumpleaños y eventos corporativos de ALUA) · 3.23 (1-ene-2027: trabajos verticales, administradores y arquitectos de Fachadas apuntan a su búsqueda principal) · 3.22 (1-ene-2027: descripción de rehabilitación de edificios de Fachadas) · 3.21 (27-dic-2026: administradores de fincas y patios de luces de Fachadas) · 3.20 (27-dic-2026: «quiénes somos» de ÚNICO) · 3.19 (27-dic-2026: fin del menú de Navidad de ALUA) · 3.18 (26-dic-2026: portada de Fachadas y Actualidad de ÚNICO)
 */
if (!defined('ABSPATH')) exit;

function lh_seo_ajuste() {
    static $r = null;
    if ($r !== null) return $r;
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $mapa = [
        'fachadaslevante.es' => [
            // 26-dic (Tuerca, propuesta de la supervisión aplicada sola): el título tenía 67 letras y Google lo cortaba; la portada sale en el puesto 38 con 7.873 apariciones y 18 clics (28 d hasta el 23-dic). «Sin andamio» ya lo dice la portada. Antes: 'Fachadas en Valencia: rehabilitación, pintura y trabajos verticales'.
            '/' => ['t' => 'Fachadas en Valencia: rehabilitación y pintura sin andamio'],
            // 14-dic (Lumen, recomendación 3 de Álex): «precio de restauración de fachadas sin andamios en valencia» 60 impresiones sin clics (Search Console 14-nov a 11-dic); precios que ya publica la página.
            // 16-dic (Tuerca, propuesta de Romu aplicada sola): «impermeabilizaciones valencia» 110/mes y subiendo; la página salía en el puesto 44,8 con 249 impresiones y 0 clics (Search Console 28 d hasta el 12-dic). Título sin tocar.
            // 18-dic (Tuerca, recomendación 3 de Álex): «reparación de filtraciones en terrazas» 50 impresiones sin clics (la saca la ficha de Google en el puesto 3,6) y «reparación de terrazas con filtraciones» 5 en el 8,8 con esta página (Search Console 18-nov a 15-dic). Lo que ya publica la página.
            // 24-dic (Tuerca, propuesta de la supervisión aplicada sola): el título tenía 71 letras y Google cortaba «Valencia»; «impermeabilizacion de terrazas valencia» 125 impresiones en el 45,4 sin clics (Search Console 28 d hasta el 23-dic). Antes: 'Impermeabilización y reparación de filtraciones en terrazas en Valencia'.
            '/impermeabilizacion-de-terrazas-valencia/' => [
                't' => 'Impermeabilización de terrazas y filtraciones en Valencia',
                'd' => 'Reparación de filtraciones en terrazas en Valencia: localizamos la filtración y la impermeabilizamos con lámina o membrana líquida. Visita gratis en 24-48 h.',
            ],
            // 16-dic (Tuerca, recomendación 2 de Álex): «pintura de edificios valencia» 53 impresiones sin clics; la página de pintura en el puesto 36,7 (Search Console 16-nov a 13-dic).
            // 18-dic (Tuerca, propuesta de Romu aplicada sola): página rehecha; 312 impresiones en el puesto 38,8 sin clics (Search Console 18-nov a 15-dic). Título sin tocar.
            '/pintura-de-fachadas-valencia/' => [
                'd' => 'Empresa de pintura de fachadas en Valencia: comunidades, edificios, casas y medianeras, sin andamio. Limpiamos y reparamos antes de pintar. Calcula tu precio.',
            ],
            // 17-dic (Tuerca, recomendación 2 de Álex): la página de grietas salió 793 veces en el puesto 28,4 sin clics; «reparacion de grietas en fachadas valencia» 54 veces en el 31,5 (Search Console 16-nov a 13-dic). Título y H1 ya lo decían; precio que ya publica la página.
            '/reparacion-de-grietas-valencia/' => [
                'd' => 'Reparación de grietas en fachadas en Valencia sin andamio: diagnóstico, sellado, malla y mortero, desde unos 40 €/m lineal. Calcula tu precio en 1 minuto.',
            ],
            // 17-dic (Tuerca, propuesta de Romu aplicada sola + recomendación 2 de Álex): bajantes 915 impresiones en el puesto 23,5 con 2 clics; «cambio de bajantes valencia» 97 en el 45 (Search Console 16-nov a 13-dic). Precio de la calculadora.
            '/reparacion-de-bajantes-sin-obras-valencia/' => [
                't' => 'Cambio de bajantes en Valencia sin obras | Precio 2026',
                'd' => 'Cambiamos bajantes por fuera del edificio, sin entrar en las viviendas: de fibrocemento a PVC. De 800 a 2.500 € por bajante y presupuesto gratis.',
            ],
            // 17-dic (Tuerca, propuesta de Romu aplicada sola): búsquedas de restauración ~1.000 impresiones y 1 clic repartidas en 3 páginas (Search Console 16-nov a 13-dic). Título sin tocar.
            '/reformas-y-restauracion-valencia/' => [
                'd' => 'Restauramos fachadas en Valencia sin andamio: molduras, cornisas, balcones y revocos de edificios antiguos. Precio orientativo y presupuesto gratis.',
            ],
            // 21-dic (Tuerca, propuesta de Romu aplicada sola): la guía ITE (publicada el 14-dic) en el puesto 12,5 de «ite valencia», 13-17 de «informe de evaluacion del edificio valencia» y 36 de «inspeccion tecnica de edificios valencia» (Search Console 28 d hasta el 18-dic); 320/mes en Valencia, 390-480 en feb-abr (Keyword Planner 21-dic). Antes: 'ITE en Valencia (IEEV.CV): a quién obliga y qué hacer' y 'Guía para comunidades de Valencia: qué edificios deben pasar el informe IEEV.CV, plazos, ayudas, multas y cómo reparar las deficiencias sin andamio.'
            '/ite-valencia-informe-evaluacion-edificio/' => [
                't' => 'ITE en Valencia: informe de evaluación del edificio (IEEV)',
                'd' => 'Qué es la ITE o inspección técnica de edificios en Valencia (IEEV.CV): qué edificios deben tenerla, plazos, multas y cómo reparar las deficiencias sin andamio.',
            ],
            // 22-dic (Tuerca, recomendación 2 de Álex de las 05:28): la página salió 60 veces en el puesto 3,4 para «precio de restauración de fachadas sin andamios en alzira» sin clics; 2.525 impresiones en el puesto 35,2 con 2 clics (Search Console 22-nov a 19-dic). Antes: título 'Trabajos verticales en Valencia | Precio sin andamio' y descripción 'Precio de restauración de fachadas sin andamios en Valencia: de 55 a 85 €/m² con trabajos verticales y pintura desde unos 28 €/m², sin licencia de vía pública.' H1 sin tocar.
            // 24-dic (Tuerca, propuesta de la supervisión aplicada sola): el título tenía 67 letras y Google cortaba la marca; «limpieza de fachadas valencia» 26 impresiones en el 9,7 sin clics (Search Console 28 d hasta el 23-dic). Antes: 'Limpieza y mantenimiento de fachadas en Valencia | Fachadas Levante'. Descripción y página sin tocar.
            '/limpieza-de-fachadas-valencia/' => [
                't' => 'Limpieza de fachadas en Valencia | Fachadas Levante',
            ],
            // 27-dic (Tuerca, propuesta de la supervisión aplicada sola): título de 65 letras y descripción de 199; Google cortaba el teléfono. 16 impresiones en el puesto 21,3 sin clics (Search Console 28 d hasta el 23-dic). Antes: 'Fachadas para comunidades y administradores de fincas en Valencia' y 'Rehabilitación y mantenimiento de fachadas para comunidades de propietarios y administradores de fincas en Valencia: presupuesto por partidas, informe con fotos y visita gratis. Llama al 746 069 546.'
            // 1-ene-2027 (orden del dueño): página rehecha para administradores de fincas.
            '/administradores-de-fincas-valencia/' => [
                't' => 'Trabajos verticales para administradores de fincas | Valencia',
                'd' => 'Reparamos fachadas, balcones, patios, cubiertas y bajantes de comunidades en Valencia sin andamio. Visita gratis en 24-48 h y presupuesto por partidas.',
            ],
            // 1-ene-2027 (orden del dueño): página rehecha para arquitectos y técnicos.
            '/arquitectos-rehabilitacion-valencia/' => [
                't' => 'Empresa de rehabilitación para arquitectos en Valencia',
                'd' => 'Ejecutamos la rehabilitación de fachadas, patios y cubiertas de tu proyecto en Valencia, con trabajos verticales si el edificio lo permite. Presupuesto por partidas.',
            ],
            // 27-dic (Tuerca, propuesta de la supervisión aplicada sola): descripción de 174 letras; Google cortaba «en 1 minuto». 86 impresiones en el puesto 31,2 sin clics (Search Console 28 d hasta el 23-dic). Antes: 'Reparación y pintura de patios de luces en Valencia con trabajos verticales: grietas, bajantes y revestimientos, sin andamio. Calcula el precio para tu comunidad en 1 minuto.' Título sin tocar.
            // 1-ene (Tuerca, propuesta de la supervisión aplicada sola): descripción de 166 letras; Google cortaba «en 1 minuto». 1.407 impresiones en el puesto 60,9 con 1 clic (Search Console 2 al 29-dic). Antes: 'Empresa de rehabilitación de fachadas y edificios en Valencia para comunidades: balcones, grietas, patios y pintura sin andamio. Calcula tu precio gratis en 1 minuto.' Título sin tocar.
            '/rehabilitacion-de-edificios-valencia/' => [
                'd' => 'Rehabilitación de fachadas y edificios en Valencia para comunidades: balcones, grietas, patios y pintura sin andamio. Calcula tu precio gratis en 1 minuto.',
            ],
            '/rehabilitacion-patios-de-luces-valencia/' => [
                'd' => 'Reparación y pintura de patios de luces en Valencia sin andamio: grietas, bajantes y revestimientos. Calcula el precio para tu comunidad en 1 minuto.',
            ],
            // 1-ene-2027 (orden del dueño): el título perseguía una búsqueda pequeña («restauración sin andamios»); vuelve a la principal,
            // «empresas de trabajos verticales en valencia», que hoy solo saca la ficha de Google. Antes: 'Trabajos verticales en Valencia: restauración sin andamios'.
            '/servicios-de-trabajos-verticales-en-valencia/' => [
                't' => 'Empresa de trabajos verticales en Valencia | Fachadas Levante',
                'd' => 'Empresa de trabajos verticales en Valencia: fachadas, balcones, patios, bajantes y cubiertas sin andamio. Pintura desde 28 €/m². Visita gratis en 24-48 h.',
            ],
        ],
        'aluacatering.es' => [
            '/comida-casera-para-llevar-en-valencia/' => [
                't' => 'Comida casera a domicilio en Valencia y para llevar | ALUA',
                // 16-dic (Tuerca, recomendación 2 de Álex): «comida para empresas a domicilio» 25 impresiones en el puesto 12,4 sin clics (Search Console 16-nov a 13-dic).
                // 20-dic (Tuerca, propuesta de Romu aplicada sola): «tuppers a domicilio valencia» en el puesto 26,6 y «tuppers de comida casera a domicilio valencia» en el 22,7, sin clics (Search Console 20-nov a 17-dic); «tuppers a domicilio» 880/mes en enero (España).
                'd' => 'Comida casera a domicilio en Valencia: menú del día y tuppers para la semana, en casa, en la oficina o para empresas. Pide por WhatsApp con ALUA.',
            ],
            // 20-dic (Tuerca, propuesta de Romu aplicada sola): bautizos 285 impresiones en el puesto 48,7 sin clics; «precio menu bautizo valencia» 65 en el 52-55 (Search Console 20-nov a 17-dic). Precio ya publicado (desde 25 €). Descripción sin tocar.
            '/catering-para-bautizos-en-valencia/' => [
                't' => 'Catering para bautizos en Valencia: menú desde 25 € | ALUA',
            ],
            '/menu-navidad-a-domicilio-valencia/' => [
                // 27-dic (Tuerca, orden del dueño): los encargos se cerraron el 26-dic; que nadie crea en Google que aún se puede pedir.
                // Antes: t 'Menú de Navidad 2026 a domicilio en Valencia por 35 €/persona' y d 'Encárgalo hasta el 26 de diciembre: menú de Navidad a domicilio en Valencia a 35 € por persona con IVA y transporte, desde 4 personas. Pide por WhatsApp.'
                't' => 'Menú de Navidad 2026 en Valencia: encargos cerrados | ALUA',
                'd' => 'El menú de Navidad 2026 de ALUA Catering ya no se puede encargar: los pedidos se cerraron el 26 de diciembre. Mira nuestra comida casera para llevar en Valencia.',
            ],
            // 8-dic (orden del dueño): coffee break es la página de «desayunos de empresa en Valencia»; catering para empresas deja de pisarla.
            '/coffee-break-valencia/' => [
                't' => 'Coffee break y desayunos de empresa en Valencia | ALUA',
                // 22-dic (Tuerca, orden del dueño: propuesta de Romu, ~190 impresiones de desayunos de empresa caen en la página de empresas y coffee break sale en el puesto 62-66; Search Console 21-nov a 18-dic).
                'd' => 'Coffee break y desayunos de empresa en Valencia para reuniones, formaciones y congresos: dulce, salado y healthy, con montaje y factura. Propuesta en 24 h.',
            ],
            // 17-dic (Tuerca, recomendación 2 de Álex): la página salió 386 veces en el puesto 48,7 con 1 clic; «comida para oficinas valencia» 29 en el 72,2 (Search Console 16-nov a 13-dic).
            // 2-ene (Tuerca, orden del dueño: propuesta de Romu del 21-dic): 423 impresiones, 0 clics, puesto 52,6 (Search Console 21-nov a 18-dic); «catering corporativo» 390/mes en España (Keyword Planner 21-dic). Antes: 'Catering para empresas en Valencia: comidas y reuniones | ALUA'.
            '/catering-para-empresas-en-valencia/' => [
                't' => 'Catering para empresas y corporativo en Valencia | ALUA',
                'd' => 'Catering corporativo en Valencia: comidas para oficinas, reuniones, formaciones y eventos de empresa, con factura y presupuesto en 24 h. Pide por WhatsApp.',
            ],
            // 2-ene (Tuerca, orden del dueño: propuesta de Romu del 24-dic): «catering cumpleaños Valencia» 140/mes con pico en enero; Google la repartía entre 3 páginas. «Desde 20 € por persona» ya publicado en la página. Antes: 'Catering cumpleaños Valencia: infantil y adultos | ALUA'.
            '/catering-cumpleanos-valencia/' => [
                't' => 'Catering cumpleaños Valencia desde 20 €/persona | ALUA',
                'd' => 'Catering para cumpleaños en Valencia desde 20 €/persona: merienda infantil, picoteo y canapés para adultos, a domicilio o en local. Presupuesto por WhatsApp.',
            ],
            // 2-ene (Tuerca, orden del dueño: propuesta de la supervisión del 27-dic): la descripción tenía 174 letras y Google cortaba «Factura para empresas y presupuesto en 24 h».
            '/eventos-corporativos-valencia/' => [
                'd' => 'Catering, personal, bebidas y montaje para eventos de empresa en Valencia: inauguraciones, presentaciones y networking. Factura y presupuesto en 24 h.',
            ],
            // 8-dic (Lumen, recomendaciones de Álex): canapés en puesto 12,1 sin clics y cumpleaños en puesto 6,2 con 1 clic (Search Console).
            // 16-dic (Tuerca, propuesta de Romu): cumpleaños vuelve a tener su página (/catering-cumpleanos-valencia/); canapés deja de pisarla y queda para «bandejas de canapés a domicilio valencia» (puesto 13).
            '/catering-canapes-valencia/' => [
                't' => 'Bandejas de canapés a domicilio en Valencia | ALUA',
                'd' => 'Bandejas de canapés a domicilio en Valencia: fríos, calientes, dulces y opciones vegetarianas o sin gluten. Pide tu presupuesto por WhatsApp.',
            ],
            // 22-dic (Tuerca, orden del dueño: propuesta de Romu): la página salió 396 veces con 1 clic en el puesto 47,3 (Search Console 22-nov a 19-dic) y no decía el precio; «desde 20 € por persona» ya publicado en /precio-catering-valencia/.
            '/catering-a-domicilio-en-valencia/' => [
                't' => 'Catering a domicilio en Valencia desde 20 €/persona | ALUA',
                'd' => 'Catering a domicilio en Valencia desde 20 €/persona para fiestas en casa, cumpleaños y empresas: entrega, montaje o camareros. Presupuesto por WhatsApp.',
            ],
            // 18-dic (Tuerca, propuesta de Romu aplicada sola): «catering valencia» y «catering en valencia» 880 búsquedas/mes cada una (Keyword Planner 18-dic);
            // la portada sale en el puesto 37 para «catering valencia» y 39,5 para «catering en valencia» sin clics (Search Console 18-nov a 15-dic). Marca «alua catering» en el 1: se mantiene «ALUA».
            // Precio «desde 20 €» y «presupuesto en 24 h» ya publicados en la web. H1 sin tocar. Para deshacer, borra estas líneas.
            '/' => [
                't' => 'Catering en Valencia para eventos y celebraciones | ALUA',
                'd' => 'Catering en Valencia desde 20 € por persona: eventos, cumpleaños, comida casera y a domicilio, con montaje y camareros. Presupuesto por WhatsApp en 24 h.',
            ],
        ],
        'unicovalencia.com' => [
            // 27-dic (Tuerca, recomendación 2 de Álex): /unico-valencia/ salía 628 veces en el puesto 7,5 sin ningún clic (Search Console 26-nov a 23-dic); el título solo decía «quiénes somos». Horario y servicios ya publicados en la web. Antes: 'ÚNICO Valencia: quiénes somos | Pub desde 2019'. OJO: /unico-valencia/ es un archivo suelto (no WordPress), así que esta línea no tiene efecto: el cambio real está en levantehub-web/sitios/unico/estatico/unico-valencia/ y se sube con «ÚNICO: páginas sueltas».
            '/unico-valencia/' => [
                't' => 'ÚNICO Valencia: pub con futbolín y dardos en Juan Llorens',
                'd' => 'Pub en Juan Llorens 55 desde 2019: cócteles al momento, cachimbas, dos futbolines y dardos. De martes a domingo de 18:00 a 02:00. Reserva por WhatsApp.',
            ],
            // 26-dic (Tuerca, propuesta de la supervisión aplicada sola): el título tenía 69 letras y Google cortaba la marca (además sin tilde). Antes: 'Actualidad en Valencia: hostelería, ocio y normativa - UNICO Valencia'.
            '/actualidad-valencia/' => ['t' => 'Actualidad en Valencia: hostelería, ocio y normativa | ÚNICO'],
            // 8-dic (Lumen, recomendación de Álex): «celebrar cumpleaños valencia» 260 búsquedas/mes; la página sale en el puesto 13,3.
            '/cumpleanos-en-valencia/' => [
                // 15-dic (Lumen, recomendación 3 de Álex): «bares para festejar cumpleaños valencia» 47 impresiones sin clics y «donde celebrar cumpleaños en valencia para adultos» 17 en el puesto 19,2.
                't' => 'Dónde celebrar tu cumpleaños en Valencia | ÚNICO',
                'd' => 'Celebrar tu cumpleaños en Valencia en ÚNICO (Juan Llorens 55): zona reservada para tu grupo, catering, cócteles, futbolín y dardos. Reserva por WhatsApp.',
            ],
            // 13-dic (Lumen, recomendación 2 de Álex): grupos en el puesto 18,9 con 627 impresiones y 3 clics (Search Console 13-nov a 10-dic); temporada de Navidad.
            // 26-dic (Tuerca, orden del dueño sobre la propuesta de Romu del 21-dic): acabada la Navidad, título y descripción de cumpleaños y quedadas de enero; 888 impresiones en el puesto 22,6 con 7 clics (Search Console 28 d hasta el 22-dic). Antes: 'Reservas para grupos y Navidad en Valencia | ÚNICO e ICONIC'.
            '/reservas-para-grupos-valencia/' => [
                't' => 'Reservas para grupos en Valencia: cumpleaños y quedadas | ÚNICO',
                'd' => 'Reserva para tu grupo en ÚNICO o ICONIC Club (Juan Llorens): cumpleaños de adultos, quedadas, afterwork o ÚNICO en exclusiva a mediodía. Por WhatsApp.',
            ],
            // 8-dic (orden del dueño, artículo de Monika): «nochevieja valencia» (2.900 búsquedas en diciembre).
            '/navidad-y-nochevieja-en-valencia/' => [
                't' => 'Nochevieja en Valencia 2026 en un pub: ÚNICO e ICONIC',
                'd' => 'Nochevieja en Valencia en ÚNICO e ICONIC (Juan Llorens 55, Extramurs): el 31 abrimos a las 00:15. Mesa hasta 5 personas por 50 € con cachimba, cava y chupitos.',
            ],
        ],
        'charliebrownie.es' => [
            '/carta/' => [
                'd' => 'Carta de Charlie Brownie en Valencia: entrantes para compartir, sándwich de pastrami casero, carnes, pescados, postres y arroces por encargo (24 h antes).',
            ],
            '/' => [
                'd' => 'Cocina mediterránea y fusión en La Petxina, Extramurs: sándwich de pastrami casero, arroces por encargo, menú del día y terraza. Consulta la carta y reserva.',
            ],
        ],
        'lapizcadesal.es' => [
            '/arroces-valencia-centro/' => [
                't' => 'Arroces en Valencia centro desde 16 €: paella y Senyoret | La Pizca de Sal',
            ],
            '/comidas-y-cenas-de-empresa/' => [
                't' => 'Cenas y comidas de empresa de Navidad en Valencia | La Pizca de Sal',
                'd' => 'Menú de empresa para Navidad junto a las Torres de Quart: desde 42 € por persona, o 52 € con bebida incluida. Consulta disponibilidad para vuestra fecha.',
            ],
            '/' => [
                't' => 'Restaurante en Valencia centro junto a las Torres de Quart | La Pizca de Sal',
                'd' => 'Restaurante en Valencia centro, junto a las Torres de Quart: arroces, cocina mediterránea, menú del día y terraza en Ciutat Vella. Reserva tu mesa online.',
            ],
        ],
        'erevanprint.com' => [
            '/' => [
                // 17-dic (Tuerca, propuesta de Romu aplicada sola): «print yerevan» 127 impresiones en el puesto 3,46 con 8 clics (6,3 %), 210/mes (Keyword Planner). Antes: 'Տպարան Երևանում՝ այցեքարտեր, բուկլետներ, պիտակներ | Erevan Print'. Si «տպարան» baja más de 2 puestos a los 14-28 días, volver al anterior.
                // 2-ene (Tuerca, orden del dueño: propuesta de la supervisión del 27-dic): 68 letras y Google cortaba «Erevan Print». Antes: 'Print Yerevan · Տպարան Երևանում՝ այցեքարտեր, պիտակներ | Erevan Print'.
                't' => 'Տպարան Երևանում՝ այցեքարտեր, պիտակներ | Erevan Print',
                // 16-dic (Tuerca, propuesta de Romu aplicada por el dueño): «tparan» 210/mes y «tpagrutyun» 210/mes (Keyword Planner Armenia, 15-dic); con «tparan» puesto 9,7 sin tener la palabra.
                'd' => 'Տպարան Երևանում (tparan, tpagrutyun)՝ Տիգրան Պետրոսյան 45/2, 07:00–00:00։ Այցեքարտեր, պիտակներ, բուկլետներ։ Գրեք WhatsApp-ով։',
            ],
            '/ru/' => [
                // 20-dic (Tuerca, propuesta de Romu aplicada sola): «типография» 43 impresiones en el puesto 5,3, «печать» 28 en el 7,5, «печать ереван» 23 en el 8,2: 115 impresiones y 0 clics (Search Console 28 d hasta 17-dic). Se mantiene «Типография в Ереване» delante («типография ереван» trae 13 clics). Antes: 'Типография в Ереване: визитки, буклеты, наклейки | Erevan Print'. Si «типография ереван» baja de 13 a menos de 8 clics en 28 días, volver al anterior.
                't' => 'Типография в Ереване: печать до 00:00 | Erevan Print',
                // 16-dic (Tuerca, recomendación 2 de Álex): «печать ереван» 26 impresiones en el puesto 8,3 y «печать» 24 en el 7,3, sin clics (Search Console 16-nov a 13-dic).
                // 20-dic (Tuerca, propuesta de Romu): descripción con «печать», «полиграфия» y distribución de documentos (ya publicado en la página de ксерокс). Antes: 'Печать в Ереване: типография на ул. Тиграна Петросяна 45/2, 07:00–00:00. Визитки, буклеты, наклейки, этикетки и широкоформатная печать. Пишите в WhatsApp.'
                'd' => 'Печать и полиграфия в Ереване: визитки, наклейки, буклеты и распечатка документов. Ул. Тиграна Петросяна 45/2, с 07:00 до 00:00. Пишите в WhatsApp.',
            ],
            '/en/' => [
                // 20-dic (Tuerca, recomendación 2 de Álex): «print near me» 73 impresiones en el puesto 10,8 sin clics, siempre con /en/; la portada inglesa en el puesto 22,2 (Search Console 20-nov a 17-dic). Antes: 'Print Shop & Printing in Yerevan: Cards, Stickers | Erevan Print'.
                // 21-dic (Tuerca, recomendación 2 de Álex): la portada inglesa 1.152 impresiones en el puesto 13,2 con 22 clics (1,9 %) frente a la rusa con 50 de 1.000 (5 %) (Search Console 21-nov a 18-dic). Se mantiene «Near You». Antes: 'Print Shop Near You in Yerevan: Cards, Stickers | Erevan Print' y 'Print shop in Yerevan near you: 45/2 Tigran Petrosyan St, open 07:00–00:00. Business cards, booklets, stickers, labels and large-format printing. WhatsApp us.'
                't' => 'Printing in Yerevan: Print Shop Near You | Erevan Print',
                // 14-dic (Lumen, recomendación 3 de Álex): «print near me» 66 impresiones en el puesto 10,3 con 1 clic.
                // 21-dic: Año Nuevo con lo que ya publica /en/new-year-printing-yerevan/ (calendarios 2027 y tarjetas de felicitación).
                'd' => 'Printing in Yerevan near you: 45/2 Tigran Petrosyan St, 07:00–00:00. Business cards, stickers, 2027 New Year calendars and greeting cards. WhatsApp us.',
            ],
            // 18-dic (Tuerca, propuesta de Romu aplicada sola): «ստիկերների տպագրություն» 15 impresiones en el puesto 9,1 sin clics; la página solo decía «Սթիքերների» (Search Console 28 d hasta el 15-dic). Antes: título 'Սթիքերների և պիտակների տպագրություն Երևանում | Erevan Print' y descripción 'Սթիքերների և պիտակների տպագրություն Երևանում՝ …'.
            '/sticker-label-printing-yerevan/' => [
                't' => 'Սթիքերների (ստիկերների) և պիտակների տպագրություն Երևանում',
                'd' => 'Ստիկերների և պիտակների տպագրություն Երևանում՝ ապրանքների ու փաթեթավորման համար։ Նյութի, ձևի և քանակի ընտրություն։ Հարցրեք գինը Erevan Print-ում։',
            ],
            // 18-dic (Tuerca, recomendación 2 de Álex): la página de pegatinas en inglés sale en el puesto 18,5 (163 impresiones, 6 clics) frente al 6,1 de la armenia y la rusa (Search Console 18-nov a 15-dic). Título sin tocar (ya empieza así). Antes: 'Custom sticker and label printing in Yerevan for products and packaging. Discuss materials, shapes and quantities and request a quote from Erevan Print.'
            '/en/sticker-label-printing-yerevan/' => [
                'd' => 'Sticker and label printing in Yerevan for products, packaging and gifts: paper, vinyl or transparent labels, round or custom shapes. Request a quote on WhatsApp.',
            ],
            // 2-ene (Tuerca, orden del dueño: propuesta de Romu): «xerox near me» 590/mes (Keyword Planner Armenia); la página sale unas 90 veces en el puesto 3,7-5,2 con 0 clics por «xerox near me» y parecidas (Search Console 3-30 dic). Antes: 'Xerox & Copy Shop Near You in Yerevan | Erevan Print'.
            '/en/xerox-copy-shop-yerevan/' => [
                't' => 'Xerox Near Me in Yerevan · Open 07:00–00:00 | Erevan Print',
                'd' => 'Xerox and document printing near you in Yerevan: 45/2 Tigran Petrosyan St, open 07:00–00:00. Send your file on WhatsApp and we tell you the price.',
            ],
        ],
    ];
    $r = $mapa[$host][$path] ?? false;
    return $r;
}

foreach (['pre_get_document_title', 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title'] as $f) {
    add_filter($f, function ($v) { $a = lh_seo_ajuste(); return ($a && !empty($a['t'])) ? $a['t'] : $v; }, 999);
}
foreach (['wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description'] as $f) {
    add_filter($f, function ($v) { $a = lh_seo_ajuste(); return ($a && !empty($a['d'])) ? $a['d'] : $v; }, 999);
}

// Charlie Brownie (aprobado por el dueño, 7-dic-2026): las páginas vacías de categoría y de autor, fuera de Google.
add_filter('wpseo_robots', function ($v) {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    if ($host === 'charliebrownie.es' && (is_category() || is_author())) return 'noindex, follow';
    return $v;
}, 999);
function lh_seo_charlie_noindex() {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    return $host === 'charliebrownie.es' && (is_category() || is_author());
}
add_filter('wpseo_robots_array', function ($r) {
    if (!lh_seo_charlie_noindex()) return $r;
    $r['index'] = 'noindex'; $r['follow'] = 'follow';
    return $r;
}, 999);
add_filter('wp_robots', function ($r) {
    if (!lh_seo_charlie_noindex()) return $r;
    unset($r['index']); $r['noindex'] = true; $r['follow'] = true;
    return $r;
}, 999);

// 16-dic (Tuerca, propuesta de Romu): datos de negocio local en la portada de ALUA (Search Console: portada 500 impresiones en el puesto 26,5; «catering valencia» 880/mes, Keyword Planner 14-dic).
// Solo datos que ya publica la web: teléfono, Valencia, «20 € desde/persona», Instagram y los servicios. Sin dirección de calle (falta el dato del dueño). Para deshacer, borra este bloque.
add_action('wp_head', function () {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    if ($host !== 'aluacatering.es' || $path !== '/') return;
    echo "\n" . '<script type="application/ld+json">' . '{"@context": "https://schema.org", "@type": "FoodEstablishment", "@id": "https://aluacatering.es/#negocio-local", "name": "ALUA Catering", "description": "Catering para eventos en Valencia: empresas, celebraciones, coffee break y catering a domicilio.", "url": "https://aluacatering.es/", "telephone": "+34 653 058 456", "image": "https://aluacatering.es/wp-content/uploads/2026/03/cropped-LOGO_ALUA_COMPLETO-removebg-preview-2.png", "logo": "https://aluacatering.es/wp-content/uploads/2026/03/cropped-LOGO_ALUA_COMPLETO-removebg-preview-2.png", "priceRange": "Desde 20 € por persona", "address": {"@type": "PostalAddress", "addressLocality": "Valencia", "addressRegion": "Valencia", "addressCountry": "ES"}, "areaServed": {"@type": "City", "name": "Valencia"}, "sameAs": ["https://www.instagram.com/aluacatering/"], "parentOrganization": {"@id": "https://aluacatering.es/#organization"}, "makesOffer": [{"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Catering para empresas en Valencia", "url": "https://aluacatering.es/catering-para-empresas-en-valencia/"}}, {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Coffee break en Valencia", "url": "https://aluacatering.es/coffee-break-valencia/"}}, {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Catering para bautizos en Valencia", "url": "https://aluacatering.es/catering-para-bautizos-en-valencia/"}}, {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Catering a domicilio en Valencia", "url": "https://aluacatering.es/catering-a-domicilio-en-valencia/"}}, {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Comida casera para llevar en Valencia", "url": "https://aluacatering.es/comida-casera-para-llevar-en-valencia/"}}]}' . '</script>' . "\n";
}, 30);

// 16-dic (Tuerca, propuesta aplicada sola): la portada de ALUA tenía dos H1 iguales «Catering para eventos en Valencia».
// El que se ve (bloque propio .alua-h1) sigue siendo H1; el título de Elementor, que no se ve (alto 0), pasa a H2. A la vista no cambia nada. Para deshacer, borra este bloque.
add_filter('elementor/widget/render_content', function ($html, $widget) {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    if ($host !== 'aluacatering.es' || !is_front_page() || $widget->get_name() !== 'heading') return $html;
    if (strpos($html, '<h1 class="elementor-heading-title') === false || strpos($html, 'Catering para eventos en Valencia') === false) return $html;
    return str_replace(['<h1 class="elementor-heading-title', '</h1>'], ['<h2 class="elementor-heading-title', '</h2>'], $html);
}, 20, 2);

// 18-dic (Tuerca, propuesta de Romu aplicada sola): en la página de pintura de Fachadas, el bloque de precio (complemento flsl) se titulaba
// «Pintura y limpieza de fachadas en Valencia: precio por m²» y le quitaba a la página de limpieza la búsqueda «limpieza de fachadas precio valencia».
// Solo cambia ese título y añade un enlace a limpieza; el precio y el resto del bloque quedan igual. Para deshacer, borra este bloque.
add_filter('the_content', function ($html) {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    if ($host !== 'fachadaslevante.es' || $path !== '/pintura-de-fachadas-valencia/') return $html;
    $viejo = 'Pintura y limpieza de fachadas en Valencia: precio por m²';
    if (strpos($html, '<h2>' . $viejo . '</h2>') === false) return $html;
    $html = str_replace('aria-label="' . $viejo . '"', 'aria-label="Calcula el precio de pintar tu fachada"', $html);
    $html = str_replace('<h2>' . $viejo . '</h2>', '<h2>Calcula el precio de pintar tu fachada</h2>', $html);
    $html = str_replace('El simulador te da el total para tu fachada.</p>', 'El simulador te da el total para tu fachada. Si solo quieres limpiarla, mira la <a href="https://fachadaslevante.es/limpieza-de-fachadas-valencia/">limpieza de fachadas en Valencia</a>.</p>', $html);
    return $html;
}, PHP_INT_MAX);


// 18-dic (Tuerca, propuesta de Romu aplicada sola, parte de la portada): la portada de ALUA no enlazaba cumpleaños, eventos corporativos, comida casera,
// paellas ni precios (las tarjetas de «¿Qué evento estás organizando?» llevaban a #menus-alua). Ahora Corporativo y Cumpleaños llevan a su página
// y bajo «¿Qué evento estás organizando?» hay una línea de enlaces normales. Textos y diseño sin tocar. Para deshacer, borra este bloque.
add_filter('elementor/widget/render_content', function ($html, $widget) {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    if ($host !== 'aluacatering.es' || !is_front_page()) return $html;
    $n = $widget->get_name();
    if ($n === 'html' && strpos($html, 'alua-event') !== false) {
        $html = preg_replace('~<a class="alua-event" href="#menus-alua">(\s*<video[^>]*>\s*<source src="[^"]*video-4\.mp4")~', '<a class="alua-event" href="https://aluacatering.es/eventos-corporativos-valencia/">$1', $html, 1);
        $html = preg_replace('~<a class="alua-event" href="#menus-alua">(\s*<video[^>]*>\s*<source src="[^"]*video-2\.mp4")~', '<a class="alua-event" href="https://aluacatering.es/catering-cumpleanos-valencia/">$1', $html, 1);
        if (strpos($html, 'alua-mas-servicios') === false) {
            $enl = '<p class="alua-p alua-mas-servicios" style="margin-top:10px;line-height:1.9">También: <a href="https://aluacatering.es/comida-casera-para-llevar-en-valencia/" style="color:inherit;text-decoration:underline">comida casera para llevar en Valencia</a> · <a href="https://aluacatering.es/paella-a-domicilio-valencia/" style="color:inherit;text-decoration:underline">paella a domicilio</a> · <a href="https://aluacatering.es/catering-cumpleanos-valencia/" style="color:inherit;text-decoration:underline">catering para cumpleaños</a> · <a href="https://aluacatering.es/precio-catering-valencia/" style="color:inherit;text-decoration:underline">precio de un catering en Valencia</a></p>';
            $html = preg_replace('~(servicio completo con barra\.</p>)~u', '$1' . $enl, $html, 1);
        }
    }
    return $html;
}, 21, 2);


// 19-dic (Tuerca, propuesta de Romu aplicada sola): la página de grietas de Fachadas, rehecha hoy, tiene un solo bloque de preguntas frecuentes (con FAQPage).
// El bloque de precio (complemento flsl) repetía tres de esas preguntas en un segundo bloque: se quita solo esa lista y se deja un enlace a las preguntas.
// Precio y resto del bloque sin tocar. Para deshacer, borra este bloque.
add_filter('the_content', function ($html) {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    if ($host !== 'fachadaslevante.es' || $path !== '/reparacion-de-grietas-valencia/') return $html;
    if (strpos($html, '<div class="flsl-seo-faq">') === false) return $html;
    return preg_replace('~<div class="flsl-seo-faq">.*?</details></div>~s', '<p class="flsl-seo-tel"><a href="#preguntas-frecuentes">Ver las preguntas frecuentes sobre grietas</a></p>', $html, 1);
}, PHP_INT_MAX);


// 20-dic (Tuerca, recomendación 3 de Álex): «catering valencia» 880 búsquedas/mes (Keyword Planner) y ALUA sale en el puesto 39,4 sin clics; la portada en el 27,8
// (Search Console 20-nov a 17-dic). Bajo «¿Qué evento estás organizando?» se añade un bloque corto «Catering en Valencia» con enlaces a empresas, Navidad (quitada el 27-dic, orden del dueño),
// bautizos y coffee break (páginas que ya existen). Mismo estilo que la línea «También». Para deshacer, borra este bloque.
add_filter('elementor/widget/render_content', function ($html, $widget) {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    if ($host !== 'aluacatering.es' || !is_front_page() || $widget->get_name() !== 'html') return $html;
    if (strpos($html, 'alua-mas-servicios') === false || strpos($html, 'alua-catering-valencia') !== false) return $html;
    $a = ' style="color:inherit;text-decoration:underline"';
    $b = '<p class="alua-p alua-catering-valencia" style="margin-top:10px;line-height:1.9"><strong>Catering en Valencia</strong> para cada ocasión: '
       . '<a href="https://aluacatering.es/catering-para-empresas-en-valencia/"' . $a . '>catering para empresas</a> · '
       . '<a href="https://aluacatering.es/catering-para-bautizos-en-valencia/"' . $a . '>catering para bautizos</a> · '
       . '<a href="https://aluacatering.es/coffee-break-valencia/"' . $a . '>coffee break en Valencia</a> · '
       . '<a href="https://aluacatering.es/comida-casera-para-llevar-en-valencia/#tuppers"' . $a . '>tuppers de comida casera</a></p>';
    return preg_replace('~(<p class="alua-p alua-mas-servicios"[^>]*>.*?</p>)~su', '$1' . $b, $html, 1);
}, 22, 2);


// 20-dic (Tuerca, propuesta de Romu aplicada sola): la página de bautizos de ALUA solo tenía datos estructurados de artículo (Yoast).
// Se añaden sus 5 preguntas frecuentes (FAQPage, una sola vez) y el servicio con el precio ya publicado (desde 25 € por persona). Para deshacer, borra este bloque.
add_action('wp_head', function () {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    if ($host !== 'aluacatering.es' || $path !== '/catering-para-bautizos-en-valencia/') return;
    echo "\n" . '<script type="application/ld+json">' . '{"@context": "https://schema.org", "@graph": [{"@type": "FAQPage", "@id": "https://aluacatering.es/catering-para-bautizos-en-valencia/#preguntas", "mainEntity": [{"@type": "Question", "name": "¿Cuánto cuesta el menú de un bautizo en Valencia?", "acceptedAnswer": {"@type": "Answer", "text": "Los menús para bautizos de ALUA empiezan desde 25 € por persona. El presupuesto final depende del menú, del número de invitados, de la ubicación y de los servicios que quieras añadir. Indícanos si necesitas solo la entrega o también montaje, bebida, menaje o personal."}}, {"@type": "Question", "name": "¿Podéis adaptar la propuesta si vienen niños?", "acceptedAnswer": {"@type": "Answer", "text": "Dinos cuántos adultos y niños esperas y si hay preferencias, alergias o intolerancias. Revisaremos qué opciones podemos ofrecer para ese menú antes de cerrar la propuesta."}}, {"@type": "Question", "name": "¿Podéis llevar el catering a las afueras de Valencia?", "acceptedAnswer": {"@type": "Answer", "text": "Indícanos el municipio y la dirección del evento. Con esos datos podemos confirmar disponibilidad y valorar el traslado y el montaje."}}, {"@type": "Question", "name": "¿Dónde puedo celebrar el bautizo si no tengo local?", "acceptedAnswer": {"@type": "Answer", "text": "Puedes celebrarlo en casa, en una terraza o en un local de Valencia: ALUA lleva el catering a la dirección que nos digas, con canapés, buffet familiar o mesa dulce desde 25 € por persona. Si quieres, dejamos la mesa montada antes de que lleguen los invitados."}}, {"@type": "Question", "name": "¿Cómo se confirma la fecha?", "acceptedAnswer": {"@type": "Answer", "text": "Primero consultamos disponibilidad y concretamos el servicio. Según las condiciones de reserva de ALUA, una vez aceptado el presupuesto se solicita un anticipo para confirmar el servicio."}}]}, {"@type": "Service", "name": "Catering para bautizos", "serviceType": "Catering para bautizos", "url": "https://aluacatering.es/catering-para-bautizos-en-valencia/", "areaServed": {"@type": "City", "name": "Valencia"}, "provider": {"@id": "https://aluacatering.es/#negocio-local", "@type": "FoodEstablishment", "name": "ALUA Catering", "url": "https://aluacatering.es/", "telephone": "+34653058456"}, "offers": {"@type": "Offer", "priceCurrency": "EUR", "priceSpecification": {"@type": "UnitPriceSpecification", "minPrice": "25", "priceCurrency": "EUR", "unitText": "por persona"}}}]}' . '</script>' . "\n";
}, 30);


// 27-dic (Tuerca, orden del dueño): el menú de Navidad de ALUA solo se podía encargar hasta el 26-dic. En la página de catering para empresas
// se quita el bloque «Catering de Navidad para tu empresa» (35 €, botón de WhatsApp), que está en los datos de Elementor. Para deshacer, borra este bloque.
function lh_alua_sin_navidad_empresas($html) {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    if ($host !== 'aluacatering.es' || $path !== '/catering-para-empresas-en-valencia/' || strpos($html, 'id="navidad-empresas"') === false) return $html;
    return preg_replace('~<section class="alua-section alua-section--food" id="navidad-empresas">.*?</section>\s*~s', '', $html, 1);
}
add_filter('elementor/widget/render_content', function ($html, $widget) { return lh_alua_sin_navidad_empresas($html); }, 23, 2);
add_filter('elementor/frontend/the_content', 'lh_alua_sin_navidad_empresas', PHP_INT_MAX);
add_filter('the_content', 'lh_alua_sin_navidad_empresas', PHP_INT_MAX);
