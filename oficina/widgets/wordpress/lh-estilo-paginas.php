<?php
/**
 * Plugin Name: LevanteHUB · Estilo de páginas nuevas y legales
 * Description: Ajustes de estilo, solo con CSS y página por página, para que las páginas nuevas y las legales sigan el diseño de cada web (contraste, fondos y tipografía). No toca la plantilla, el contenido ni Elementor. Revisión del 6-dic-2026.
 * Version: 1.4 (22-dic-2026: cabecera de ALUA con logo a la izquierda y menú a la derecha)
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
	if (is_admin()) return;
	$host = preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST));
	$css = [
'fachadaslevante.es' => '
/* Aviso legal, cookies y privacidad: el texto era claro sobre fondo claro */
body.page-id-1591 .fl26 article.fl-content.fl-wrap,body.page-id-1607 .fl26 article.fl-content.fl-wrap,body.page-id-1599 .fl26 article.fl-content.fl-wrap{background:transparent!important;max-width:980px!important;width:100%!important;margin:0 auto!important;box-sizing:border-box;padding:clamp(40px,6vw,88px) 22px clamp(56px,7vw,100px)!important}
.page-id-1591 .fl-content h1,.page-id-1607 .fl-content h1,.page-id-1599 .fl-content h1{color:#fff!important;font-size:clamp(40px,5.5vw,68px)!important;line-height:1.02!important;margin:0 0 30px!important}
.page-id-1591 .fl-content h2,.page-id-1607 .fl-content h2,.page-id-1599 .fl-content h2{color:#fff!important;font-size:clamp(22px,2.4vw,30px)!important;line-height:1.2!important;margin:44px 0 14px!important;padding-top:30px;border-top:1px solid rgba(255,255,255,.09)}
.page-id-1591 .fl-content h3,.page-id-1607 .fl-content h3,.page-id-1599 .fl-content h3{color:#ff8a3d!important;font-size:18px!important;margin:24px 0 8px!important}
.page-id-1591 .fl-content p,.page-id-1591 .fl-content li,.page-id-1607 .fl-content p,.page-id-1607 .fl-content li,.page-id-1599 .fl-content p,.page-id-1599 .fl-content li{color:#c9d3cd!important;font-size:16px!important;line-height:1.75!important}
.page-id-1591 .fl-content strong,.page-id-1607 .fl-content strong,.page-id-1599 .fl-content strong{color:#fff}
.page-id-1591 .fl-content a,.page-id-1607 .fl-content a,.page-id-1599 .fl-content a{color:#ff8a3d!important}
/* Guía trabajos verticales o andamios: texto oscuro sobre fondo oscuro */
.postid-1994 .fl-content>p,.postid-1994 .fl-content>ul li,.postid-1994 .fl-content>ol li,.postid-1994 p.fl-lead{color:#c9d3cd!important}
.postid-1994 .fl-content>h2,.postid-1994 .fl-content>h3{color:#fff!important}
.postid-1994 .fl-content>p a{color:#ff8a3d!important}
/* Página de guías: títulos de la lista casi invisibles */
.page-id-1993 .fl-posts a{color:#fff!important;text-decoration:none}
.page-id-1993 .fl-posts a:hover{color:#ff8a3d!important}
.page-id-1993 .fl-posts time,.page-id-1993 .fl-posts .wp-block-latest-posts__post-date,.page-id-1993 .fl-posts .wp-block-latest-posts__post-excerpt{color:#9aa5a0!important}
',
'unicovalencia.com' => '
/* Fondo oscuro de la web en vez de márgenes blancos */
body.postid-19898,body.page-id-19895,body.page-id-20024,body.page-id-20025{background:#080909!important}
.postid-19898 #page,.postid-19898 .site-content,.postid-19898 .ast-container,.page-id-19895 #page,.page-id-19895 .site-content,.page-id-19895 .ast-container,.page-id-20024 #page,.page-id-20024 .site-content,.page-id-20024 .ast-container,.page-id-20025 #page,.page-id-20025 .site-content,.page-id-20025 .ast-container{background:#080909!important}
.page-id-20024 .site-content,.page-id-20025 .site-content{padding:clamp(28px,5vw,64px) 0!important}
',
'erevanprint.com' => '
/* Año Nuevo: sin franja blanca al final */
body.page-id-705,body.page-id-706,body.page-id-707{background:#0b1224!important}
.page-id-705 #page,.page-id-706 #page,.page-id-707 #page,.page-id-705 .site-content,.page-id-706 .site-content,.page-id-707 .site-content{background:#0b1224!important}
/* Páginas legales: tarjeta centrada y más ancha, como el resto de la web */
.ep-policy{max-width:1100px!important;margin-left:auto!important;margin-right:auto!important}
',
'aluacatering.es' => '
/* LevanteHUB 22-dic: cabecera con el logo a la izquierda y el menú a la derecha, mismo margen a cada lado */
@media (max-width:1024px){
.elementor-2454>.elementor-section{padding-top:10px!important;padding-bottom:10px!important}
.elementor-2454>.elementor-section>.elementor-container{display:flex!important;flex-wrap:nowrap!important;align-items:center!important;justify-content:space-between!important;padding:0 18px!important;box-sizing:border-box!important}
.elementor-2454 .elementor-element-a861862{flex:0 0 auto!important;width:auto!important}
.elementor-2454 .elementor-element-474e5a0{flex:1 1 auto!important;width:auto!important;min-width:0!important}
.elementor-2454 .elementor-element-a861862>.elementor-widget-wrap,.elementor-2454 .elementor-element-474e5a0>.elementor-widget-wrap{padding:0!important}
.elementor-2454 .elementor-element-e9e3854{margin:0!important;width:auto!important}
.elementor-2454 .elementor-element-e9e3854 .hfe-site-logo-set,.elementor-2454 .elementor-element-e9e3854 .hfe-site-logo-container{text-align:left!important;justify-content:flex-start!important;padding:0!important;margin:0!important}
.elementor-2454 .elementor-element-e9e3854 .hfe-site-logo-img{margin:0 0 0 -18px!important;width:150px!important;max-width:150px!important;height:auto!important}
.elementor-2454 .elementor-element-a6ed74d{margin:0!important;width:100%!important}
.elementor-2454 .elementor-element-a6ed74d .hfe-nav-menu__toggle{margin-left:auto!important;margin-right:-8px!important}
}
/* Aviso legal, cookies y privacidad con el estilo cálido de ALUA */
body.page-id-2607,body.page-id-2599,body.page-id-3{background:linear-gradient(180deg,#fbf2e6 0%,#f5e5cf 100%) fixed!important}
.page-id-2607 .site-content,.page-id-2599 .site-content,.page-id-3 .site-content,.page-id-2607 .ast-container,.page-id-2599 .ast-container,.page-id-3 .ast-container{background:transparent!important}
.page-id-2607 .legal-page,.page-id-2599 .legal-page,.page-id-3 .legal-page{max-width:940px;margin:clamp(28px,5vw,64px) auto clamp(48px,7vw,96px);background:#fffaf3;border:1px solid rgba(120,90,60,.12);border-radius:28px;box-shadow:0 24px 70px rgba(70,45,20,.10);padding:clamp(28px,5vw,64px);font-family:Roboto,sans-serif}
.page-id-2607 .legal-page:before,.page-id-2599 .legal-page:before,.page-id-3 .legal-page:before{content:"ALUA Catering · Información legal";display:block;font:700 12px/1 Poppins,sans-serif;letter-spacing:.12em;text-transform:uppercase;color:#b2733d;margin-bottom:16px}
.page-id-2607 .legal-page h1,.page-id-2599 .legal-page h1,.page-id-3 .legal-page h1{font:700 clamp(34px,4.4vw,50px)/1.08 Poppins,sans-serif!important;color:#211812!important;margin:0 0 22px!important;letter-spacing:-.01em}
.page-id-2607 .legal-page h2,.page-id-2599 .legal-page h2,.page-id-3 .legal-page h2{font:600 clamp(19px,2vw,23px)/1.3 Poppins,sans-serif!important;color:#211812!important;margin:34px 0 12px!important;padding-top:26px;border-top:1px solid rgba(33,24,18,.10)}
.page-id-2607 .legal-page h3,.page-id-2599 .legal-page h3,.page-id-3 .legal-page h3{font:600 17px/1.35 Poppins,sans-serif!important;color:#3d2c20!important;margin:20px 0 8px!important}
.page-id-2607 .legal-page p,.page-id-2607 .legal-page li,.page-id-2599 .legal-page p,.page-id-2599 .legal-page li,.page-id-3 .legal-page p,.page-id-3 .legal-page li{font-size:16px!important;line-height:1.75!important;color:#5b4a3d!important}
.page-id-2607 .legal-page strong,.page-id-2599 .legal-page strong,.page-id-3 .legal-page strong{color:#211812}
.page-id-2607 .legal-page a,.page-id-2599 .legal-page a,.page-id-3 .legal-page a{color:#4d7a3e!important}
/* Pide tu presupuesto: sin título repetido, fondo cálido de ALUA */
body.page-id-2915{background:linear-gradient(180deg,#fbf2e6 0%,#f5e5cf 100%) fixed!important}
.page-id-2915 .site-content,.page-id-2915 .ast-container,.page-id-2915 article.page{background:transparent!important}
.page-id-2915 .entry-header{display:none!important}
.page-id-2915 .entry-content{padding:clamp(28px,5vw,64px) 0 clamp(48px,7vw,96px)!important}
',
'charliebrownie.es' => '
/* Cookies y privacidad con el mismo estilo que el aviso legal */
#cb-cookies-page,#cb-privacidad{background:#fffaf2!important;color:#263f37!important;font-family:"DM Sans",sans-serif!important;padding:0 18px 72px!important;overflow:hidden}
#cb-cookies-page .cb-legal-header,#cb-privacidad .cb-heading{position:relative;width:100vw;margin:0 0 44px calc(50% - 50vw)!important;background:#194639!important;border:0!important;border-radius:0 0 38px 38px;padding:85px 20px 76px!important;text-align:center}
#cb-cookies-page .cb-legal-label{color:#f3dad5!important;font:900 12px/1 "DM Sans",sans-serif!important;letter-spacing:.14em}
#cb-cookies-page h1,#cb-privacidad h1{color:#fff!important;font:900 clamp(38px,6vw,69px)/1.05 Nunito,sans-serif!important;margin:10px 0 14px!important}
#cb-cookies-page .cb-legal-date,#cb-privacidad .cb-date{color:rgba(255,255,255,.78)!important;display:inline-block;border:1px solid rgba(255,255,255,.25);border-radius:999px;padding:6px 14px;font-size:12px!important}
#cb-cookies-page h2,#cb-privacidad h2{color:#194639!important;font:900 clamp(21px,2.2vw,27px)/1.25 Nunito,sans-serif!important}
#cb-cookies-page section{background:#fff7f5;border-radius:24px;padding:32px 36px;margin:0 0 22px!important}
#cb-cookies-page p,#cb-cookies-page li,#cb-privacidad p,#cb-privacidad li{font-size:15px!important;line-height:1.7!important;color:#263f37!important}
#cb-cookies-page a,#cb-privacidad a{color:#194639!important}
#cb-privacidad .cb-details,#cb-cookies-page .cb-cookie-record{background:#fff7f5!important;border-color:#f0dcd6!important;border-radius:18px!important}
#cb-cookies-page .cb-legal-inner,#cb-privacidad .cb-inner{max-width:980px!important;margin:0 auto!important}
@media(max-width:640px){#cb-cookies-page section{padding:24px 20px}}
',
'lapizcadesal.es' => '
/* Menú del día: bloque oscuro a todo el ancho, como el resto de la web */
body.page-id-784,.page-id-784 .site-content,.page-id-784 .ast-container,.page-id-784 article.page{background:#0d0c0a!important}
.page-id-784 .ast-container{max-width:100%!important;padding:0!important}
.page-id-784 .entry-header{display:none!important}
.page-id-784 .lpzmd-live{width:100vw;margin-left:calc(50% - 50vw)!important;min-height:62vh;display:flex;align-items:center;padding:clamp(56px,8vw,110px) 18px!important;box-sizing:border-box}
.page-id-784 .lpzmd-live-shell{width:100%}
',
	];
	if (!empty($css[$host])) echo '<style id="lh-estilo-paginas">' . $css[$host] . '</style>';
}, 99);
