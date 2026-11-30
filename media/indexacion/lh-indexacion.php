<?php
/**
 * Plugin Name: LevanteHUB · Indexación limpia
 * Description: Quita de Google las páginas que no aportan (autor, «sin categoría», búsquedas, adjuntos, plantillas de cabecera y pie, feeds) y marca como desaparecidas las URLs retiradas. Revisión de Search Console del 30-nov-2026.
 */
if (!defined('ABSPATH')) { exit; }

function lhidx_es_basura() {
	if (is_admin()) { return false; }
	return is_author() || is_search() || is_attachment()
		|| is_category(array('uncategorized', 'sin-categoria'))
		|| is_singular('elementor-hf');
}

// Meta robots: noindex, follow (WordPress y Yoast).
add_filter('wp_robots', function ($r) {
	if (lhidx_es_basura()) { unset($r['index']); $r['noindex'] = true; $r['follow'] = true; }
	return $r;
}, 999);
add_filter('wpseo_robots_array', function ($r) {
	if (lhidx_es_basura()) { $r['index'] = 'noindex'; $r['follow'] = 'follow'; }
	return $r;
}, 999);

add_action('template_redirect', function () {
	$ruta = strtolower(rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/')) . '/';
	$host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));

	// URLs retiradas para siempre: 410 para que Google las olvide antes.
	$retiradas = array(
		'erevanprint.com' => array('/tienda/', '/tienda/feed/'),
	);
	if (isset($retiradas[$host]) && in_array($ruta, $retiradas[$host], true)) {
		status_header(410);
		nocache_headers();
		echo '<!doctype html><meta charset="utf-8"><title>410</title><p>Esta página ya no existe. <a href="/">Ir al inicio</a></p>';
		exit;
	}

	// Plantillas de cabecera y pie: no son páginas, se manda a la portada.
	if (is_singular('elementor-hf') && !current_user_can('edit_posts')) {
		wp_safe_redirect(home_url('/'), 301);
		exit;
	}

	// Los feeds no deben salir en Google.
	if (is_feed()) {
		header('X-Robots-Tag: noindex, follow', true);
	}
}, 1);

// Fuera del sitemap de Yoast lo que no es contenido.
add_filter('wpseo_sitemap_exclude_post_type', function ($ex, $tipo) {
	return $tipo === 'elementor-hf' ? true : $ex;
}, 10, 2);
add_filter('wpseo_sitemap_exclude_taxonomy', function ($ex, $tax) {
	return $tax === 'post_format' ? true : $ex;
}, 10, 2);
