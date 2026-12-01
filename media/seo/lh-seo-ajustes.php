<?php
/**
 * Plugin Name: LevanteHUB · Ajustes de títulos y descripciones
 * Description: Títulos y descripciones de Google mejorados por LevanteHUB a partir de los datos de Search Console. Un mapa por web y página; para deshacer un cambio, borra su línea.
 * Version: 1.0 (1-dic-2026)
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
        ],
        'erevanprint.com' => [
            '/' => [
                't' => 'Տպարան Երևանում՝ այցեքարտեր, բուկլետներ, պիտակներ | Erevan Print',
                'd' => 'Տպագրություն Երևանում ընկերությունների և անհատների համար՝ այցեքարտեր, բուկլետներ, պիտակներ, գովազդային և մեծ ֆորմատի տպագրություն։ Գրեք մեզ WhatsApp-ով։',
            ],
            '/ru/' => [
                't' => 'Типография в Ереване: визитки, буклеты, наклейки | Erevan Print',
                'd' => 'Типография в Ереване для компаний и частных клиентов: визитки, буклеты, наклейки и этикетки, рекламная и широкоформатная печать. Напишите нам в WhatsApp.',
            ],
            '/en/' => [
                't' => 'Printing in Yerevan: business cards, booklets, stickers | Erevan Print',
                'd' => 'Print shop in Yerevan for companies and individuals: business cards, booklets, stickers and labels, advertising and large-format printing. Message us on WhatsApp.',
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
