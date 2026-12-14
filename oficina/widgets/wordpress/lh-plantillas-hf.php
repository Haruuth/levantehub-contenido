<?php
/**
 * Plugin Name: LevanteHUB · Plantillas de cabecera y pie fuera de Google
 * Description: Las plantillas de cabecera y pie de Elementor (/elementor-hf/...) quedan ocultas para Google (noindex) y fuera del mapa del sitio de Yoast. La cabecera y el pie de la web se siguen viendo igual. Propuesta de Tuerca aprobada por el dueño el 14-dic-2026. Para deshacer: borrar este archivo de mu-plugins.
 * Version: 1.3: prioridad alta y tipo «elementor-hf» marcado como noindex en los ajustes de Yoast (solo en memoria, no cambia la base de datos). 1.2: vacía una vez la caché de mapas del sitio de Yoast (transitorios yst_sm_) para que el cambio se vea ya.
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
}, 9999, 2);

// Para Yoast, las plantillas son un tipo «sin indexar»: así no entran en el mapa del sitio.
add_filter('option_wpseo_titles', function ($o) {
	if (is_array($o)) { $o['noindex-elementor-hf'] = true; }
	return $o;
}, 9999);

// Una sola vez: vaciar la caché de mapas del sitio de Yoast para que la plantilla desaparezca ya del sitemap.
add_action('init', function () {
	if (get_option('lhhf_cache_vaciada_13') === '1') { return; }
	global $wpdb;
	$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_yst\\_sm%' OR option_name LIKE '\\_transient\\_timeout\\_yst\\_sm%' OR option_name LIKE '\\_transient\\_wpseo\\_sitemap%'");
	if (class_exists('WPSEO_Sitemaps_Cache_Validator')) { WPSEO_Sitemaps_Cache_Validator::invalidate_storage(); }
	wp_cache_flush();
	update_option('lhhf_cache_vaciada_13', '1', false);
}, 99);

// Señal para comprobar desde fuera que este complemento está activo.
add_action('send_headers', function () { header('X-LH-Plantillas: 1.3'); });
