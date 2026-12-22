<?php
/**
 * Plugin Name: LevanteHUB · Pie «Desarrollado por» en el idioma de la página
 * Description: Traduce el pie de LevanteHUB (mu-plugin levantehub-credito.php) al idioma de cada página según el atributo lang del <html>: armenio, ruso o inglés. En español no cambia nada. Se hace en el servidor, así Google y los visitantes lo ven ya traducido. Para deshacer, borra este archivo de mu-plugins.
 * Version: 1.0 (22-dic-2026: orden del dueño, erevanprint.com salía en español)
 */
if (!defined('ABSPATH')) exit;

add_action('template_redirect', function () {
	if (is_admin() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST) || is_feed()) return;
	ob_start('lh_credito_idioma_traducir');
}, 1);

function lh_credito_idioma_traducir($html) {
	if (!is_string($html) || strpos($html, 'levantehub-credito') === false) return $html;
	if (!preg_match('/<html[^>]*\blang="([a-zA-Z]{2})/', $html, $m)) return $html;
	$l = strtolower($m[1]);
	$t = [
		'hy' => ['Մշակվել է՝', 'Վեբ դիզայն և տեղային SEO · Վալենսիա, Իսպանիա', 'Ստանալ գնառաջարկ', 'Անվճար կայքի ստուգում'],
		'ru' => ['Разработано', 'Веб-дизайн и локальное SEO · Валенсия, Испания', 'Запросить цену', 'Бесплатная проверка сайта'],
		'en' => ['Developed by', 'Web design and local SEO · Valencia, Spain', 'Get a quote', 'Free website check'],
	];
	if (empty($t[$l])) return $html;
	$i = strpos($html, '<div class="levantehub-credito"');
	if ($i === false) return $html;
	$j = strpos($html, '</div>', strpos($html, 'Consulta tu web gratis', $i) ?: $i);
	if ($j === false) return $html;
	$bloque = substr($html, $i, $j - $i);
	$nuevo = str_replace(
		['Desarrollado por <a', '>Diseño web y SEO en Valencia<', '>Pide presupuesto<', '>Consulta tu web gratis<'],
		[$t[$l][0] . ' <a', '>' . $t[$l][1] . '<', '>' . $t[$l][2] . '<', '>' . $t[$l][3] . '<'],
		$bloque
	);
	return substr($html, 0, $i) . $nuevo . substr($html, $j);
}
