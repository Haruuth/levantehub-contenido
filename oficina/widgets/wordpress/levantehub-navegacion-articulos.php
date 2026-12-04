<?php
/**
 * Plugin Name: LevanteHUB · Navegación entre artículos
 * Description: «Artículo anterior / siguiente» en tarjetas con foto, colores de cada web y el idioma de la página.
 */
function lhpn_lang(){
  $l=function_exists('pll_current_language')?pll_current_language('slug'):substr(get_locale(),0,2);
  $T=['es'=>['Artículo anterior','Siguiente artículo','Más artículos'],'en'=>['Previous article','Next article','More articles'],'ru'=>['Предыдущая статья','Следующая статья','Ещё статьи'],'hy'=>['Նախորդ հոդվածը','Հաջորդ հոդվածը','Այլ հոդվածներ']];
  return $T[$l]??$T['es'];
}
function lhpn_img($p){
  if(!$p)return '';
  $id=get_post_thumbnail_id($p);
  if($id)return wp_get_attachment_image($id,'medium',false,['class'=>'lhpn-img','loading'=>'lazy','alt'=>'']);
  if(preg_match('/<img[^>]+src="([^"]+)"/i',$p->post_content,$m))return '<img class="lhpn-img" loading="lazy" alt="" src="'.esc_url($m[1]).'">';
  return '';
}
function lhpn_card($p,$label,$dir){
  if(!$p)return '';
  $img=lhpn_img($p);
  $arrow=$dir==='prev'?'←':'→';
  return '<span class="lhpn-card lhpn-'.$dir.'">'.($img?'<span class="lhpn-thumb">'.$img.'</span>':'').'<span class="lhpn-txt"><span class="lhpn-lbl">'.($dir==='prev'?$arrow.' ':'').esc_html($label).($dir==='next'?' '.$arrow:'').'</span><span class="lhpn-title">%title</span></span></span>';
}
add_filter('astra_single_post_navigation',function($a){
  if(!is_singular('post'))return $a;
  $t=lhpn_lang();
  $a['prev_text']=lhpn_card(get_previous_post(),$t[0],'prev');
  $a['next_text']=lhpn_card(get_next_post(),$t[1],'next');
  return $a;
},99);
add_action('wp_head',function(){
  if(!is_singular('post'))return;
  $host=preg_replace('/^www\./','',parse_url(home_url(),PHP_URL_HOST));
  $P=[ /* fondo, tarjeta, título, acento, texto suave, fuente títulos */
    'charliebrownie.es'=>['#fffaf2','#ffffff','#10291d','#c3a77c','#5d6b62',"'League Spartan',sans-serif"],
  ];
  $p=$P[$host]??['transparent','#ffffff','var(--ast-global-color-2,#111)','var(--ast-global-color-0,#0a66c2)','var(--ast-global-color-3,#555)','inherit'];
  echo '<style id="lh-postnav">
.single-post{--lhpn-bg:'.$p[0].';--lhpn-card:'.$p[1].';--lhpn-ink:'.$p[2].';--lhpn-acc:'.$p[3].';--lhpn-soft:'.$p[4].';--lhpn-font:'.$p[5].'}
'.($p[0]!=='transparent'?'.single-post .site-content,.single-post #primary,.single-post .ast-container{background:var(--lhpn-bg)}':'').'
.single-post .post-navigation{max-width:1160px;margin:0 auto!important;padding:40px 24px 72px!important;border:0!important;background:var(--lhpn-bg)}
.single-post .post-navigation .nav-links{display:grid!important;grid-template-columns:1fr 1fr;gap:20px;border:0!important;padding:0!important;margin:0!important}
.single-post .post-navigation .nav-previous,.single-post .post-navigation .nav-next{width:auto!important;max-width:none!important;padding:0!important;margin:0!important;border:0!important;text-align:left!important}
.single-post .post-navigation .nav-next{grid-column:2}
.single-post .post-navigation .nav-links>div:only-child{grid-column:1/-1}
.single-post .post-navigation .nav-previous:after,.single-post .post-navigation .nav-next:before{display:none!important}
.single-post .post-navigation a{display:block;height:100%;text-decoration:none!important;padding:0!important}
.lhpn-card{display:flex;align-items:stretch;height:100%;min-height:128px;background:var(--lhpn-card);border:1px solid rgba(0,0,0,.08);box-shadow:0 10px 30px rgba(0,0,0,.06);overflow:hidden;transition:transform .25s,box-shadow .25s,border-color .25s}
.post-navigation a:hover .lhpn-card{transform:translateY(-3px);box-shadow:0 18px 40px rgba(0,0,0,.12);border-color:var(--lhpn-acc)}
.lhpn-next{flex-direction:row-reverse;text-align:right}
.lhpn-thumb{flex:0 0 160px;position:relative;overflow:hidden;background:var(--lhpn-ink)}
.lhpn-thumb img.lhpn-img{position:absolute;inset:0;width:100%!important;height:100%!important;object-fit:cover;max-width:none!important;transition:transform .4s}
.post-navigation a:hover .lhpn-thumb img{transform:scale(1.06)}
.lhpn-txt{display:flex;flex-direction:column;justify-content:center;gap:8px;padding:20px 24px;flex:1}
.lhpn-lbl{font-weight:800;font-size:11px;line-height:1.4;letter-spacing:.18em;text-transform:uppercase;color:var(--lhpn-acc)}
.lhpn-title{font-family:var(--lhpn-font);font-weight:800;font-size:20px;line-height:1.25;color:var(--lhpn-ink);text-transform:none}
@media(max-width:767px){.single-post .post-navigation{padding:40px 17px 56px!important}.single-post .post-navigation .nav-links{grid-template-columns:1fr}.single-post .post-navigation .nav-next{grid-column:1}.lhpn-thumb{flex-basis:96px}.lhpn-title{font-size:16px}.lhpn-txt{padding:16px 18px}}
</style>'."\n";
},99);
