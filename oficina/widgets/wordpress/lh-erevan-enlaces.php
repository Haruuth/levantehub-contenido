<?php
/**
 * Plugin Name: LevanteHUB · Erevan Print: enlaces a las páginas de servicios
 * Description: Orden del dueño (22-dic-2026, propuesta de Romu): las páginas de tarjetas de visita no las enlazaba ninguna portada ni el menú. Añade en la cabecera (ordenador y móvil) y en el pie los enlaces «Визитки / Այցեքարտեր / Business cards» y «Ксерокс / Xerox» junto a «Наклейки», enlaza «Печать визиток» del bloque de pedidos más populares de cada portada y pone en las 3 portadas el apartado «Самое востребованное» con las 3 páginas de servicios. Solo cambia el HTML que se envía (no toca la base de datos): para deshacerlo, borra este archivo de mu-plugins.
 * Version: 1.1 (26-dic-2026: tarjeta de ksérox rusa con «Распечатать документы», orden del dueño)
 */
if (!defined('ABSPATH')) exit;

function lh_erevan_enlaces_datos() {
	return [
		'hy' => [
			'pegatinas' => '/sticker-label-printing-yerevan/',
			'menu' => [['/aycekarteri-tpagrutyun-erevan/', 'Այցեքարտեր'], ['/xerox-yerevan/', 'Xerox']],
			'popular_buscar' => '<li><b>Այցեքարտերի տպագրություն</b>',
			'popular_poner' => '<li><b><a href="https://erevanprint.com/aycekarteri-tpagrutyun-erevan/">Այցեքարտերի տպագրություն Երևանում</a></b>',
			'titulo' => 'Ամենաշատ որոնվող ծառայությունները',
			'sub' => 'Այցեքարտեր, սթիքերներ և պատճենահանում՝ Տիգրան Պետրոսյան 45/2, 07:00–00:00։ Ուղարկեք ֆայլը WhatsApp-ով՝ կասենք գինը։',
			'aria' => 'Ամենաշատ որոնվող ծառայությունները',
			'tarjetas' => [
				['Այցեքարտեր', 'Գինը կախված է քանակից, թղթից, մեկ կամ երկու կողմից, ավարտումից և ժամկետից։', '/aycekarteri-tpagrutyun-erevan/', 'Այցեքարտերի տպագրություն Երևանում'],
				['Սթիքերներ և պիտակներ', 'Ապրանքների և փաթեթավորման համար՝ նյութի, ձևի և քանակի ընտրությամբ։', '/sticker-label-printing-yerevan/', 'Սթիքերների և պիտակների տպագրություն Երևանում'],
				['Xerox և փաստաթղթեր', 'Փաստաթղթերի պատճենահանում և տպում Երևանում։', '/xerox-yerevan/', 'Xerox Երևանում՝ պատճենահանում և տպում'],
			],
		],
		'ru' => [
			'pegatinas' => '/ru/pechat-nakleek-etiketok-erevan/',
			'menu' => [['/ru/pechat-vizitok-erevan/', 'Визитки'], ['/ru/kseroks-erevan/', 'Ксерокс']],
			'popular_buscar' => '<li><b>Печать визиток</b>',
			'popular_poner' => '<li><b><a href="https://erevanprint.com/ru/pechat-vizitok-erevan/">Печать визиток в Ереване</a></b>',
			'titulo' => 'Самые востребованные услуги',
			'sub' => 'Визитки, наклейки и ксерокс: ул. Тиграна Петросяна 45/2, с 07:00 до 00:00. Отправьте файл в WhatsApp — скажем цену и срок.',
			'aria' => 'Самые востребованные услуги',
			'tarjetas' => [
				['Визитки', 'Цена зависит от тиража, бумаги, одной или двух сторон, отделки и срока.', '/ru/pechat-vizitok-erevan/', 'Печать визиток в Ереване: цена и сроки'],
				['Наклейки и этикетки', 'Для товаров и упаковки: подбор материала, формы и тиража.', '/ru/pechat-nakleek-etiketok-erevan/', 'Печать наклеек и этикеток в Ереване'],
				['Ксерокс и документы', 'Копии и печать документов в Ереване.', '/ru/kseroks-erevan/', 'Распечатать документы и ксерокс в Ереване'],
			],
		],
		'en' => [
			'pegatinas' => '/en/sticker-label-printing-yerevan/',
			'menu' => [['/en/business-card-printing-yerevan/', 'Business cards'], ['/en/xerox-copy-shop-yerevan/', 'Xerox']],
			'popular_buscar' => '<li><b>Business card printing</b>',
			'popular_poner' => '<li><b><a href="https://erevanprint.com/en/business-card-printing-yerevan/">Business card printing in Yerevan</a></b>',
			'titulo' => 'Most requested services',
			'sub' => 'Business cards, stickers and copies at 45/2 Tigran Petrosyan St, open 07:00–00:00. Send your file on WhatsApp and we’ll tell you the price.',
			'aria' => 'Most requested services',
			'tarjetas' => [
				['Business cards', 'The price depends on quantity, paper, one or two sides, finish and deadline.', '/en/business-card-printing-yerevan/', 'Business card printing in Yerevan'],
				['Stickers and labels', 'For products, packaging and gifts: paper, vinyl or transparent, round or custom shapes.', '/en/sticker-label-printing-yerevan/', 'Sticker and label printing in Yerevan'],
				['Xerox and documents', 'Copies and document printing in Yerevan.', '/en/xerox-copy-shop-yerevan/', 'Xerox and copy shop near you in Yerevan'],
			],
		],
	];
}

