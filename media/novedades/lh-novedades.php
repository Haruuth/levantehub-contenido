<?php
/**
 * Plugin Name: LevanteHUB · Globo de novedades
 * Description: Muestra un pequeño globo con lo último publicado en la web (entradas y páginas nuevas o actualizadas). Hecho por LevanteHUB.
 * Version: 1.0
 */
if (!defined('ABSPATH')) exit;


function lhnov_items($lang, $cur) {
    $host = parse_url(home_url(), PHP_URL_HOST);
    $accents = ['unicovalencia.com'=>'#e1151b','aluacatering.es'=>'#c8102e','erevanprint.com'=>'#0085FF','fachadaslevante.es'=>'#f26b1d'];
    $accent = isset($accents[$host]) ? $accents[$host] : '#2563eb';
    $skip = '/(privac|cookie|legal|aviso|politica|terminos|condiciones|gracias|thank|carrito|cart|checkout|mi-cuenta|account|sample-page|pagina-ejemplo|reserva|contact)/i';
    $q = new WP_Query(['post_type'=>['post','page'],'post_status'=>'publish','posts_per_page'=>40,'orderby'=>'modified','order'=>'DESC','ignore_sticky_posts'=>true,'no_found_rows'=>true,
        'date_query'=>[['column'=>'post_modified','after'=>'60 days ago']]]);
    $items = []; $front = (int) get_option('page_on_front');
    foreach ($q->posts as $p) {
        if ($p->ID === $front || $p->ID === (int)$cur || post_password_required($p)) continue;
        $link = get_permalink($p);
        if (preg_match($skip, $p->post_name.' '.$link)) continue;
        $plang = get_post_meta($p->ID, 'ep_language', true);
        if (!$plang && $host === 'erevanprint.com') {
            $f = explode('/', trim(parse_url($link, PHP_URL_PATH), '/'))[0];
            $plang = in_array($f, ['ru','en'], true) ? $f : 'hy';
        }
        if ($lang && $plang && $plang !== $lang) continue;
        $t = wp_strip_all_tags(get_the_title($p));
        if ($t === '') continue;
        $items[] = ['t'=>$t, 'u'=>$link, 'd'=>get_post_modified_time('Y-m-d', false, $p)];
        if (count($items) >= 3) break;
    }
    return ['a'=>$accent, 'l'=>$lang ?: substr(get_locale(), 0, 2), 'i'=>$items];
}

