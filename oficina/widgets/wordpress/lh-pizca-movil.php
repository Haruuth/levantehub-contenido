<?php
/**
 * Plugin Name: LevanteHUB · La Pizca en el móvil (fotos nítidas)
 * Description: Solo en lapizcadesal.es y solo en el móvil (hasta 767 px): las fotos de arriba de Menú La Pizca, Carta de vinos, Arroces, Comidas y cenas de empresa y Reservas dejan de estirarse a toda la pantalla (se veían ampliadas y pixeladas) y se muestran enteras, a su proporción y nítidas, con el texto debajo; el Menú del día deja el espacio de la cabecera arriba para que no se corte. En ordenador y tableta no cambia nada. No toca plantilla, cabecera, pie ni menús. Deshacer: borrar este archivo de mu-plugins.
 * Version: 1.0 (20-dic-2026, orden del dueño en el chat: fotos del móvil horribles y menú del día pegado arriba)
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    if (is_admin()) return;
    $host = strtolower(preg_replace('/^www\./', '', (string) parse_url(home_url(), PHP_URL_HOST)));
    if ($host !== 'lapizcadesal.es') return;
    $path = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') . '/';
    $paginas = ['/menu-la-pizca-de-sal/', '/carta-de-vinos/', '/arroces-valencia-centro/', '/comidas-y-cenas-de-empresa/', '/reservar-mesa-restaurante-valencia/', '/menu-del-dia-valencia/'];
    if (!in_array($path, $paginas, true)) return;
    ?>
<style id="lh-pizca-movil">
@media (max-width:767px){
  /* La foto se ve entera, a su proporción y nítida; el texto va debajo. --lh-off = lo que tapa la cabecera fija (lo calcula el script) */
  .menu-hero,.vino-hero,.ar-hero,.emp-hero{min-height:0!important;display:block!important;padding-top:var(--lh-off,0px)!important}
  .menu-hero__media,.vino-hero__media,.ar-hero__media,.emp-hero__media{position:relative!important;inset:auto!important;width:100%!important;aspect-ratio:3/2;overflow:hidden}
  .menu-hero__media img,.vino-hero__media img,.ar-hero__media img,.emp-hero__media img{width:100%!important;height:100%!important;object-fit:cover!important;transform:none!important}
  .menu-hero__shade,.vino-hero__shade,.ar-hero__shade,.emp-hero__shade{display:none!important}
  .menu-hero__content,.vino-hero__content,.ar-hero__content,.emp-hero__content{padding:30px 0 56px!important}
  /* Reservas: la foto era un fondo estirado a 780 px de alto */
  .lpz-book__hero{min-height:0!important;background:linear-gradient(180deg,rgba(13,13,11,0) 0,rgba(13,13,11,0) calc(var(--lh-off,0px) + 44vw),#0d0d0b calc(var(--lh-off,0px) + 52vw)),url('https://lapizcadesal.es/wp-content/uploads/2026/03/fondo-menus-2-1.png') center var(--lh-off,0px)/100% auto no-repeat,#0d0d0b!important}
  .lpz-book__hero-grid{padding-top:calc(var(--lh-off,0px) + 52vw + 22px)!important;padding-bottom:56px!important}
  /* Menú del día: el recuadro no queda debajo de la cabecera */
  body.page-id-784 .lpzmd-live,body .lpzmd-live.lpzmd-live{padding-top:calc(56px + var(--lh-off,0px))!important}
}
</style>
<script>(function(){function f(){var h=document.querySelector('.lpz-h');var e=document.querySelector('.menu-hero,.vino-hero,.ar-hero,.emp-hero,.lpz-book__hero,.lpzmd-live');if(!h||!e)return;if(window.innerWidth>767||getComputedStyle(h).position!=='fixed'){e.style.removeProperty('--lh-off');return;}
var y=window.scrollY||0,hb=h.getBoundingClientRect().bottom,t=e.getBoundingClientRect().top+y,gap=0;
if(e.classList.contains('lpzmd-live')){var p=e.querySelector('.lpzmd-live-paper');var off=parseFloat(getComputedStyle(e).getPropertyValue('--lh-off'))||0;t=(p?p.getBoundingClientRect().top+y-off:t+56)-0;gap=24;}
e.style.setProperty('--lh-off',Math.max(0,Math.round(hb+gap-t))+'px');}
document.addEventListener('DOMContentLoaded',f);window.addEventListener('load',f);window.addEventListener('resize',f);})();</script>
<?php
}, 99);
