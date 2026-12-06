<?php
/**
 * Plugin Name: LevanteHUB · Aviso de Navidad
 * Description: Franja fina encima de la cabecera con acceso directo al menú de Navidad. Solo en aluacatering.es, hasta el 6 de enero de 2027. No toca la plantilla ni Elementor.
 * Version: 1.0 (6-dic-2026)
 */
if (!defined('ABSPATH')) exit;

function lh_aviso_navidad_activo() {
	if (is_admin() || wp_doing_ajax()) return false;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	if ($host !== 'aluacatering.es') return false;
	if (current_time('Y-m-d') > '2027-01-06') return false;
	$path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
	return $path !== 'menu-navidad-a-domicilio-valencia';
}

add_action('wp_head', function () {
	if (!lh_aviso_navidad_activo()) return;
	echo '<style id="lh-aviso-navidad">
.lh-nav{position:relative;z-index:9999;background:linear-gradient(90deg,#123524,#1d4a33 55%,#123524);color:#fff;font-family:Poppins,Roboto,sans-serif;border-bottom:2px solid #d9b45a}
.lh-nav a{display:flex;align-items:center;justify-content:center;gap:14px;flex-wrap:wrap;max-width:1200px;margin:0 auto;padding:9px 16px;color:#fff;text-decoration:none;font-size:15px;line-height:1.35;text-align:center}
.lh-nav b{color:#f2d27e;font-weight:600}
.lh-nav .lh-nav-btn{display:inline-block;background:#d9b45a;color:#123524;font-weight:700;padding:6px 16px;border-radius:999px;font-size:14px;white-space:nowrap}
.lh-nav a:hover .lh-nav-btn,.lh-nav a:focus .lh-nav-btn{background:#f2d27e}
@media(max-width:600px){.lh-nav a{gap:8px;font-size:13.5px;padding:8px 12px}.lh-nav .lh-nav-extra{display:none}}
</style>';
}, 99);

add_action('wp_body_open', function () {
	if (!lh_aviso_navidad_activo()) return;
	echo '<div class="lh-nav" role="region" aria-label="Menú de Navidad"><a href="' . esc_url(home_url('/menu-navidad-a-domicilio-valencia/')) . '"><span>🎄 <b>Menú de Navidad a domicilio</b> <span class="lh-nav-extra">· 35 € por persona, IVA y transporte incluidos</span></span><span class="lh-nav-btn">Ver el menú</span></a></div>';
}, 1);
