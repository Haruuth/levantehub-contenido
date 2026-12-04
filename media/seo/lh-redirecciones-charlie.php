<?php
/**
 * Plugin Name: LevanteHUB · Redirecciones de Charlie Brownie
 * Description: Lleva a la portada dos direcciones antiguas que Google sigue enseñando y hoy dan «página no encontrada» (revisión del 4-dic-2026). Instalar en wp-content/mu-plugins/.
 */
if (!defined('ABSPATH')) exit;
add_action('template_redirect', function () {
    if (!is_404()) return;
    $ruta = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    $viejas = ['restaurante-en-extramurs-valencia-2', 'charlie-brownie'];
    if (in_array($ruta, $viejas, true)) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
});
