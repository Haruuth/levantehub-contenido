<?php
/**
 * Plugin Name: LevanteHUB · Bloque de Navidad en catering para empresas (ALUA)
 * Description: Añade al final de /catering-para-empresas-en-valencia/ un bloque con el menú de Navidad (datos ya publicados por ALUA). Para quitarlo, borra este archivo.
 */
if (!defined('ABSPATH')) exit;
add_filter('the_content', function ($c) {
    if (!is_page('catering-para-empresas-en-valencia') || !in_the_loop() || !is_main_query()) return $c;
    $wa = 'https://wa.me/34653058456?text=' . rawurlencode('Hola, quiero el menú de Navidad para mi empresa');
    $b = '<section id="navidad-empresas" style="margin:40px auto;max-width:900px;padding:28px;border-radius:14px;background:#fbf3ee;border:2px solid #c8102e">'
       . '<h2 style="margin-top:0;color:#c8102e">Catering de Navidad para tu empresa</h2>'
       . '<p>¿Comida de Navidad en la oficina? Nuestro <strong>menú de Navidad a domicilio</strong> cuesta <strong>35 € por persona, con IVA y transporte incluidos</strong>, desde 4 personas: entrantes, un segundo a elegir por persona, guarniciones y postre.</p>'
       . '<p style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:0"><a href="/menu-navidad-a-domicilio-valencia/" style="padding:12px 20px;border-radius:999px;background:#c8102e;color:#fff;text-decoration:none;font-weight:700">Ver el menú de Navidad</a>'
       . '<a href="' . esc_url($wa) . '" style="padding:12px 20px;border-radius:999px;background:#25d366;color:#fff;text-decoration:none;font-weight:700">Pedir fecha por WhatsApp</a></p></section>';
    return $c . $b;
}, 20);
