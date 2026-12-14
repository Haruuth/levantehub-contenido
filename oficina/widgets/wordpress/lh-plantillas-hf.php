<?php
/**
 * Plugin Name: LevanteHUB · Plantillas de cabecera y pie fuera de Google
 * Description: Las plantillas de cabecera y pie de Elementor (/elementor-hf/...) quedan ocultas para Google (noindex) y fuera del mapa del sitio de Yoast. La cabecera y el pie de la web se siguen viendo igual. Propuesta de Tuerca aprobada por el dueño el 14-dic-2026. Para deshacer: borrar este archivo de mu-plugins.
 * Version: 1.1: vacía una vez la caché de mapas del sitio de Yoast para que el cambio se vea ya.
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

// Una sola vez: vaciar la caché de mapas del sitio de Yoast para que la plantilla desaparezca ya del sitemap.
add_action('init', function () {
	if (get_option('lhhf_cache_vaciada') === '1') { return; }
	if (class_exists('WPSEO_Sitemaps_Cache')) { WPSEO_Sitemaps_Cache::clear(); }
	global $wpdb;
	$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_wpseo\\_sitemap%' OR option_name LIKE '\\_transient\\_timeout\\_wpseo\\_sitemap%'");
	update_option('lhhf_cache_vaciada', '1', false);
}, 99);
