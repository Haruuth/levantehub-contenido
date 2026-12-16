<?php
/**
 * Plugin Name: LevanteHUB · Redirecciones viejas que ya no hacen falta
 * Description: Cuando una página vuelve a existir, su redirección vieja del complemento «Redirection» deja de aplicarse (no se borra nada: para deshacerlo, quita la línea de la lista o este archivo).
 * Version: 1.0 (16-dic-2026)
 */
if (!defined('ABSPATH')) exit;

function lh_redir_fuera_lista() {
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    $l = [
        // 16-dic (Tuerca, propuesta de Romu): la página de cumpleaños vuelve a existir en su dirección de siempre.
        'aluacatering.es' => ['/catering-cumpleanos-valencia/'],
    ];
    return $l[$host] ?? [];
}

add_filter('redirection_url_source', function ($url) {
    $path = '/' . trim((string) strtok((string) $url, '?'), '/') . '/';
    if (in_array($path, lh_redir_fuera_lista(), true)) return '/lh-sin-redireccion-' . md5($path) . '/';
    return $url;
}, 1);
