<?php
/**
 * Plugin Name: LevanteHUB · Plantillas de cabecera y pie fuera de Google
 * Description: Las plantillas de cabecera y pie de Elementor (/elementor-hf/...) quedan ocultas para Google (noindex) y fuera del mapa del sitio de Yoast. La cabecera y el pie de la web se siguen viendo igual. Propuesta de Tuerca aprobada por el dueño el 14-dic-2026. Para deshacer: borrar este archivo de mu-plugins.
 * Version: 1.0
 */
if (!defined('ABSPATH')) { exit; }

function lhhf_es_plantilla() {
	return !is_admin() && is_singular('elementor-hf');
}

add_filter('wp_robots', function ($r) {
	if (lhhf_es_plantilla()) { unset($r['index']); $r['noindex'] = true; $r['follow'] = true; }
	return $r;
}, 999);

add_filter('wpseo_robots_array', function ($r) {
	if (lhhf_es_plantilla()) { $r['index'] = 'noindex'; $r['follow'] = 'follow'; }
	return $r;
}, 999);

add_filter('wpseo_sitemap_exclude_post_type', function ($ex, $tipo) {
	return $tipo === 'elementor-hf' ? true : $ex;
}, 10, 2);