function lh_erevan_enlaces_filtrar($html) {
	if (!is_string($html) || strpos($html, 'ep-site-header') === false) return $html;
	$base = 'https://erevanprint.com';
	foreach (lh_erevan_enlaces_datos() as $l => $d) {
		$peg = preg_quote($base . $d['pegatinas'], '#');
		$extra = '';
		foreach ($d['menu'] as $m) $extra .= '<a href="' . esc_url($base . $m[0]) . '">' . esc_html($m[1]) . '</a>';
		$primero = preg_quote($base . $d['menu'][0][0], '#');
		// Cabecera y pie: después del enlace de pegatinas de los menús del sitio (solo dentro de <header class="ep-site-header"> y <footer class="ep-site-footer">)
		$html = preg_replace_callback('#<(header|footer) class="ep-site-(?:header|footer)".*?</\1>#s', function ($b) use ($peg, $primero, $extra) {
			return preg_replace('#(<a href="' . $peg . '">[^<]*</a>)(?!<a href="' . $primero . '")#', '$1' . $extra, $b[0]);
		}, $html);
	}
	// Portadas
	$path = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') . '/';
	$path = $path === '//' ? '/' : $path;
	$portadas = ['/' => 'hy', '/ru/' => 'ru', '/en/' => 'en'];
	if (isset($portadas[$path])) {
		$d = lh_erevan_enlaces_datos()[$portadas[$path]];
		if (strpos($html, $d['popular_poner']) === false) $html = preg_replace('#' . preg_quote($d['popular_buscar'], '#') . '#', $d['popular_poner'], $html, 1);
		if (strpos($html, 'id="mas-buscado"') === false) {
			$s = '<section class="section" id="mas-buscado" aria-label="' . esc_attr($d['aria']) . '"><div class="sectionHead"><div><h2 class="sectionTitle">' . esc_html($d['titulo']) . '</h2><p class="sectionSub">' . esc_html($d['sub']) . '</p></div></div><div class="services">';
			foreach ($d['tarjetas'] as $t) {
				$s .= '<div class="mini"><h3>' . esc_html($t[0]) . '</h3><p>' . esc_html($t[1]) . '</p><div class="row"><a class="btn" href="' . esc_url($base . $t[2]) . '">' . esc_html($t[3]) . ' →</a></div></div>';
			}
			$s .= '</div></section>' . "\n";
			$html = preg_replace('#<section class="section" id="servicios"#', $s . '$0', $html, 1);
		}
	}
	return $html;
}

add_action('template_redirect', function () {
	if (is_admin() || wp_doing_ajax() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST)) return;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	if ($host !== 'erevanprint.com') return;
	ob_start('lh_erevan_enlaces_filtrar');
}, 1);
