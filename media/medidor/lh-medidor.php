<?php
/**
 * Plugin Name: LevanteHUB · Medidor y burbuja de WhatsApp
 * Description: Cuenta las visitas sin cookies (igual en todas las webs de LevanteHUB) y muestra una burbuja de WhatsApp a los 30 s. Los editores conectados cuentan como tráfico interno.
 * Version: 1.0
 */
if (!defined('ABSPATH')) exit;
add_action('wp_footer', function () {
    if (is_admin()) return;
    $int = is_user_logged_in() ? ' data-int="1"' : '';
    echo '<script src="https://levantehub.es/m.js" defer' . $int . '></script>' . "\n";
}, 99);
