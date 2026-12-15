<?php
/**
 * Plugin Name: LevanteHUB · Siguiente paso (Clarity)
 * Description: Botones de reservar o llamar donde Microsoft Clarity ve que la gente toca sin efecto o no llega al botón. Copia el botón que ya existe en la propia página (mismo diseño) y solo añade; si algo no está, no hace nada. No toca plantilla, cabecera, pie ni menús. Deshacer: borrar este archivo de mu-plugins.
 * Version: 1.1 (16-dic-2026: botones bien alineados en el móvil) · La Pizca de Sal (carta y menú del día) y Charlie Brownie (carta), con OK del dueño en el panel de métricas.
 */
if (!defined('ABSPATH')) exit;

add_action('wp_footer', function () {
    if (is_admin()) return;
    $host = strtolower(preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST)));
    $path = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') . '/';
    $js = '';
    if ($host === 'lapizcadesal.es' && $path === '/menu-del-dia-valencia/') {
        // 29 de cada 100 tocaban sin efecto: «Consulta nuestra carta» no era un enlace y solo había un botón de llamar.
        $js = 'var e=document.querySelector(".lpzmd-live-empty");if(e&&e.innerHTML.indexOf("nuestra carta")>-1&&!e.querySelector("a")){e.innerHTML=e.innerHTML.replace("nuestra carta","<a href=\"/carta/\" style=\"color:inherit;text-decoration:underline;font-weight:700\">nuestra carta</a>");}'
             . 'var c=document.querySelector(".lpzmd-live-cta");if(c&&!document.getElementById("lh-sp-res")){var n=c.cloneNode(true);n.id="lh-sp-res";n.href="/reservar-mesa-restaurante-valencia/";n.textContent="Reservar mesa";n.style.margin="10px 5px 0";c.parentNode.insertBefore(n,c.nextSibling);var k=c.cloneNode(true);k.id="lh-sp-carta";k.href="/carta/";k.textContent="Ver la carta";k.style.margin="10px 5px 0";n.parentNode.insertBefore(k,n.nextSibling);}';
    }
    if ($host === 'lapizcadesal.es' && $path === '/carta/') {
        // Casi nadie pasa de la primera pantalla: el botón de reservar no estaba arriba.
        $js = 'var a=document.querySelector(".ct-hero__content .ct-actions");var r=document.getElementById("reservar");if(a&&r&&!document.getElementById("lh-sp-res")){var b=a.querySelector(".ct-btn");if(b){var n=b.cloneNode(true);n.id="lh-sp-res";n.className="ct-btn";n.href="#reservar";n.textContent="Reservar mesa";a.insertBefore(n,a.firstChild);}}';
    }
    if ($host === 'charliebrownie.es' && $path === '/carta/') {
        // 11 de cada 100 tocaban sin efecto en la carta y no había botón de reservar entre los platos.
        $js = 'var w=document.querySelector("#cb-principales .cb26-wrap");var g=document.querySelector("#cb-arroces .cb26-buttons")||document.querySelector(".cb26-buttons");if(w&&g&&!document.getElementById("lh-sp-res")){var n=g.cloneNode(true);n.id="lh-sp-res";n.style.marginTop="28px";n.style.justifyContent="center";var as=n.querySelectorAll("a");if(as.length){as[0].href="https://charliebrownie.es/#cute-reservar";as[0].removeAttribute("target");as[0].textContent="Reservar mesa";for(var i=1;i<as.length;i++)as[i].remove();var t=as[0].cloneNode(true);t.href="tel:+34961930329";t.textContent="Llamar 961 930 329";t.className=t.className.replace("cb26-btn--green","cb26-btn--outline");t.style.marginLeft="0";n.style.gap="12px";n.style.flexWrap="wrap";n.appendChild(t);w.appendChild(n);}}';
    }
    if ($js === '') return;
    echo '<script>(function(){function go(){try{' . $js . '}catch(x){}}if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",go);else go();})();</script>' . "\n";
}, 99);
