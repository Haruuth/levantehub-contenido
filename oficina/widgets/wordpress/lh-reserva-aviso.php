<?php
/**
 * Plugin Name: LevanteHUB · Aviso visible en las reservas
 * Description: En el formulario de reservas por WhatsApp ([wa_reservas]), cuando falta un dato el aviso «Falta: …» se ve grande y la pantalla baja hasta él. Clarity (16-dic-2026): 12 de cada 100 visitas de /reserva-unico/?modo=evento pulsaban varias veces seguidas porque el aviso salía pequeño debajo del botón.
 * Version: 1.1 (16-dic-2026). 1.1: en unicovalencia.com no se ofrece «Despedida» en «¿Qué celebráis?» (el dueño: ÚNICO no hace despedidas).
 */
if (!defined('ABSPATH')) exit;

add_action('wp_footer', function () {
    if (!is_singular()) return;
    $p = get_post();
    if (!$p || strpos((string) $p->post_content, '[wa_reservas') === false) return;
    echo '<style>.ur-err:not(:empty){display:block;margin:.7rem 0 0;padding:.75rem 1rem;border-radius:10px;background:#b3261e;color:#fff!important;font-weight:700;font-size:1rem;line-height:1.35;text-align:center}</style>' . "\n";
    echo '<script>(function(){var last="";new MutationObserver(function(){var e=document.getElementById("ur-err");var t=e?e.textContent.trim():"";if(t&&t!==last){last=t;try{e.scrollIntoView({behavior:"smooth",block:"center"});}catch(x){}}if(!t)last="";}).observe(document.body,{childList:true,subtree:true,characterData:true});})();</script>' . "\n";
    // 1.1 (16-dic-2026): ÚNICO no hace despedidas (decisión del dueño): se oculta esa opción del formulario.
    if (stripos((string) parse_url(home_url(), PHP_URL_HOST), 'unicovalencia.com') !== false) {
        echo '<style>.ur-chip[data-motivo="Despedida"]{display:none!important}</style>' . "\n";
    }
}, 99);
