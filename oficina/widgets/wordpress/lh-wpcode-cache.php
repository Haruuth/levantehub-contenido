<?php
/**
 * Plugin Name: LevanteHUB · Refrescar fragmentos de WPCode
 * Description: Cuando la oficina cambia un fragmento de WPCode con la cola (reemplazar), WPCode sigue sirviendo su copia guardada. Esto la vuelve a generar una vez por cada versión de abajo. No cambia ningún fragmento. Deshacer: borrar este archivo de mu-plugins.
 * Version: 1.0 (22-dic-2026: popup de Instagram de ALUA)
 */
if (!defined('ABSPATH')) exit;
add_action('init', function () {
    $v = '2026-12-22a';
    if (get_option('lh_wpcode_cache_v') === $v) return;
    if (!function_exists('wpcode')) return;
    $w = wpcode();
    if (!is_object($w) || !isset($w->cache) || !is_object($w->cache) || !method_exists($w->cache, 'cache_all_loaded_snippets')) return;
    $w->cache->cache_all_loaded_snippets();
    update_option('lh_wpcode_cache_v', $v, false);
    do_action('litespeed_purge_all');
}, 99);
