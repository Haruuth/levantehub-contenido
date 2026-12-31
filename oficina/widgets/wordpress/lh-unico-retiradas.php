<?php
/**
 * Plugin Name: LevanteHUB · ÚNICO: páginas retiradas = 410
 * Description: Orden del dueño (31-dic-2026): ÚNICO deja de publicar guías de normativa para hosteleros, el portal de «Actualidad», el juego online y la página de Instagram, porque no traen clientes que vayan al pub. Esas direcciones responden «410 Ya no existe» para que Google las olvide antes. Solo actúa si la página ya no existe (está en la papelera). Para deshacer: borrar este archivo y restaurar las entradas de la papelera.
 * Version: 1.1 (31-dic-2026): también las categorías vacías de normativa y actualidad, que seguían respondiendo con una página en blanco.
 */
if (!defined('ABSPATH')) exit;
add_action('template_redirect', function () {
	$cat_vacia = is_category(['normativa-licencias', 'actualidad']) && !have_posts();
	if (!is_404() && !$cat_vacia) return;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	if ($host !== 'unicovalencia.com') return;
	$p = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
	$fuera = ['actualidad-valencia', 'derecho-admision-pubs-valencia', 'agua-gratis-bares-restaurantes-valencia', 'alergenos-bares-restaurantes-valencia', 'hojas-reclamaciones-bares-valencia', 'musica-bares-valencia-amenizacion-permisos', 'terrazas-plaza-ayuntamiento-valencia-mobiliario-2026', 'cambio-titularidad-bar-valencia', 'abrir-bar-valencia-licencia-declaracion-responsable', 'terrazas-valencia-permisos-horarios', 'pub-en-valencia-instagram', 'juego-impostor', 'category/normativa-licencias', 'category/actualidad'];
	if (!in_array($p, $fuera, true)) return;
	status_header(410);
	nocache_headers();
	header('X-Robots-Tag: noindex', true);
	echo '<!doctype html><html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Esta página ya no existe · ÚNICO Valencia</title><body style="font-family:system-ui,sans-serif;background:#0d0d0d;color:#fff;display:grid;place-items:center;min-height:100vh;margin:0;text-align:center;padding:6vw"><main><h1>Esta página ya no existe</h1><p>Pero ÚNICO sigue abierto: cócteles, cachimbas, futbolín y tardeo en Calle Joan Llorenç 55.</p><p><a href="' . esc_url(home_url('/reserva-unico/?modo=mesa')) . '" style="display:inline-block;background:#e1151b;color:#fff;padding:14px 22px;border-radius:10px;text-decoration:none;font-weight:700">Reservar mesa</a> <a href="' . esc_url(home_url('/')) . '" style="color:#ffb3b3;margin-left:12px">Ir a la portada</a></p></main></body></html>';
	exit;
}, 1);
