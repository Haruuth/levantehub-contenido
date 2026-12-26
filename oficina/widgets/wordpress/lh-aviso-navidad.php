<?php
/**
 * Plugin Name: LevanteHUB · Aviso de Navidad
 * Description: Franja fina encima de la cabecera con acceso directo a la página de Navidad / Año Nuevo. aluacatering.es (menú de Navidad) y erevanprint.com (Año Nuevo, 3 idiomas), hasta el 6 de enero de 2027. No toca la plantilla ni Elementor.
 * Version: 1.3 (27-dic-2026: ALUA hasta el 26-dic, orden del dueño) · 1.2 (6-dic-2026)
 */
if (!defined('ABSPATH')) exit;

function lh_aviso_navidad_datos() {
	if (is_admin() || wp_doing_ajax()) return null;
	if (current_time('Y-m-d') > '2027-01-06') return null;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	$path = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') . '/';
	if ($host === 'aluacatering.es') {
		if (current_time('Y-m-d') > '2026-12-26') return null; // 27-dic (orden del dueño): el menú de Navidad solo se encargaba hasta el 26-dic.
		$d = ['url' => '/menu-navidad-a-domicilio-valencia/', 'txt' => '<b>Menú de Navidad a domicilio</b> <span class="lh-nav-extra">· 35 € por persona, IVA y transporte incluidos</span>', 'btn' => 'Ver el menú', 'tema' => 'alua'];
	} elseif ($host === 'erevanprint.com' && false) { // Erevan: el Año Nuevo va en la franja única de lh-anuncio-web.php
		$t = [
			'hy' => ['url' => '/new-year-printing-yerevan/', 'txt' => '<b>Ամանոր 2027</b> <span class="lh-nav-extra">· օրացույցներ, բացիկներ և նվերներ ձեր լոգոյով</span>', 'btn' => 'Տեսնել'],
			'ru' => ['url' => '/ru/novogodnyaya-poligrafiya-erevan/', 'txt' => '<b>Новый год 2027</b> <span class="lh-nav-extra">· календари, открытки и подарки с вашим логотипом</span>', 'btn' => 'Смотреть'],
			'en' => ['url' => '/en/new-year-printing-yerevan/', 'txt' => '<b>New Year 2027</b> <span class="lh-nav-extra">· calendars, cards and gifts with your logo</span>', 'btn' => 'See more'],
		];
		$l = strpos($path, '/ru/') === 0 ? 'ru' : (strpos($path, '/en/') === 0 ? 'en' : 'hy');
		$d = $t[$l] + ['tema' => 'erevan'];
	} else return null;
	if ($path === $d['url']) return null;
	return $d;
}
function lh_aviso_navidad_activo() { return (bool) lh_aviso_navidad_datos(); }

add_action('wp_head', function () {
	if (!lh_aviso_navidad_activo()) return;
	echo '<style id="lh-aviso-navidad">
.lh-nav{position:relative;z-index:9999;background:linear-gradient(90deg,#123524,#1d4a33 55%,#123524);color:#fff;font-family:Poppins,Roboto,sans-serif;border-bottom:2px solid #d9b45a}
.lh-nav a{display:flex;align-items:center;justify-content:center;gap:14px;flex-wrap:wrap;max-width:1200px;margin:0 auto;padding:9px 16px;color:#fff;text-decoration:none;font-size:15px;line-height:1.35;text-align:center}
.lh-nav b{color:#f2d27e;font-weight:600}
.lh-nav .lh-nav-btn{display:inline-block;background:#d9b45a;color:#123524;font-weight:700;padding:6px 16px;border-radius:999px;font-size:14px;white-space:nowrap}
.lh-nav a:hover .lh-nav-btn,.lh-nav a:focus .lh-nav-btn{background:#f2d27e}
.lh-nav.erevan{background:linear-gradient(90deg,#3a0d18,#1b2a55 55%,#3a0d18);border-bottom:1px solid rgba(255,255,255,.15);font-family:inherit}
.lh-nav.erevan b{color:#fff}.lh-nav.erevan .lh-nav-btn{background:#fff;color:#1b2a55}
@media(max-width:600px){.lh-nav a{gap:8px;font-size:13.5px;padding:8px 12px}.lh-nav .lh-nav-extra{display:none}}
</style>';
}, 99);

add_action('wp_body_open', function () {
	$d = lh_aviso_navidad_datos(); if (!$d) return;
	echo '<div class="lh-nav ' . esc_attr($d['tema']) . '" role="region" aria-label="Navidad"><a href="' . esc_url(home_url($d['url'])) . '"><span>🎄 ' . wp_kses($d['txt'], ['b' => [], 'span' => ['class' => []]]) . '</span><span class="lh-nav-btn">' . esc_html($d['btn']) . '</span></a></div>';
}, 0);
