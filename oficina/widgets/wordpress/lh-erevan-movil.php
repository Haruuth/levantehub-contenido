<?php
/**
 * Plugin Name: LevanteHUB · Erevan Print: primera pantalla limpia
 * Description: Arreglos del mapa de calor de Clarity (16-dic-2026) en erevanprint.com: un solo aviso de cookies (se queda CookieAdmin, con aceptar/rechazar; se oculta el aviso duplicado de Cookie Notice), el globo de novedades ya no se abre solo encima de la página (solo al tocar la campana) y, en el móvil, barra fija abajo con WhatsApp y Llamar en las 3 portadas. No toca la plantilla, la cabecera, el pie ni Elementor. Para deshacer: borrar este archivo de mu-plugins.
 * Version: 1.0 (16-dic-2026)
 */
if (!defined('ABSPATH')) exit;

function lh_erevan_movil_activo() {
	if (is_admin() || wp_doing_ajax()) return false;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	return $host === 'erevanprint.com';
}

function lh_erevan_movil_lang() {
	$path = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') . '/';
	if ($path === '//') $path = '/';
	$portadas = ['/' => 'hy', '/ru/' => 'ru', '/en/' => 'en'];
	return $portadas[$path] ?? null;
}

add_action('wp_head', function () {
	if (!lh_erevan_movil_activo()) return;
	echo "<style id=\"lh-erevan-movil\">\n";
	echo "#cookie-notice{display:none!important}\n";
	echo "body:not(.lhnov-abierto) #lhnov .b{display:none!important}\n";
	echo ".lh-ev-barra{display:none}\n";
	// Las 2 franjas de arriba (Año Nuevo y LevanteHUB) ya no se salen de la pantalla del móvil
	echo "@media (max-width:700px){.lh-adw a{justify-content:flex-start;max-width:100%;overflow:hidden;box-sizing:border-box}.lh-adw .x{flex:1 1 auto;max-width:none!important;min-width:0}}\n";
	echo "@media (max-width:767px){.lh-ev-barra{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:9990;gap:8px;padding:8px 10px calc(8px + env(safe-area-inset-bottom));background:rgba(11,18,32,.96);border-top:1px solid rgba(255,255,255,.12);box-shadow:0 -6px 20px rgba(0,0,0,.25)}"
		. ".lh-ev-barra a{flex:1;display:flex;align-items:center;justify-content:center;gap:6px;min-height:46px;border-radius:12px;font:700 16px/1.2 inherit;text-decoration:none;color:#fff}"
		. ".lh-ev-barra a.wa{background:#1fa855}.lh-ev-barra a.tel{background:#0085FF}"
		. "body.lh-ev-con-barra{padding-bottom:70px}}\n";
	echo "</style>\n";
}, 99);

add_action('wp_footer', function () {
	if (!lh_erevan_movil_activo()) return;
	// El globo de novedades solo se abre cuando la persona toca la campana.
	echo "<script id=\"lh-erevan-movil-js\">document.addEventListener('click',function(e){if(e.target.closest&&e.target.closest('#lhnov .bell'))document.body.classList.add('lhnov-abierto');},true);</script>\n";
	$l = lh_erevan_movil_lang();
	if (!$l) return;
	$t = [
		'hy' => ['wa' => 'WhatsApp', 'tel' => 'Զանգել'],
		'ru' => ['wa' => 'WhatsApp', 'tel' => 'Позвонить'],
		'en' => ['wa' => 'WhatsApp', 'tel' => 'Call'],
	][$l];
	echo '<nav class="lh-ev-barra" aria-label="Contact"><a class="wa" href="https://wa.me/37441620002">💬 ' . esc_html($t['wa']) . '</a><a class="tel" href="tel:+37441620002">📞 ' . esc_html($t['tel']) . "</a></nav>\n";
	echo "<script>document.body.classList.add('lh-ev-con-barra');</script>\n";
}, 99);
