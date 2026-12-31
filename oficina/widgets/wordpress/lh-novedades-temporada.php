<?php
/**
 * Plugin Name: LevanteHUB · Globo de novedades sin páginas fuera de temporada
 * Description: Del 27-dic al 31-oct, el globo de novedades no anuncia páginas de Navidad o Nochevieja (orden del dueño, 31-dic-2026). La página sigue publicada para el año que viene. No toca plantilla, cabecera, pie ni menús. Para deshacer: borrar este archivo de mu-plugins.
 * Version: 1.0 (31-dic-2026)
 */
if (!defined('ABSPATH')) exit;
add_filter('posts_results', function ($posts, $q) {
	if (is_admin() || !is_array($posts)) return $posts;
	$hoy = current_time('m-d');
	if ($hoy >= '11-01' && $hoy <= '12-26') return $posts;
	// Solo la consulta del globo de novedades: entradas y páginas de los últimos 90 días, 30 resultados.
	$pt = (array) $q->get('post_type');
	if ((int) $q->get('posts_per_page') !== 30 || !in_array('page', $pt, true) || !in_array('post', $pt, true) || !$q->get('date_query')) return $posts;
	return array_values(array_filter($posts, function ($p) { return !preg_match('/navidad|nochevieja/i', $p->post_name); }));
}, 10, 2);
