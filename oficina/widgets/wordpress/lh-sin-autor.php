<?php
/**
 * Plugin Name: LevanteHUB · Sin «Por admin»
 * Description: Quita la línea «Por admin / fecha» (con el enlace a /author/admin/, que no existe y manda a la portada) solo en las entradas de la lista. No toca plantilla, cabecera, pie ni menús. Deshacer: borrar este archivo de mu-plugins.
 * Version: 1.0 (20-dic-2026, OK del dueño en el panel: charliebrownie.es /menu-grupos-valencia/, entrada 379)
 */
if (!defined('ABSPATH')) exit;

function lh_sin_autor_ids() {
	$host = strtolower(preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST)));
	$lista = [
		'charliebrownie.es' => [379],
	];
	return $lista[$host] ?? [];
}

function lh_sin_autor_aqui() {
	if (is_admin() || !is_singular()) return false;
	return in_array((int) get_queried_object_id(), lh_sin_autor_ids(), true);
}

// Astra: la línea de autor y fecha de la entrada se genera con este filtro.
add_filter('astra_single_post_meta', function ($out) {
	return lh_sin_autor_aqui() ? '' : $out;
}, 99);

// Por si el tema la pinta por otro camino: ocultarla en esa entrada.
add_action('wp_head', function () {
	if (!lh_sin_autor_aqui()) return;
	echo '<style id="lh-sin-autor">.entry-header .entry-meta,.ast-single-post .entry-meta{display:none!important}</style>' . "\n";
}, 99);
