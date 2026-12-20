<?php
/**
 * Plugin Name: LevanteHUB · Globo de novedades tranquilo (Clarity)
 * Description: Arreglos del mapa de calor de Clarity (16-dic-2026). Fachadas Levante: en el móvil el globo de novedades ya no se abre solo encima de la portada (≈56 % de los toques del móvil se iban en cerrar avisos); se abre al tocar la campana. ÚNICO: en las páginas de reserva (/reserva-unico/) no sale el globo de novedades, que tapaba el calendario (1 de cada 3 toques era para cerrarlo). No toca plantilla, cabecera, pie, menús ni el globo en el resto de páginas. Para deshacer: borrar este archivo de mu-plugins.
 * Version: 1.2 (20-dic-2026: ÚNICO /dardos-en-valencia/ en el móvil, mapa de calor de Clarity de 30 días: la × del globo de novedades 19 %, la × de cookies 19 % y la × del aviso «¿Quieres una web así?» 14 % de los toques; el globo y ese aviso ya no se abren solos encima de la página en el móvil, solo al tocar la campana o el botón de LevanteHUB; el aviso de cookies se queda, es obligatorio) · 1.1 (17-dic-2026: ALUA Catering igual que Fachadas en el móvil, porque en su portada más de la mitad de los toques del móvil eran para cerrar avisos; Erevan Print: un solo aviso de cookies, el de CookieAdmin, sin la segunda ventana «Accept / No» de Cookie Notice que salía a la vez) · 1.0 (16-dic-2026)
 */
if (!defined('ABSPATH')) exit;

function lh_globo_tranquilo_caso() {
	if (is_admin() || wp_doing_ajax()) return '';
	$host = strtolower(preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST)));
	$path = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') . '/';
	if ($host === 'fachadaslevante.es' || $host === 'aluacatering.es') return 'movil';
	if ($host === 'erevanprint.com') return 'un-aviso';
	if ($host === 'unicovalencia.com' && strpos($path, '/reserva-unico/') === 0) return 'fuera';
	if ($host === 'unicovalencia.com' && $path === '/dardos-en-valencia/') return 'movil-lhb';
	return '';
}

add_action('wp_head', function () {
	$c = lh_globo_tranquilo_caso();
	if ($c === 'movil') {
		echo "<style id=\"lh-globo-tranquilo\">@media (max-width:767px){body:not(.lhnov-abierto) #lhnov .b{display:none!important}}</style>\n";
	} elseif ($c === 'movil-lhb') {
		echo "<style id=\"lh-globo-tranquilo\">@media (max-width:767px){body:not(.lhnov-abierto) #lhnov .b{display:none!important}body:not(.lhb-abierto) #lhb .p{display:none!important}}</style>\n";
	} elseif ($c === 'un-aviso') {
		// Dos avisos de cookies a la vez (CookieAdmin y Cookie Notice): se deja solo el de CookieAdmin, que es el que gestiona el consentimiento.
		echo "<style id=\"lh-globo-tranquilo\">.cookieadmin_law_container~#cookie-notice,body:has(.cookieadmin_law_container) #cookie-notice{display:none!important}</style>\n";
	} elseif ($c === 'fuera') {
		echo "<style id=\"lh-globo-tranquilo\">#lhnov{display:none!important}</style>\n";
	}
}, 99);

add_action('wp_footer', function () {
	$c = lh_globo_tranquilo_caso();
	if ($c !== 'movil' && $c !== 'movil-lhb') return;
	echo "<script id=\"lh-globo-tranquilo-js\">document.addEventListener('click',function(e){if(!e.target.closest)return;if(e.target.closest('#lhnov .bell'))document.body.classList.add('lhnov-abierto');if(e.target.closest('#lhb button.f'))document.body.classList.add('lhb-abierto');},true);</script>\n";
}, 99);
