<?php
/**
 * Plugin Name: LevanteHUB · Anuncio de diseño web
 * Description: Una sola franja fina encima de la cabecera de erevanprint.com, en el idioma de cada página (armenio, ruso, inglés). Alterna dos avisos: Año Nuevo (hasta el 6-ene-2027) y la creación de webs de LevanteHUB. Pedido por el dueño (6-dic-2026). No toca la plantilla ni Elementor.
 * Version: 2.0 (6-dic-2026)
 */
if (!defined('ABSPATH')) exit;

function lh_anuncio_web_datos() {
	if (is_admin() || wp_doing_ajax()) return null;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	if ($host !== 'erevanprint.com') return null;
	$path = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') . '/';
	$l = strpos($path, '/ru/') === 0 ? 'ru' : (strpos($path, '/en/') === 0 ? 'en' : 'hy');
	$web = [
		'hy' => ['url' => '/veb-kayqeri-steghcum-erevan/', 'tag' => 'LevanteHUB', 'txt' => 'Կայքեր, որոնք հաճախորդներ են բերում', 'cta' => 'Իմանալ ավելին'],
		'ru' => ['url' => '/ru/sozdanie-i-obsluzhivanie-saytov-erevan/', 'tag' => 'LevanteHUB', 'txt' => 'Сайты, которые приводят клиентов', 'cta' => 'Подробнее'],
		'en' => ['url' => '/en/website-design-and-management-yerevan/', 'tag' => 'LevanteHUB', 'txt' => 'Websites that bring you customers', 'cta' => 'Learn more'],
	];
	$ny = [
		'hy' => ['url' => '/new-year-printing-yerevan/', 'tag' => 'Ամանոր 2027', 'txt' => 'Օրացույցներ, բացիկներ և նվերներ ձեր լոգոյով', 'cta' => 'Տեսնել'],
		'ru' => ['url' => '/ru/novogodnyaya-poligrafiya-erevan/', 'tag' => 'Новый год 2027', 'txt' => 'Календари, открытки и подарки с вашим логотипом', 'cta' => 'Смотреть'],
		'en' => ['url' => '/en/new-year-printing-yerevan/', 'tag' => 'New Year 2027', 'txt' => 'Calendars, cards and gifts with your logo', 'cta' => 'See more'],
	];
	$items = [];
	if (current_time('Y-m-d') <= '2027-01-06' && $path !== $ny[$l]['url']) $items[] = $ny[$l] + ['k' => 'ny'];
	if ($path !== $web[$l]['url']) $items[] = $web[$l] + ['k' => 'web'];
	return $items ?: null;
}

add_action('wp_head', function () {
	if (!lh_anuncio_web_datos()) return;
	echo '<style id="lh-anuncio-web">
.lh-adw{position:relative;z-index:9999;height:44px;overflow:hidden;background:#070d1c;font-family:ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}
.lh-adw:after{content:"";position:absolute;left:0;right:0;bottom:0;height:1px;background:linear-gradient(90deg,transparent,#4f8cff 30%,#c04a6b 70%,transparent)}
.lh-adw a{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;gap:12px;padding:0 16px;color:#dfe6ff;text-decoration:none;font-size:14px;white-space:nowrap}
.lh-adw .t{display:inline-flex;align-items:center;gap:6px;font-size:11.5px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;padding:4px 10px;border-radius:999px;color:#cfe0ff;background:rgba(79,140,255,.16);border:1px solid rgba(122,167,255,.4)}
.lh-adw a.ny .t{color:#ffd9e1;background:rgba(192,74,107,.18);border-color:rgba(232,120,150,.45)}
.lh-adw .x{overflow:hidden;text-overflow:ellipsis}
.lh-adw .c{font-weight:700;color:#fff;display:inline-flex;align-items:center;gap:6px}.lh-adw .c:after{content:"→";transition:transform .2s}.lh-adw a:hover .c:after{transform:translateX(3px)}
.lh-adw.two a{animation:lhadw 12s infinite}.lh-adw.two a:nth-child(2){animation-delay:-6s}
@keyframes lhadw{0%,45%{opacity:1;transform:none;visibility:visible}50%,95%{opacity:0;transform:translateY(-8px);visibility:hidden}100%{opacity:1;transform:none;visibility:visible}}
.lh-adw.two:hover a{animation-play-state:paused}
@media(prefers-reduced-motion:reduce){.lh-adw.two a{animation:none}.lh-adw.two a:nth-child(2){display:none}}
@media(max-width:640px){.lh-adw a{gap:8px;font-size:13px}.lh-adw .x{max-width:44vw}}
</style>';
}, 99);

add_action('wp_body_open', function () {
	$items = lh_anuncio_web_datos(); if (!$items) return;
	$o = '<div class="lh-adw' . (count($items) > 1 ? ' two' : '') . '" role="region" aria-label="Erevan Print">';
	foreach ($items as $d) {
		$o .= '<a class="' . esc_attr($d['k']) . '" href="' . esc_url(home_url($d['url'])) . '"><span class="t">' . ($d['k'] === 'ny' ? '🎄 ' : '') . esc_html($d['tag']) . '</span><span class="x">' . esc_html($d['txt']) . '</span><span class="c">' . esc_html($d['cta']) . '</span></a>';
	}
	echo $o . '</div>';
}, 1);
