<?php
/**
 * Plugin Name: LevanteHUB · Erevan Print: idiomas de las páginas nuevas
 * Description: Para las páginas nuevas de erevanprint.com que el complemento de la web (erevan-print-growth) aún no conoce: pone las etiquetas hreflang entre sus versiones en armenio, ruso e inglés y hace que las banderas de la cabecera y el pie lleven a la misma página en el otro idioma (en vez de a la portada). Un grupo por página; para deshacer, borra su línea o este archivo de mu-plugins. No toca la plantilla, la cabecera, el pie ni Elementor.
 * Version: 1.4 (2-ene-2027: + camisetas y Pascua/7 de abril)
 */
if (!defined('ABSPATH')) exit;

function lh_erevan_idiomas_grupo() {
	static $g = false;
	if ($g !== false) return $g;
	$g = null;
	if (is_admin() || wp_doing_ajax()) return $g;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	if ($host !== 'erevanprint.com') return $g;
	$grupos = [
		// 16-dic-2026 (Monika): tarjetas de visita, precio y plazos
		['hy' => '/aycekarteri-tpagrutyun-erevan/', 'ru' => '/ru/pechat-vizitok-erevan/', 'en' => '/en/business-card-printing-yerevan/'],
		// 16-dic-2026 (Tuerca): xerox y copias
		['hy' => '/xerox-yerevan/', 'ru' => '/ru/kseroks-erevan/', 'en' => '/en/xerox-copy-shop-yerevan/'],
		// 17-dic-2026 (Tuerca): temporada 14/23 febrero y 8 marzo
		['hy' => '/petrvari-14-23-tpagrutyun-erevan/', 'ru' => '/ru/valentinki-i-podarki-23-fevralya-erevan/', 'en' => '/en/valentines-day-printing-yerevan/'],
		['hy' => '/marti-8-tpagrutyun-erevan/', 'ru' => '/ru/otkrytki-i-podarki-8-marta-erevan/', 'en' => '/en/march-8-printing-yerevan/'],
		// 26-dic-2026 (Tuerca, orden del dueño): impresión de fotos
		['hy' => '/lusankarneri-tpagrutyun-erevan/', 'ru' => '/ru/pechat-foto-erevan/', 'en' => '/en/photo-printing-yerevan/'],
		// 2-ene-2027 (Tuerca, orden del dueño): camisetas con logo y Pascua/7 de abril
		['hy' => '/shapikneri-tpagrutyun-erevan/', 'ru' => '/ru/pechat-na-futbolkah-erevan/', 'en' => '/en/t-shirt-printing-yerevan/'],
		['hy' => '/zatik-tpagrutyun-erevan/', 'ru' => '/ru/otkrytki-na-pashu-i-7-aprelya-erevan/', 'en' => '/en/easter-printing-yerevan/'],
	];
	$path = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') . '/';
	foreach ($grupos as $gr) {
		if (in_array($path, $gr, true)) { $g = $gr; break; }
	}
	return $g;
}

add_action('wp_head', function () {
	$g = lh_erevan_idiomas_grupo();
	if (!$g) return;
	foreach ($g as $l => $p) echo '<link rel="alternate" hreflang="' . esc_attr($l) . '" href="' . esc_url(home_url($p)) . '" />' . "\n";
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url(home_url($g['hy'])) . '" />' . "\n";
}, 2);

add_action('wp_footer', function () {
	$g = lh_erevan_idiomas_grupo();
	if (!$g) return;
	$m = [];
	foreach ($g as $l => $p) $m[$l] = home_url($p);
	echo '<script>(function(){var m=' . wp_json_encode($m) . ';document.querySelectorAll(".ep-site-languages a[hreflang]").forEach(function(a){var l=a.getAttribute("hreflang");if(m[l])a.href=m[l];});})();</script>' . "\n";
}, 99);
