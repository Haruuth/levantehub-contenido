<?php
/**
 * Plugin Name: LevanteHUB · Analytics cuenta la visita al abrir la página
 * Description: En erevanprint.com el optimizador LiteSpeed retrasa la etiqueta de Google (Site Kit, gtag.js) hasta que la persona toca o mueve algo; quien entra y se va sin tocar nada no se cuenta en Analytics (Search Console 158 clics en 28 días, Analytics solo 15 visitas de Google). Este complemento saca la etiqueta de Google y su código de arranque del retraso de LiteSpeed, sin tocar textos, diseño, cookies ni el resto de optimizaciones. Para deshacer: borrar este archivo de mu-plugins.
 * Version: 1.0 (16-dic-2026)
 */
if (!defined('ABSPATH')) exit;

function lh_analytics_sr_activo() {
	if (is_admin() || wp_doing_ajax()) return false;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	return in_array($host, ['erevanprint.com'], true);
}

// 1) Lista de exclusiones de LiteSpeed (diferir/retrasar JS y modo invitado): todo lo que contenga estos textos se carga normal.
function lh_analytics_sr_exc($lista) {
	if (!lh_analytics_sr_activo()) return $lista;
	if (!is_array($lista)) $lista = $lista ? preg_split('/\r?\n/', (string) $lista) : [];
	foreach (['googletagmanager.com/gtag', 'google_gtagjs', 'gtag(', 'dataLayer'] as $t) {
		if (!in_array($t, $lista, true)) $lista[] = $t;
	}
	return $lista;
}
add_filter('litespeed_optm_js_defer_exc', 'lh_analytics_sr_exc');
add_filter('litespeed_optm_gm_js_exc', 'lh_analytics_sr_exc');
add_filter('litespeed_optimize_js_excludes', 'lh_analytics_sr_exc');

// 2) Marca explícita en las etiquetas de Site Kit para que LiteSpeed no las toque.
add_filter('script_loader_tag', function ($tag, $handle) {
	if (!lh_analytics_sr_activo() || $handle !== 'google_gtagjs') return $tag;
	if (strpos($tag, 'data-no-defer') === false) $tag = str_replace('<script ', '<script data-no-optimize="1" data-no-defer="1" ', $tag);
	return $tag;
}, 99, 2);
add_filter('wp_inline_script_attributes', function ($attr, $js) {
	if (!lh_analytics_sr_activo()) return $attr;
	$id = (string) ($attr['id'] ?? '');
	if (strpos($id, 'google_gtagjs') === 0 || strpos((string) $js, 'gtag(') !== false) {
		$attr['data-no-optimize'] = '1';
		$attr['data-no-defer'] = '1';
	}
	return $attr;
}, 99, 2);
