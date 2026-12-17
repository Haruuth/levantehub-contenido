<?php
/**
 * Plugin Name: LevanteHUB · IndexNow (Yandex y Bing)
 * Description: Avisa a Yandex y Bing (protocolo oficial IndexNow, gratis y sin cuentas) cada vez que se publica o cambia una página o entrada, y sirve el archivo-clave /<clave>.txt. Propuesta de Romu (17-dic-2026). Para deshacer, borra este archivo de mu-plugins. No toca la plantilla, la cabecera, el pie ni Elementor.
 * Version: 1.0 (17-dic-2026)
 */
if (!defined('ABSPATH')) exit;

function lh_indexnow_clave() { return 'cbbf38e7b904e33f59a543a639254f8f'; }
function lh_indexnow_host() { return preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST)); }

// Archivo-clave: https://<web>/<clave>.txt devuelve la clave en texto plano.
add_action('init', function () {
	$p = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
	if ($p === '/' . lh_indexnow_clave() . '.txt') {
		status_header(200); header('Content-Type: text/plain; charset=utf-8'); header('X-Robots-Tag: noindex');
		echo lh_indexnow_clave(); exit;
	}
}, 0);

function lh_indexnow_enviar(array $urls) {
	$host = lh_indexnow_host();
	$urls = array_values(array_unique(array_filter($urls, function ($u) use ($host) {
		return is_string($u) && preg_replace('/^www\./', '', (string) parse_url($u, PHP_URL_HOST)) === $host;
	})));
	if (!$urls) return [];
	$cuerpo = wp_json_encode(['host' => $host, 'key' => lh_indexnow_clave(), 'keyLocation' => home_url('/' . lh_indexnow_clave() . '.txt'), 'urlList' => array_slice($urls, 0, 10000)]);
	$res = [];
	foreach (['https://yandex.com/indexnow', 'https://api.indexnow.org/indexnow'] as $ep) {
		$r = wp_remote_post($ep, ['timeout' => 15, 'headers' => ['Content-Type' => 'application/json; charset=utf-8'], 'body' => $cuerpo]);
		$res[$ep] = is_wp_error($r) ? $r->get_error_message() : wp_remote_retrieve_response_code($r);
	}
	update_option('lh_indexnow_ultimo', ['fecha' => current_time('mysql'), 'urls' => count($urls), 'respuesta' => $res], false);
	return $res;
}

// Al publicar o actualizar una página o entrada pública: aviso (una vez por petición, al final).
add_action('transition_post_status', function ($nuevo, $viejo, $post) {
	if ($nuevo !== 'publish' || wp_is_post_revision($post) || wp_is_post_autosave($post)) return;
	if (!in_array($post->post_type, ['page', 'post'], true)) return;
	$GLOBALS['lh_indexnow_cola'][] = get_permalink($post);
}, 10, 3);
add_action('shutdown', function () {
	if (!empty($GLOBALS['lh_indexnow_cola'])) lh_indexnow_enviar($GLOBALS['lh_indexnow_cola']);
});

// Envío manual de la oficina: POST /wp-json/lh-oficina/v1/indexnow (portadas + páginas y entradas cambiadas en los últimos 60 días). Máximo una vez por hora.
add_action('rest_api_init', function () {
	register_rest_route('lh-oficina/v1', '/indexnow', [
		'methods' => ['GET', 'POST'], 'permission_callback' => '__return_true',
		'callback' => function ($req) {
			if ($req->get_method() === 'GET') return get_option('lh_indexnow_ultimo', []);
			if (get_transient('lh_indexnow_manual')) return ['ok' => false, 'error' => 'Ya se envió hace menos de una hora', 'ultimo' => get_option('lh_indexnow_ultimo', [])];
			set_transient('lh_indexnow_manual', 1, HOUR_IN_SECONDS);
			$urls = [home_url('/')];
			foreach (get_posts(['post_type' => ['page', 'post'], 'post_status' => 'publish', 'numberposts' => 300, 'date_query' => [['column' => 'post_modified_gmt', 'after' => '60 days ago']]]) as $p) $urls[] = get_permalink($p);
			foreach (['/ru/', '/en/'] as $x) $urls[] = home_url($x);
			return ['ok' => true, 'urls' => count(array_unique($urls)), 'respuesta' => lh_indexnow_enviar($urls)];
		},
	]);
});
