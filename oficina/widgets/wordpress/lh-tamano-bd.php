<?php
/**
 * Plugin Name: LevanteHUB · Tamaño de la base de datos
 * Description: Solo lectura. Dice qué tablas ocupan más y cuántas revisiones, borradores y datos temporales hay, para saber qué se puede limpiar. No cambia nada.
 * Version: 1.0 (24-dic-2026)
 */
if (!defined('ABSPATH')) exit;
add_action('rest_api_init', function () {
	register_rest_route('lh-oficina/v1', '/tamano-bd', ['methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function () {
		global $wpdb;
		$t = $wpdb->get_results($wpdb->prepare("SELECT table_name n, ROUND((data_length+index_length)/1048576,1) mb, table_rows filas FROM information_schema.tables WHERE table_schema=%s ORDER BY (data_length+index_length) DESC LIMIT 25", DB_NAME), ARRAY_A);
		$p = $wpdb->posts; $o = $wpdb->options; $pm = $wpdb->postmeta;
		$tipos = $wpdb->get_results("SELECT post_type t, post_status s, COUNT(*) n FROM $p GROUP BY post_type, post_status ORDER BY n DESC LIMIT 25", ARRAY_A);
		return [
			'tablas' => $t,
			'por_tipo' => $tipos,
			'transitorios' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $o WHERE option_name LIKE '\\_transient\\_%' OR option_name LIKE '\\_site\\_transient\\_%'"),
			'autoload_mb' => round((float) $wpdb->get_var("SELECT SUM(LENGTH(option_value)) FROM $o WHERE autoload IN ('yes','on','auto-on','auto')") / 1048576, 2),
			'opciones_grandes' => $wpdb->get_results("SELECT option_name n, ROUND(LENGTH(option_value)/1024) kb FROM $o ORDER BY LENGTH(option_value) DESC LIMIT 10", ARRAY_A),
			'postmeta_huerfanos' => (int) $wpdb->get_var("SELECT COUNT(*) FROM $pm m LEFT JOIN $p x ON x.ID=m.post_id WHERE x.ID IS NULL"),
		];
	}]);
});