function lhnov_js() {
    return <<<'LHJS'

function lhnovRender(D){
  var root=document.getElementById('lhnov'); if(!root){root=document.createElement('div');root.id='lhnov';root.hidden=true;document.body.appendChild(root)} if(!D||!D.i||!D.i.length) return;
  var L={es:['Novedades','Lo último publicado','Cerrar','Ver novedades'],ru:['Новое','Последние публикации','Закрыть','Показать новое'],hy:['Նորություններ','Վերջին հրապարակումները','Փակել','Տեսնել նորությունները'],en:['What’s new','Latest on the site','Close','Show what’s new'],ca:['Novetats','El més recent','Tanca','Veure novetats']}[D.l]||null;
  if(!L) L=['Novedades','Lo último publicado','Cerrar','Ver novedades'];
  root.style.setProperty('--a',D.a);
  var KEY='lhnov_seen', seen=''; try{seen=localStorage.getItem(KEY)||''}catch(e){}
  var newest=D.i[0].u, fresh=seen!==newest;
  function fmt(d){try{return new Date(d+'T12:00:00').toLocaleDateString(document.documentElement.lang||undefined,{day:'numeric',month:'short'})}catch(e){return d}}
  function esc(s){var t=document.createElement('span');t.textContent=s;return t.innerHTML}
  function mark(){try{localStorage.setItem(KEY,newest)}catch(e){} fresh=false}
  function bell(){root.innerHTML='<button class="bell" type="button" aria-label="'+esc(L[3])+'">🔔'+(fresh?'<em>'+D.i.length+'</em>':'')+'</button>';root.querySelector('.bell').onclick=open}
  function open(){
    var h='<div class="b" role="dialog" aria-label="'+esc(L[1])+'"><p class="h">🔔 <span>'+esc(L[0])+'</span><button class="x" type="button" aria-label="'+esc(L[2])+'">×</button></p>';
    D.i.forEach(function(it,k){h+='<a class="it'+(k===0?' n':'')+'" href="'+esc(it.u)+'"><b>'+esc(it.t)+'</b><i>'+esc(fmt(it.d))+'</i></a>'});
    root.innerHTML=h+'</div>';
    root.querySelector('.x').onclick=function(){mark();bell()};
    root.querySelectorAll('a.it').forEach(function(a){a.addEventListener('click',mark)});
  }
  root.hidden=false;
  if(fresh){bell();setTimeout(open,3500)}else{bell()}
}
LHJS;
}
function lhnov_css() {
    return <<<'LHCSS'

#lhnov{position:fixed;right:16px;bottom:96px;display:flex;flex-direction:column;align-items:flex-end;z-index:99990;font:14px/1.4 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#0f172a}
#lhnov .b{width:min(320px,calc(100vw - 32px));background:#fff;border-radius:16px;box-shadow:0 16px 40px rgba(15,23,42,.28);border-top:4px solid var(--a);padding:12px 14px 12px;transform-origin:bottom right;animation:lhnov-in .35s cubic-bezier(.2,.9,.3,1.2)}
#lhnov .h{display:flex;align-items:center;gap:8px;font-weight:800;font-size:13px;letter-spacing:.02em;text-transform:uppercase;color:var(--a);margin:0 0 6px}
#lhnov .h span{flex:1}
#lhnov .x{all:unset;cursor:pointer;width:28px;height:28px;border-radius:50%;display:grid;place-items:center;font-size:18px;color:#475569}
#lhnov .x:hover{background:#f1f5f9}
#lhnov a.it{display:block;text-decoration:none;color:#0f172a;padding:7px 8px;margin:0 -8px;border-radius:10px}
#lhnov a.it:hover{background:#f1f5f9}
#lhnov a.it b{display:block;font-weight:700;line-height:1.3}
#lhnov a.it i{font-style:normal;font-size:12px;color:#64748b}
#lhnov a.it.n b::before{content:"";display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--a);margin-right:6px;vertical-align:middle}
#lhnov .bell{all:unset;cursor:pointer;width:46px;height:46px;border-radius:50%;background:var(--a);color:#fff;display:grid;place-items:center;font-size:22px;box-shadow:0 8px 22px rgba(15,23,42,.3);position:relative}
#lhnov .bell em{position:absolute;top:-2px;right:-2px;min-width:18px;height:18px;border-radius:9px;background:#fff;color:var(--a);font:800 11px/18px system-ui;text-align:center;font-style:normal;box-shadow:0 0 0 2px var(--a)}
@keyframes lhnov-in{from{opacity:0;transform:translateY(10px) scale(.92)}to{opacity:1;transform:none}}
@media (max-width:640px){#lhnov{right:12px;bottom:88px}}
@media print{#lhnov{display:none}}

LHCSS;
}

// Para páginas estáticas (p. ej. la portada HTML de ÚNICO): <script src="/?lhnov_js=1" defer></script>
add_action('init', function () {
    if (!isset($_GET['lhnov_js'])) return;
    $lang = isset($_GET['lang']) ? sanitize_key($_GET['lang']) : '';
    header('Content-Type: application/javascript; charset=utf-8');
    header('Cache-Control: public, max-age=900');
    $d = wp_json_encode(lhnov_items($lang, 0));
    echo '(function(){var s=document.createElement("style");s.textContent='.wp_json_encode(lhnov_css()).';document.head.appendChild(s);'.lhnov_js().';function go(){lhnovRender('.$d.')}if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",go);else go()})();';
    exit;
});

add_action('wp_footer', function () {
    if (is_admin() || wp_doing_ajax()) return;
    $host = parse_url(home_url(), PHP_URL_HOST);
    $cur = get_queried_object_id();
    $lang = $cur ? get_post_meta($cur, 'ep_language', true) : '';
    if (!$lang) {
        $f = explode('/', trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/'))[0];
        if (in_array($f, ['ru','en'], true)) $lang = $f; elseif ($host === 'erevanprint.com') $lang = 'hy';
    }
    $d = lhnov_items($lang, $cur);
    if (!$d['i']) return;
    echo '<div id="lhnov" hidden></div><style>'.lhnov_css().'</style><script>'.lhnov_js().';lhnovRender('.wp_json_encode($d).');</script>';
}, 99);
