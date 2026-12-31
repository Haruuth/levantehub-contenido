<?php
/**
 * Plugin Name: LevanteHUB · Globo de novedades sin páginas fuera de temporada
 * Description: Del 27-dic al 31-oct, el globo de novedades no anuncia páginas de Navidad o Nochevieja (orden del dueño, 31-dic-2026). La página sigue publicada para el año que viene. No toca plantilla, cabecera, pie ni menús. Para deshacer: borrar este archivo de mu-plugins.
 * Version: 1.1 (31-dic-2026: también el globo nuevo, que ordena por fecha de cambio)
 */
if (!defined('ABSPATH')) exit;
add_filter('posts_results', function ($posts, $q) {
	if (is_admin() || !is_array($posts)) return $posts;
	$hoy = current_time('m-d');
	if ($hoy >= '11-01' && $hoy <= '12-26') return $posts;
	// Listados de entradas y páginas (globo de novedades, «lo último»…), nunca la consulta de la propia página.
	if ($q->is_singular() || $q->get('pagename') || $q->get('name') || $q->get('p') || $q->get('page_id')) return $posts;
	$pt = (array) $q->get('post_type');
	if (!in_array('page', $pt, true)) return $posts;
	return array_values(array_filter($posts, function ($p) { return !preg_match('/navidad|nochevieja/i', $p->post_name); }));
}, 10, 2);
