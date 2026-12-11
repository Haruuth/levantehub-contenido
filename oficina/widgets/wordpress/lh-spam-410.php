<?php
/**
 * Plugin Name: LevanteHUB · Páginas basura del hackeo = 410
 * Description: Las direcciones falsas que creó el hackeo de diciembre de 2026 (productos en alemán) responden «410 Ya no existe» en vez de 404, para que Google las quite antes. Solo afecta a direcciones que ya no existen.
 * Version: 1.0 (11-dic-2026)
 */
if (!defined('ABSPATH')) exit;

add_action('template_redirect', function () {
	if (!is_404()) return;
	$p = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
	if ($p === '' || strpos($p, 'wp-') === 0) return;
	// Las páginas de verdad usan minúsculas; las falsas tienen mayúsculas o acaban en -123456.
	if (preg_match('/[A-Z]/', $p) || preg_match('/-\d{5,7}$/', $p) || preg_match('/^[a-z]+_[a-z]+$/', $p)) {
		status_header(410);
		nocache_headers();
		header('X-Robots-Tag: noindex', true);
		echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Esta página ya no existe - La Pizca de Sal</title><p>Esta página ya no existe. <a href="' . esc_url(home_url('/')) . '">Ir a La Pizca de Sal</a></p>';
		exit;
	}
}, 1);
