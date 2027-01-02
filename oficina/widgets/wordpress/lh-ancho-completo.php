<?php
/**
 * Plugin Name: LevanteHUB · Ancho completo página a página
 * Description: Orden del dueño (16-dic-2026): las páginas creadas o mejoradas por la oficina ocupan todo el ancho también en pantallas grandes (2560 px), con margen a los lados y bien en el móvil. Solo CSS y solo en las páginas de la lista (por su número de página). No toca la plantilla, la cabecera, el pie, los menús ni los ajustes de Astra/Elementor. Para deshacer una página, quitar su línea; para deshacerlo todo, borrar este archivo de mu-plugins.
 * Version: 1.6 (2-ene-2027: comuniones de ALUA) · 1.5 (17-dic-2026)
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
	if (is_admin()) return;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	$W = 'calc(100% - clamp(28px,6vw,160px))';
	$css = [
		'fachadaslevante.es' => [
			// ITE (2299) y trabajos verticales o andamios (1994): el límite de 1440 px de .fl-wrap
			"body.postid-2299 .entry-content .fl-wrap:not(.fl-header-inner),body.postid-1994 .entry-content .fl-wrap:not(.fl-header-inner){max-width:none!important;width:$W!important}",
			"body.postid-1994 .entry-content .fl-content{max-width:none!important}",
			"body.postid-1994 .entry-content .fl-content>p,body.postid-1994 .entry-content .fl-content>ul,body.postid-1994 .entry-content .fl-content>ol{max-width:80ch}",
			// Presupuesto de fachadas (2096): contenedores .w del contenido
			"body.page-id-2096 .entry-content .w{max-width:none!important;width:$W!important;margin-left:auto!important;margin-right:auto!important}",
			// 1.3: rehabilitación (1649), impermeabilización de terrazas (1651) y servicios de trabajos verticales (1664), páginas mejoradas el 16-dic (propuestas de Romu): el límite de 1440 px de .fl-wrap
			"body.page-id-1649 .fl26 .fl-wrap:not(.fl-header-inner),body.page-id-1651 .fl26 .fl-wrap:not(.fl-header-inner),body.page-id-1664 .fl26 .fl-wrap:not(.fl-header-inner){max-width:none!important;width:$W!important}",
			"body.page-id-1649 .flsl-seo-in,body.page-id-1651 .flsl-seo-in,body.page-id-1664 .flsl-seo-in{max-width:none!important;width:$W!important;margin-left:auto!important;margin-right:auto!important}",
			"body.page-id-1649 .fl26 .fl-lead,body.page-id-1651 .fl26 .fl-lead,body.page-id-1664 .fl26 .fl-lead,body.page-id-1649 .fl26 .fl-split p,body.page-id-1651 .fl26 .fl-split p{max-width:80ch}",
			// 1.5 (17-dic): limpieza y mantenimiento de fachadas (2302), mejorada hoy: el límite de 1440 px de .fl-wrap
			"body.page-id-2302 .fl26 .fl-wrap:not(.fl-header-inner){max-width:none!important;width:$W!important}",
			"body.page-id-2302 .fl26 .fl-lead,body.page-id-2302 .fl26 .fl-split p{max-width:80ch}",
		],
		'aluacatering.es' => [
			// Catering de canapés (2254): contenedores de Elementor de 1140 px, solo en el contenido de esa entrada
			".elementor-2254 .e-con-inner{max-width:$W!important}",
			// Catering para empresas (2566)
			"body.postid-2566 .alua-container{max-width:none!important;width:$W!important;margin-left:auto!important;margin-right:auto!important}",
			// Menú de Navidad (2893): el fondo de Navidad deja el contenido en 1180 px con su relleno lateral
			"body.postid-2893 .alua-fiestas.xmas{padding-left:clamp(14px,3vw,80px)!important;padding-right:clamp(14px,3vw,80px)!important}",
			// 1.4: catering para cumpleaños (2991), página nueva del 16-dic: el contenedor de Astra de 1200 px, solo en esa página (sus secciones ya van de lado a lado)
			"body.page-id-2991 #content .ast-container{max-width:none!important;padding-left:0!important;padding-right:0!important}",
			"body.page-id-2991 .entry-content[data-ast-blocks-layout]>*{max-width:none!important}",
			// 1.6 (2-ene-2027): catering para comuniones (3086), página nueva: igual que cumpleaños
			"body.page-id-3086 #content .ast-container{max-width:none!important;padding-left:0!important;padding-right:0!important}",
			"body.page-id-3086 .entry-content[data-ast-blocks-layout]>*{max-width:none!important}",
			"body.postid-2893 .alua-faq{max-width:none!important;width:$W!important;margin-left:auto!important;margin-right:auto!important;box-sizing:border-box}",
		],
		'unicovalencia.com' => [
			// Actualidad de Valencia (19895): contenedores de Elementor de 1200 px
			".elementor-19895 .e-con-inner{max-width:$W!important}",
			// Juego del impostor (19536)
			"body.postid-19536 .uimp .uimp-in{max-width:none!important;width:$W;margin-left:auto;margin-right:auto;box-sizing:border-box}",
			"body.postid-19536 .ui-panel,body.postid-19536 .ui-hero{max-width:none!important}",
		],
		'erevanprint.com' => [
			// Pegatinas y etiquetas (653): contenedor de Astra de 1240 px, solo en esa página
			"body.page-id-653 #content .ast-container{max-width:none!important;width:$W;margin-left:auto;margin-right:auto}",
			// 1.1: títulos, botones e imagen del grupo ep-landing salían a 1200 px por el diseño «constrained» de los bloques (medido 68 % a 2560 px)
			// 1.2: esta página no tiene .entry-content (plantilla de Elementor): el grupo cuelga de .ast-container
			"body.page-id-653 .ep-landing>:not(p){max-width:none!important}",
			"body.page-id-653 .ep-landing>p{max-width:90ch!important;margin-left:0!important}",
		],
	];
	if (empty($css[$host])) return;
	echo "<style id=\"lh-ancho-completo\">\n" . implode("\n", $css[$host]) . "\n</style>\n";
}, 100);
