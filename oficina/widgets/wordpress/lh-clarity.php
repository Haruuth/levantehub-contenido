<?php
/**
 * Plugin Name: LevanteHUB · Microsoft Clarity
 * Description: Mapas de calor y grabaciones anónimas de Microsoft Clarity (gratis) para la Oficina LevanteHUB. Un proyecto por web; no se carga para los administradores conectados.
 * Version: 1.1 (7-dic-2026)
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    if (is_user_logged_in() && current_user_can('edit_posts')) return; // no grabar al equipo
    $host = strtolower(preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? ''));
    $ids = [
        'fachadaslevante.es' => 'zpeol6gobf',
        'unicovalencia.com'  => 'zpeoqs27qj',
        'aluacatering.es'    => 'zpeowdctvw',
        'erevanprint.com'    => 'zpep202sy2',
        'lapizcadesal.es'    => 'zpezprjixn', // solo lectura y seguimiento (aprobado por el dueño, 7-dic-2026)
        'charliebrownie.es'  => 'zpezvdy29p', // solo lectura y seguimiento (aprobado por el dueño, 7-dic-2026)
    ];
    if (empty($ids[$host])) return;
    echo '<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script","' . esc_js($ids[$host]) . '");</script>' . "\n";
}, 5);
