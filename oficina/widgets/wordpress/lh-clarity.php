<?php
/**
 * Plugin Name: LevanteHUB · Microsoft Clarity
 * Description: Mapas de calor y grabaciones anónimas de Microsoft Clarity (gratis) para la Oficina LevanteHUB. Un proyecto por web; no se carga para los administradores conectados.
 * Version: 1.3 (8-dic-2026) · no cuenta al equipo: navegadores marcados con ?interno=1 (y agentes) quedan fuera de Clarity y de Google Analytics
 */
if (!defined('ABSPATH')) exit;

// Tráfico interno (Harut, su equipo y los agentes): ?interno=1 marca el navegador para siempre (?interno=0 lo quita).
// Con la marca no se carga Clarity y Google Analytics no envía nada. ?lh_next= encadena las webs para marcarlas todas de una vez.
add_action('wp_head', function () {
    $ga = '';
    $o = get_option('googlesitekit_analytics-4_settings');
    if (is_array($o) && !empty($o['measurementID'])) $ga = (string) $o['measurementID'];
    echo '<script data-no-optimize="1" data-no-defer="1" data-cfasync="false">' . "(function(){try{var p=new URLSearchParams(location.search),m=p.get('interno'),L=localStorage;if(m==='1')L.setItem('lh_interno','1');if(m==='0')L.removeItem('lh_interno');var n=navigator,i=L.getItem('lh_interno')==='1'||n.webdriver===true||/HeadlessChrome|Playwright|Puppeteer|Lighthouse|Claude|Anthropic/i.test(n.userAgent);window.lhInterno=i;var g=p.get('lh_next');if(m&&g&&/^https:\\/\\/(www\\.)?(levantehub\\.es|toby\\.am|fachadaslevante\\.es|unicovalencia\\.com|aluacatering\\.es|erevanprint\\.com|lapizcadesal\\.es|charliebrownie\\.es)\\//.test(g))location.replace(g)}catch(e){}})();" . ($ga ? 'if(window.lhInterno){window["ga-disable-' . esc_js($ga) . '"]=true;}' : '') . '</script>' . "\n";
}, 0);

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
    echo '<script>window.lhInterno||(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script","' . esc_js($ids[$host]) . '");</script>' . "\n";
}, 5);
