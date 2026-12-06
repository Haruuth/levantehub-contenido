<?php
/**
 * Plugin Name: LevanteHUB · Anuncio de diseño web
 * Description: Franja fina encima de la cabecera de erevanprint.com que anuncia la creación de webs de LevanteHUB, en el idioma de cada página (armenio, ruso, inglés). Pedido por el dueño (6-dic-2026). No toca la plantilla ni Elementor.
 * Version: 1.0 (6-dic-2026)
 */
if (!defined('ABSPATH')) exit;

function lh_anuncio_web_datos() {
	if (is_admin() || wp_doing_ajax()) return null;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	if ($host !== 'erevanprint.com') return null;
	$path = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') . '/';
	$t = [
		'hy' => ['url' => '/veb-kayqeri-steghcum-erevan/', 'txt' => 'Ձեզ կա՞յք է պետք։ Ստեղծում ենք կայքեր, որոնք հաճախորդներ են բերում', 'btn' => 'Իմանալ ավելին'],
		'ru' => ['url' => '/ru/sozdanie-i-obsluzhivanie-saytov-erevan/', 'txt' => 'Нужен сайт? Делаем сайты, которые приводят клиентов', 'btn' => 'Подробнее'],
		'en' => ['url' => '/en/website-design-and-management-yerevan/', 'txt' => 'Need a website? We build websites that bring you customers', 'btn' => 'Learn more'],
	];
	$l = strpos($path, '/ru/') === 0 ? 'ru' : (strpos($path, '/en/') === 0 ? 'en' : 'hy');
	if ($path === $t[$l]['url']) return null;
	return $t[$l];
}

add_action('wp_head', function () {
	if (!lh_anuncio_web_datos()) return;
	echo '<style id="lh-anuncio-web">
.lh-adw{position:relative;z-index:9999;background:#0b1430;border-bottom:1px solid rgba(255,255,255,.12);font-family:inherit}
.lh-adw a{display:flex;align-items:center;justify-content:center;gap:14px;flex-wrap:wrap;max-width:1200px;margin:0 auto;padding:8px 16px;color:#dfe6ff;text-decoration:none;font-size:14.5px;line-height:1.35;text-align:center}
.lh-adw .lh-adw-btn{display:inline-block;background:#4f7cff;color:#fff;font-weight:700;padding:5px 15px;border-radius:999px;font-size:13.5px;white-space:nowrap}
.lh-adw a:hover .lh-adw-btn,.lh-adw a:focus .lh-adw-btn{background:#6b91ff}
@media(max-width:600px){.lh-adw a{gap:8px;font-size:13px;padding:7px 12px}}
</style>';
}, 99);

add_action('wp_body_open', function () {
	$d = lh_anuncio_web_datos(); if (!$d) return;
	echo '<div class="lh-adw" role="region" aria-label="LevanteHUB"><a href="' . esc_url(home_url($d['url'])) . '"><span>💻 ' . esc_html($d['txt']) . ' · <b>LevanteHUB</b></span><span class="lh-adw-btn">' . esc_html($d['btn']) . '</span></a></div>';
}, 1);
