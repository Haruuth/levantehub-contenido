<?php
/**
 * Plugin Name: LevanteHUB · Ajustes de títulos y descripciones
 * Description: Títulos y descripciones de Google mejorados por LevanteHUB a partir de los datos de Search Console. Un mapa por web y página; para deshacer un cambio, borra su línea.
 * Version: 1.5 (7-dic-2026)
 */
if (!defined('ABSPATH')) exit;

function lh_seo_ajuste() {
    static $r = null;
    if ($r !== null) return $r;
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $mapa = [
        'fachadaslevante.es' => [
            '/' => ['t' => 'Fachadas en Valencia: rehabilitación, pintura y trabajos verticales'],
        ],
        'aluacatering.es' => [
            '/comida-casera-para-llevar-en-valencia/' => [
                't' => 'Comida casera para llevar y a domicilio en Valencia | ALUA',
                'd' => 'Comida casera para llevar y a domicilio en Valencia: menú del día para oficinas, casa y equipos, sin depender del delivery. Pide hoy por WhatsApp con ALUA Catering.',
            ],
            '/menu-navidad-a-domicilio-valencia/' => [
                't' => 'Menú de Navidad 2026 a domicilio en Valencia por 35 €/persona',
            ],
            '/catering-a-domicilio-en-valencia/' => [
                't' => 'Catering a domicilio en Valencia: menús, montaje y camareros | ALUA',
                'd' => 'Catering a domicilio en Valencia para cumpleaños, empresas y celebraciones: menús a medida, montaje y camareros. Pide presupuesto por WhatsApp.',
            ],
        ],
        'charliebrownie.es' => [
            '/carta/' => [
                'd' => 'Carta de Charlie Brownie en Valencia: entrantes para compartir, sándwich de pastrami casero, carnes, pescados, postres y arroces por encargo (24 h antes).',
            ],
        ],
        'lapizcadesal.es' => [
            '/arroces-valencia-centro/' => [
                't' => 'Arroces en Valencia centro desde 16 €: paella y Senyoret | La Pizca de Sal',
            ],
            '/comidas-y-cenas-de-empresa/' => [
                't' => 'Cenas y comidas de empresa de Navidad en Valencia | La Pizca de Sal',
                'd' => 'Menú de empresa para Navidad junto a las Torres de Quart: desde 42 € por persona, o 52 € con bebida incluida. Consulta disponibilidad para vuestra fecha.',
            ],
            '/' => [
                't' => 'Restaurante en Valencia centro junto a las Torres de Quart | La Pizca de Sal',
                'd' => 'Restaurante en Valencia centro, junto a las Torres de Quart: arroces, cocina mediterránea, menú del día y terraza en Ciutat Vella. Reserva tu mesa online.',
            ],
        ],
        'erevanprint.com' => [
            '/' => [
                't' => 'Տպարան Երևանում՝ այցեքարտեր, բուկլետներ, պիտակներ | Erevan Print',
                'd' => 'Տպագրություն Երևանում ընկերությունների և անհատների համար՝ այցեքարտեր, բուկլետներ, պիտակներ, գովազդային և մեծ ֆորմատի տպագրություն։ Գրեք մեզ WhatsApp-ով։',
            ],
            '/ru/' => [
                't' => 'Типография в Ереване: визитки, буклеты, наклейки | Erevan Print',
                'd' => 'Типография в Ереване, ул. Тиграна Петросяна 45/2, с 07:00 до 00:00: визитки, буклеты, наклейки, этикетки и широкоформатная печать. Пишите в WhatsApp.',
            ],
            '/en/' => [
                't' => 'Printing in Yerevan: cards, booklets, stickers | Erevan Print',
                'd' => 'Print shop in Yerevan at 45/2 Tigran Petrosyan St, open 07:00–00:00: business cards, booklets, stickers, labels and large-format printing. Message us on WhatsApp.',
            ],
        ],
    ];
    $r = $mapa[$host][$path] ?? false;
    return $r;
}

foreach (['pre_get_document_title', 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title'] as $f) {
    add_filter($f, function ($v) { $a = lh_seo_ajuste(); return ($a && !empty($a['t'])) ? $a['t'] : $v; }, 999);
}
foreach (['wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description'] as $f) {
    add_filter($f, function ($v) { $a = lh_seo_ajuste(); return ($a && !empty($a['d'])) ? $a['d'] : $v; }, 999);
}

// Charlie Brownie (aprobado por el dueño, 7-dic-2026): las páginas vacías de categoría y de autor, fuera de Google.
add_filter('wpseo_robots', function ($v) {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    if ($host === 'charliebrownie.es' && (is_category() || is_author())) return 'noindex, follow';
    return $v;
}, 999);
function lh_seo_charlie_noindex() {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    return $host === 'charliebrownie.es' && (is_category() || is_author());
}
add_filter('wpseo_robots_array', function ($r) {
    if (!lh_seo_charlie_noindex()) return $r;
    $r['index'] = 'noindex'; $r['follow'] = 'follow';
    return $r;
}, 999);
add_filter('wp_robots', function ($r) {
    if (!lh_seo_charlie_noindex()) return $r;
    unset($r['index']); $r['noindex'] = true; $r['follow'] = true;
    return $r;
}, 999);
