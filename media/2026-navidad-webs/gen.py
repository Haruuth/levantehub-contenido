"""Genera los bloques HTML navideños (fondo animado + contenido) para ÚNICO y Erevan Print.
Cada bloque es autocontenido: CSS con prefijo propio, un <canvas> de nieve y SVG de renos, trineo y luna."""
import json, pathlib

OUT = pathlib.Path(__file__).parent

SCENE = r"""
<div class="xmas-sky" aria-hidden="true">
  <svg width="0" height="0" style="position:absolute"><defs>
    <symbol id="xmas-deer" viewBox="0 0 120 110">
      <ellipse cx="58" cy="62" rx="30" ry="13"/>
      <path d="M80 58c6-8 8-16 9-24l9 1c0 10-3 20-10 28z"/>
      <ellipse cx="97" cy="33" rx="10" ry="6" transform="rotate(18 97 33)"/>
      <path d="M104 36l9 4-2 3-9-2z"/>
      <path d="M92 28c-2-8-6-14-12-18M86 16c-4-2-6-6-6-10M92 24c2-8 6-14 13-17M100 12c2-4 6-6 10-6" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round"/>
      <path d="M33 60l-6 3 2-6z"/>
      <rect x="34" y="68" width="4" height="34" rx="2"/><rect x="44" y="70" width="4" height="32" rx="2"/>
      <rect x="70" y="68" width="4" height="34" rx="2"/><rect x="79" y="66" width="4" height="36" rx="2"/>
    </symbol>
    <symbol id="xmas-deer-run" viewBox="0 0 120 110">
      <ellipse cx="58" cy="55" rx="30" ry="12"/>
      <path d="M80 52c6-6 9-14 10-22l9 1c0 10-4 19-11 27z"/>
      <ellipse cx="98" cy="28" rx="10" ry="6" transform="rotate(18 98 28)"/>
      <path d="M93 23c-2-8-6-14-12-18M87 11c-4-2-6-6-6-10M93 19c2-8 6-14 13-17M101 7c2-4 6-6 10-6" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round"/>
      <path d="M36 60l-16 22 4 2 18-20zM46 62l-10 24 4 1 12-22zM72 62l16 20 3-3-14-20zM80 60l20 14 2-4-18-14z"/>
    </symbol>
  </defs></svg>
  <div class="xmas-moon"></div>
  <div class="xmas-stars"><i style="left:1%;top:4%;animation-delay:0.00s"></i><i style="left:38%;top:27%;animation-delay:0.53s"></i><i style="left:75%;top:5%;animation-delay:1.06s"></i><i style="left:15%;top:28%;animation-delay:1.59s"></i><i style="left:52%;top:6%;animation-delay:2.12s"></i><i style="left:89%;top:29%;animation-delay:2.65s"></i><i style="left:29%;top:7%;animation-delay:0.18s"></i><i style="left:66%;top:30%;animation-delay:0.71s"></i><i style="left:6%;top:8%;animation-delay:1.24s"></i><i style="left:43%;top:31%;animation-delay:1.77s"></i><i style="left:80%;top:9%;animation-delay:2.30s"></i><i style="left:20%;top:32%;animation-delay:2.83s"></i><i style="left:57%;top:10%;animation-delay:0.36s"></i><i style="left:94%;top:33%;animation-delay:0.89s"></i><i style="left:34%;top:11%;animation-delay:1.42s"></i><i style="left:71%;top:34%;animation-delay:1.95s"></i><i style="left:11%;top:12%;animation-delay:2.48s"></i><i style="left:48%;top:35%;animation-delay:0.01s"></i><i style="left:85%;top:13%;animation-delay:0.54s"></i><i style="left:25%;top:36%;animation-delay:1.07s"></i><i style="left:62%;top:14%;animation-delay:1.60s"></i><i style="left:2%;top:37%;animation-delay:2.13s"></i><i style="left:39%;top:15%;animation-delay:2.66s"></i><i style="left:76%;top:38%;animation-delay:0.19s"></i><i style="left:16%;top:16%;animation-delay:0.72s"></i><i style="left:53%;top:39%;animation-delay:1.25s"></i></div>
  <svg class="xmas-garland" viewBox="0 0 1200 50" preserveAspectRatio="none"><path d="M0 8 Q24 36 48 16 T96 16 T144 16 T192 16 T240 16 T288 16 T336 16 T384 16 T432 16 T480 16 T528 16 T576 16 T624 16 T672 16 T720 16 T768 16 T816 16 T864 16 T912 16 T960 16 T1008 16 T1056 16 T1104 16 T1152 16 T1200 8" stroke="#1d2b1d" stroke-width="2.5" fill="none"/><circle cx="20" cy="20.0" r="6.5" fill="#ff3b3b" class="xb" style="animation-delay:0.00s"/><circle cx="68" cy="32.0" r="6.5" fill="#ffd23f" class="xb" style="animation-delay:0.37s"/><circle cx="116" cy="20.0" r="6.5" fill="#3bd16f" class="xb" style="animation-delay:0.74s"/><circle cx="164" cy="32.0" r="6.5" fill="#3ba7ff" class="xb" style="animation-delay:1.11s"/><circle cx="212" cy="20.0" r="6.5" fill="#ff7ad9" class="xb" style="animation-delay:1.48s"/><circle cx="260" cy="32.0" r="6.5" fill="#ff3b3b" class="xb" style="animation-delay:1.85s"/><circle cx="308" cy="20.0" r="6.5" fill="#ffd23f" class="xb" style="animation-delay:0.22s"/><circle cx="356" cy="32.0" r="6.5" fill="#3bd16f" class="xb" style="animation-delay:0.59s"/><circle cx="404" cy="20.0" r="6.5" fill="#3ba7ff" class="xb" style="animation-delay:0.96s"/><circle cx="452" cy="32.0" r="6.5" fill="#ff7ad9" class="xb" style="animation-delay:1.33s"/><circle cx="500" cy="20.0" r="6.5" fill="#ff3b3b" class="xb" style="animation-delay:1.70s"/><circle cx="548" cy="32.0" r="6.5" fill="#ffd23f" class="xb" style="animation-delay:0.07s"/><circle cx="596" cy="20.0" r="6.5" fill="#3bd16f" class="xb" style="animation-delay:0.44s"/><circle cx="644" cy="32.0" r="6.5" fill="#3ba7ff" class="xb" style="animation-delay:0.81s"/><circle cx="692" cy="20.0" r="6.5" fill="#ff7ad9" class="xb" style="animation-delay:1.18s"/><circle cx="740" cy="32.0" r="6.5" fill="#ff3b3b" class="xb" style="animation-delay:1.55s"/><circle cx="788" cy="20.0" r="6.5" fill="#ffd23f" class="xb" style="animation-delay:1.92s"/><circle cx="836" cy="32.0" r="6.5" fill="#3bd16f" class="xb" style="animation-delay:0.29s"/><circle cx="884" cy="20.0" r="6.5" fill="#3ba7ff" class="xb" style="animation-delay:0.66s"/><circle cx="932" cy="32.0" r="6.5" fill="#ff7ad9" class="xb" style="animation-delay:1.03s"/><circle cx="980" cy="20.0" r="6.5" fill="#ff3b3b" class="xb" style="animation-delay:1.40s"/><circle cx="1028" cy="32.0" r="6.5" fill="#ffd23f" class="xb" style="animation-delay:1.77s"/><circle cx="1076" cy="20.0" r="6.5" fill="#3bd16f" class="xb" style="animation-delay:0.14s"/><circle cx="1124" cy="32.0" r="6.5" fill="#3ba7ff" class="xb" style="animation-delay:0.51s"/><circle cx="1172" cy="20.0" r="6.5" fill="#ff7ad9" class="xb" style="animation-delay:0.88s"/></svg>
  <svg class="xmas-sleigh" viewBox="0 0 560 110" preserveAspectRatio="xMidYMid meet">
    <g fill="currentColor" color="currentColor">
      <use href="#xmas-deer-run" class="xr" x="250" y="10" width="78" height="72"/>
      <use href="#xmas-deer-run" class="xr" x="170" y="4" width="78" height="72"/>
      <use href="#xmas-deer-run" class="xr" x="90" y="0" width="78" height="72"/>
      <path d="M150 48 L330 56 M230 50 L330 58" stroke="currentColor" stroke-width="1.2" fill="none"/>
      <g transform="translate(330 22)">
        <path d="M10 40h92c12 0 20-9 20-22h-8c0 8-6 14-12 14H14z"/>
        <path d="M18 18h70c8 0 12 6 12 14v8H22c-6 0-10-4-10-10v-4c0-5 3-8 6-8z"/>
        <path d="M0 52h104c10 0 16-6 18-14h6c-2 12-12 20-24 20H0z"/>
        <circle cx="52" cy="4" r="7"/><path d="M44 0c4-10 16-12 22-4l-6 3z"/><path d="M40 18c2-10 22-10 24 0z"/>
        <path d="M70 6h16v14H70z"/>
      </g>
    </g>
  </svg>
  <svg class="xmas-hills" viewBox="0 0 1200 220" preserveAspectRatio="none">
    <path d="M0 120C160 70 300 140 470 100S800 40 960 90s200 20 240 0V220H0z" fill="rgba(255,255,255,.10)"/>
    <path d="M0 160C200 120 380 180 600 145S960 120 1200 150V220H0z" fill="rgba(246,248,255,.96)"/>
  </svg>
  <svg class="xmas-deers" viewBox="0 0 1200 220" preserveAspectRatio="xMidYMax meet">
    <g fill="#0b1022" color="#0b1022"><use href="#xmas-deer" x="800" y="70" width="130" height="118"/><use href="#xmas-deer" x="930" y="92" width="96" height="88" transform="translate(1930 0) scale(-1 1)"/></g>
    <g class="xmas-tree" transform="translate(150 40)"><path d="M40 0l34 52H58l26 40H64l30 46H-14l30-46H-4l26-40H6z" fill="#14532d"/><rect x="33" y="138" width="14" height="18" fill="#5b3a1e"/><path d="M40 -14l4.5 9 10 1.4-7.2 7 1.7 10-9-4.7-9 4.7 1.7-10-7.2-7 10-1.4z" fill="#ffd23f" class="xs"/><circle cx="30" cy="30" r="3.6" fill="#ff3b3b" class="xb" style="animation-delay:0.00s"/><circle cx="52" cy="40" r="3.6" fill="#ffd23f" class="xb" style="animation-delay:0.41s"/><circle cx="22" cy="66" r="3.6" fill="#3bd16f" class="xb" style="animation-delay:0.82s"/><circle cx="48" cy="74" r="3.6" fill="#3ba7ff" class="xb" style="animation-delay:1.23s"/><circle cx="64" cy="60" r="3.6" fill="#ff7ad9" class="xb" style="animation-delay:1.64s"/><circle cx="10" cy="100" r="3.6" fill="#ff3b3b" class="xb" style="animation-delay:0.05s"/><circle cx="36" cy="108" r="3.6" fill="#ffd23f" class="xb" style="animation-delay:0.46s"/><circle cx="62" cy="104" r="3.6" fill="#3bd16f" class="xb" style="animation-delay:0.87s"/><circle cx="80" cy="118" r="3.6" fill="#3ba7ff" class="xb" style="animation-delay:1.28s"/><circle cx="0" cy="128" r="3.6" fill="#ff7ad9" class="xb" style="animation-delay:1.69s"/><circle cx="26" cy="128" r="3.6" fill="#ff3b3b" class="xb" style="animation-delay:0.10s"/></g><g class="xmas-gifts" transform="translate(255 150)"><rect x="0" y="0" width="34" height="28" rx="3" fill="#e1151b"/><rect x="14" y="0" width="6" height="28" fill="#ffd23f"/><path d="M17 0c-8-10-18-4-10 0M17 0c8-10 18-4 10 0" stroke="#ffd23f" stroke-width="3" fill="none"/><rect x="38" y="8" width="26" height="20" rx="3" fill="#2563eb"/><rect x="48" y="8" width="5" height="20" fill="#fff"/><rect x="-30" y="12" width="24" height="16" rx="3" fill="#16a34a"/><rect x="-21" y="12" width="5" height="16" fill="#ffd23f"/></g><g fill="#0f3a22"><path d="M60 175l26-80 26 80z"/><path d="M92 175l18-56 18 56z"/><path d="M1090 168l28-86 28 86z"/><path d="M1140 172l18-54 18 54z"/></g>
  </svg>
  <canvas class="xmas-snow"></canvas>
</div>
"""

CSS = r"""
.xmas{--a:#e1151b;--ink:#f6f2ec;position:relative;overflow:hidden;border-radius:0;width:100vw;max-width:none;margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw);color:var(--ink);background:radial-gradient(120% 90% at 70% 0%,#24305a 0%,#0e1430 45%,#070a18 100%);isolation:isolate;font-family:inherit}
html,body{overflow-x:clip}
.xmas-in{max-width:1240px;margin:0 auto}
.xmas *{box-sizing:border-box}
.xmas-sky{position:absolute;inset:0;z-index:0;pointer-events:none}
.xmas-moon{position:absolute;top:8%;right:9%;width:92px;height:92px;border-radius:50%;background:radial-gradient(circle at 35% 35%,#fffbe8,#f2e6b8 60%,#d8c98f);box-shadow:0 0 60px 18px rgba(255,244,200,.25)}
.xmas-sleigh{position:absolute;top:2.5%;left:-45%;width:min(40vw,360px);color:rgba(8,10,24,.92);filter:drop-shadow(0 0 1px rgba(255,255,255,.25));animation:xmas-fly 26s linear infinite}
.xmas-sleigh .xr{animation:xmas-gallop .6s ease-in-out infinite alternate}
.xmas-sleigh .xr:nth-child(2){animation-delay:.2s}.xmas-sleigh .xr:nth-child(3){animation-delay:.4s}
@keyframes xmas-fly{0%{transform:translate(0,30px) rotate(-4deg)}50%{transform:translate(110vw,-10px) rotate(-6deg)}50.01%,100%{transform:translate(160vw,-10px)}}
@keyframes xmas-gallop{from{transform:translateY(0)}to{transform:translateY(-4px)}}
.xmas-hills,.xmas-deers{position:absolute;left:0;right:0;bottom:0;width:100%;height:clamp(110px,18vw,210px)}
.xmas-snow{position:absolute;inset:0;width:100%;height:100%}
.xmas-in{position:relative;z-index:1;padding:clamp(48px,7vw,84px) clamp(20px,5vw,64px) clamp(150px,22vw,250px)}
.xmas-kicker{display:inline-block;font-size:.8rem;letter-spacing:.18em;text-transform:uppercase;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.25);padding:.4em .9em;border-radius:99px;backdrop-filter:blur(4px)}
.xmas-h{position:relative;display:inline-block;margin:.5em 0 .35em;font-size:clamp(2.1rem,5.4vw,4.4rem);line-height:1.04;font-weight:800;letter-spacing:-.01em;text-shadow:0 4px 24px rgba(0,0,0,.45)}
.xmas-h .xw{position:relative;display:inline-block}
.xmas-h .xw::before{content:"";position:absolute;left:-.04em;right:-.04em;top:.165em;height:.09em;border-radius:.12em .12em .04em .04em;background:linear-gradient(#fff,#eef3ff);box-shadow:0 .03em .04em rgba(0,0,0,.25);pointer-events:none}
.xmas-h .xw::after{content:"";position:absolute;left:22%;width:.07em;height:.1em;top:.24em;border-radius:0 0 .1em .1em;background:#fff;box-shadow:.45em .01em 0 -.01em #fff,.9em -.01em 0 0 #fff;pointer-events:none}
.xmas-h .acc,.xmas-h .acc .xw{color:var(--a)}
.xmas-h .xw::before,.xmas-h .xw::after{display:none}.xmas-h .xw{background:linear-gradient(180deg,#fff 0,#fff .38em,var(--wc,#ffd36e) .44em);-webkit-background-clip:text;background-clip:text;color:transparent;filter:drop-shadow(0 3px 10px rgba(0,0,0,.45))}.xmas-h .acc .xw{--wc:var(--a);color:transparent}.xmas-h{text-shadow:none}
.xmas-lead{max-width:62ch;font-size:clamp(1rem,1.5vw,1.18rem);line-height:1.6;opacity:.95}
.xmas-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:18px;margin-top:28px}
.xmas-card{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.18);border-radius:18px;padding:20px 22px;backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px)}
.xmas-card h3{margin:0 0 10px;font-size:1.25rem;color:#fff}
.xmas-card p{margin:.4em 0;line-height:1.55}
.xmas-t{width:100%;border-collapse:collapse;font-size:1rem}
.xmas-t td{padding:9px 0;border-bottom:1px dashed rgba(255,255,255,.22)}
.xmas-t td:last-child{text-align:right;font-weight:700;white-space:nowrap}
.xmas-closed{color:#ffb3b3}
.xmas-list{margin:.4em 0 0;padding-left:1.1em;line-height:1.6}
.xmas-cta{display:inline-flex;align-items:center;gap:10px;margin-top:26px;background:var(--a);color:#fff!important;text-decoration:none!important;font-weight:700;padding:14px 22px;border-radius:999px;box-shadow:0 10px 30px rgba(0,0,0,.35);transition:transform .15s}
.xmas-cta:hover{transform:translateY(-2px)}
.xmas-note{font-size:.88rem;opacity:.8;margin-top:14px}
.xmas-garland{position:absolute;top:0;left:0;width:100%;height:46px;z-index:2}
.xmas .xb{animation:xmas-tw 1.6s ease-in-out infinite alternate;filter:drop-shadow(0 0 5px currentColor)}
@keyframes xmas-tw{from{opacity:.35}to{opacity:1}}
.xmas .xs{animation:xmas-tw 1.2s ease-in-out infinite alternate;filter:drop-shadow(0 0 8px #ffd23f)}
.xmas-stars i{position:absolute;width:3px;height:3px;border-radius:50%;background:#fff;box-shadow:0 0 6px 1px #fff;animation:xmas-tw 2.4s ease-in-out infinite alternate}
.xmas-card{transition:transform .2s,box-shadow .2s}.xmas-card:hover{transform:translateY(-3px);box-shadow:0 14px 34px rgba(0,0,0,.35)}
.xmas-cta{animation:xmas-pulse 2.4s ease-in-out infinite}
@keyframes xmas-pulse{0%,100%{box-shadow:0 10px 30px rgba(0,0,0,.35),0 0 0 0 var(--a)}50%{box-shadow:0 10px 30px rgba(0,0,0,.35),0 0 0 10px transparent}}
@media (prefers-reduced-motion:reduce){.xmas .xb,.xmas .xs,.xmas-stars i,.xmas-cta{animation:none}}
@media (max-width:640px){.xmas-garland{height:30px}.xmas{border-radius:0}.xmas-moon{width:46px;height:46px;top:14px;right:14px}.xmas-sleigh{width:72vw;top:1%}.xmas-in{padding-top:64px}}
@media (prefers-reduced-motion:reduce){.xmas-sleigh,.xmas-sleigh .xr{animation:none;left:8%}}
"""

JS = r"""
(function(){
  function wrap(n){Array.prototype.slice.call(n.childNodes).forEach(function(k){
    if(k.nodeType===3){var f=document.createDocumentFragment();k.textContent.split(/(\s+)/).forEach(function(p){
      if(!p)return; if(/^\s+$/.test(p)){f.appendChild(document.createTextNode(p));return}
      var sp=document.createElement('span');sp.className='xw';sp.textContent=p;f.appendChild(sp)});n.replaceChild(f,k);return}
    if(k.nodeType===1){ if(k.className.indexOf('xw')<0) wrap(k) }})}
  document.querySelectorAll('.xmas').forEach(function(root){
    root.querySelectorAll('.xmas-h').forEach(function(h){ if(h.dataset.w) return; h.dataset.w=1; wrap(h) });
    var c=root.querySelector('.xmas-snow'); if(!c) return; if(c.dataset.on) return; c.dataset.on=1;
    var x=c.getContext('2d'), W=0,H=0,flakes=[],dpr=Math.min(window.devicePixelRatio||1,2);
    var reduce=false; if(window.matchMedia){ reduce=matchMedia('(prefers-reduced-motion: reduce)').matches }
    var vis=true;
    function mk(any){var z=Math.random();return{x:Math.random()*W,y:any?Math.random()*H:-10,r:.8+z*2.8,s:.4+z*1.4,w:Math.random()*6.28,o:.35+z*.6}}
    function size(){W=root.clientWidth;H=root.clientHeight;c.width=W*dpr;c.height=H*dpr;x.setTransform(dpr,0,0,dpr,0,0);
      var n=Math.round(Math.min(220,W*H/5200)); flakes=[]; for(var i=0;i<n;i++) flakes.push(mk(true));}
    var t0=0;
    function step(t){var dt=Math.min(40,(t-t0)||16);t0=t;x.clearRect(0,0,W,H);
      for(var i=0;i<flakes.length;i++){var f=flakes[i];f.w+=.01*dt/16;f.y+=f.s*dt/16;f.x+=Math.sin(f.w)*.5;
        if(f.y>H+6){flakes[i]=mk(false);continue}
        x.beginPath();x.fillStyle='rgba(255,255,255,'+f.o+')';x.arc(f.x,f.y,f.r,0,6.283);x.fill();}
      if(reduce) return; if(vis) requestAnimationFrame(step);}
    if('IntersectionObserver' in window){new IntersectionObserver(function(e){var was=vis;vis=e[0].isIntersecting;if(vis){ if(!was){ if(!reduce) requestAnimationFrame(step) } }}).observe(root)}
    size();window.addEventListener('resize',size);requestAnimationFrame(step);
  });
})();
"""

def block(accent, kicker, title_html, lead, cards_html, cta_href, cta_text, note, extra_css=""):
    return (f'<style>{CSS}{extra_css}</style>\n'
            f'<section class="xmas" style="--a:{accent}">{SCENE}'
            f'<div class="xmas-in"><span class="xmas-kicker">{kicker}</span><br>'
            f'<h1 class="xmas-h">{title_html}</h1>'
            f'<p class="xmas-lead">{lead}</p>'
            f'<div class="xmas-cards">{cards_html}</div>'
            f'<a class="xmas-cta" href="{cta_href}" target="_blank" rel="noopener">{cta_text}</a>'
            f'<p class="xmas-note">{note}</p></div></section>\n'
            f'<script>{JS}</script>')

def table(rows):
    out = '<table class="xmas-t">'
    for d, h in rows:
        cls = ' class="xmas-closed"' if h.lower() in ("cerrado", "закрыто", "closed", "փակ է") else ''
        out += f'<tr><td>{d}</td><td{cls}>{h}</td></tr>'
    return out + '</table>'

# ───────── ÚNICO + ICONIC ─────────
wa_unico = "https://wa.me/34637030809?text=" + "Hola%20%C3%9ANICO%2C%20queremos%20reservar%20para%20Navidad%20o%20Nochevieja.%20Somos%20__%20personas%20y%20vendr%C3%ADamos%20el%20d%C3%ADa%20__."
unico_cards = (
    '<div class="xmas-card"><h3>ÚNICO · Joan Llorenç, 55</h3>'
    + table([("Nochebuena · 24 dic", "23:30 – 03:00"), ("Navidad · 25 dic", "Cerrado"),
             ("Nochevieja · 31 dic", "00:15 – 03:30"), ("Año Nuevo · 1 ene", "Cerrado")])
    + '</div>'
    '<div class="xmas-card"><h3>ICONIC · Joan Llorenç, 56</h3>'
    + table([("Nochebuena · 24 dic", "23:30 – 04:30"), ("Navidad · 25 dic", "Cerrado"),
             ("Nochevieja · 31 dic", "00:15 – 05:00"), ("Año Nuevo · 1 ene", "Cerrado")])
    + '<p class="xmas-note">La noche del 31 abrimos a las 00:15, justo después de las uvas.</p></div>'
    '<div class="xmas-card"><h3>Reservas estas noches</h3>'
    '<p>En Nochebuena y Nochevieja la entrada es libre hasta completar aforo. Si quieres asegurar mesa, se reserva con pago previo:</p>'
    '<ul class="xmas-list"><li><strong>Mesa hasta 5 personas: 50 €</strong>, con 1 cachimba, cava y chupitos de regalo.</li>'
    '<li><strong>Grupos de más de 5:</strong> 15 € por persona.</li></ul>'
    '<p>Escríbenos por WhatsApp con el día y cuántos sois y te decimos si queda sitio.</p></div>'
)
unico = block(
    "#e1151b", "Navidad y Nochevieja 2026 · Valencia",
    "Navidad y Nochevieja en <span class='acc'>ÚNICO</span> e <span class='acc'>ICONIC</span>",
    "Después de la cena de Nochebuena o de las uvas, la noche sigue en Juan Llorens. En ÚNICO tienes cócteles, cachimbas, futbolín, dardos y DJ; cruzando la calle, ICONIC pone los clásicos de los 80 y 90 y el pop-rock para cantar con los tuyos.",
    unico_cards, wa_unico, "Reservar por WhatsApp",
    "Horario especial solo para estas fechas. El resto de diciembre, ÚNICO abre de martes a domingo de 18:00 a 02:00.",
    extra_css=".xmas{font-family:Archivo,system-ui,sans-serif}")
(OUT / "unico.html").write_text(unico)
print("unico", len(unico))

# ───────── EREVAN PRINT (hy / ru / en) ─────────
import urllib.parse as _u
EV_CSS = ".xmas{background:radial-gradient(120% 90% at 70% 0%,#1b3566 0%,#0F1A2F 50%,#070c18 100%)}.xmas-list li{margin:.25em 0}"
def ev(lang):
    T = {
     "ru": dict(k="Новый год 2027 · Ереван", h="Новогодняя <span class='acc'>полиграфия</span> для компаний в Ереване",
        lead="Новый год — лучший повод поблагодарить клиентов и партнёров. Erevan Print печатает календари, открытки, кружки и подарочную упаковку с логотипом вашей компании.",
        c1="Что мы печатаем к Новому году", l1=["Настенные и настольные календари на 2027 год","Новогодние открытки и конверты с логотипом","Кружки, футболки и сумки с логотипом","Подарочные коробки, этикетки и наклейки","Новогодние плакаты и винил для витрин"],
        c2="Сроки", p2="Сроки зависят от тиража и отделки — уточняйте в WhatsApp. Чем раньше пришлёте макет, тем спокойнее успеем до праздников.",
        c3="Как заказать", l3=["Напишите в WhatsApp: что нужно, тираж и к какой дате.","Пришлите макет или логотип.","Получите расчёт и подтвердите заказ."],
        cta="Получить расчёт в WhatsApp", note="Печатаем в Ереване для компаний и частных клиентов.",
        wa="Здравствуйте! Нужна новогодняя полиграфия: __, тираж __, к __ декабря."),
     "en": dict(k="New Year 2027 · Yerevan", h="New Year <span class='acc'>printing</span> for companies in Yerevan",
        lead="New Year is the best moment to thank your clients and partners. Erevan Print prints calendars, greeting cards, mugs and gift packaging with your company logo.",
        c1="What we print for New Year", l1=["Wall and desk calendars for 2027","New Year greeting cards and envelopes with your logo","Mugs, T-shirts and bags with your logo","Gift boxes, labels and stickers","New Year posters and window vinyl"],
        c2="Deadlines", p2="Deadlines depend on quantity and finishing — ask us on WhatsApp. The sooner you send your design, the more relaxed we are before the holidays.",
        c3="How to order", l3=["Message us on WhatsApp: what you need, quantity and date.","Send your design or logo.","Get a quote and confirm your order."],
        cta="Get a quote on WhatsApp", note="We print in Yerevan for companies and individuals.",
        wa="Hello! I need New Year printing: __, quantity __, by __ December."),
     "hy": dict(k="Ամանոր 2027 · Երևան", h="Ամանորյա <span class='acc'>տպագրություն</span> ընկերությունների համար Երևանում",
        lead="Ամանորը լավագույն առիթն է շնորհակալություն հայտնելու հաճախորդներին և գործընկերներին։ Erevan Print-ը տպում է օրացույցներ, բացիկներ, գավաթներ և նվերի փաթեթավորում՝ ձեր ընկերության լոգոյով։",
        c1="Ինչ ենք տպում Ամանորի համար", l1=["2027 թվականի պատի և սեղանի օրացույցներ","Շնորհավորական բացիկներ և ծրարներ՝ լոգոյով","Գավաթներ, շապիկներ և պայուսակներ՝ լոգոյով","Նվերի տուփեր, պիտակներ և սթիքերներ","Ամանորյա պաստառներ և վինիլ ցուցափեղկերի համար"],
        c2="Ժամկետներ", p2="Ժամկետները կախված են տպաքանակից և մշակումից․ ճշտեք WhatsApp-ով։ Որքան շուտ ուղարկեք դիզայնը, այնքան հանգիստ կհասցնենք մինչև տոները։",
        c3="Ինչպես պատվիրել", l3=["Գրեք մեզ WhatsApp-ով՝ ինչ է պետք, տպաքանակը և ժամկետը։","Ուղարկեք դիզայնը կամ լոգոն։","Ստացեք գնահատումը և հաստատեք պատվերը։"],
        cta="Ստանալ գնահատում WhatsApp-ով", note="Տպում ենք Երևանում՝ ընկերությունների և անհատների համար։",
        wa="Բարև Ձեզ։ Անհրաժեշտ է ամանորյա տպագրություն՝ __, տպաքանակ __, մինչև դեկտեմբերի __։"),
    }[lang]
    ul = lambda L, tag="ul": f'<{tag} class="xmas-list">' + "".join(f"<li>{x}</li>" for x in L) + f"</{tag}>"
    cards = (f'<div class="xmas-card"><h3>🎁 {T["c1"]}</h3>{ul(T["l1"])}</div>'
             f'<div class="xmas-card"><h3>⏰ {T["c2"]}</h3><p>{T["p2"]}</p></div>'
             f'<div class="xmas-card"><h3>💬 {T["c3"]}</h3>{ul(T["l3"],"ol")}</div>')
    wa = "https://wa.me/37441620002?text=" + _u.quote(T["wa"])
    return block("#0085FF", T["k"], T["h"], T["lead"], cards, wa, T["cta"], T["note"], extra_css=EV_CSS)
for lg in ("hy", "ru", "en"):
    (OUT / f"erevan_{lg}.html").write_text(ev(lg)); print("erevan", lg)

# ───────── ALÚA (cabecera navideña del menú a domicilio) ─────────
wa_alua = "https://wa.me/34653058456?text=" + _u.quote("Hola ALÚA, quiero el menú de Navidad a domicilio para __ personas el día __ en __.")
alua_cards = ('<div class="xmas-card"><h3>🎄 35 € por persona</h3><p>IVA y transporte incluidos. Desde 4 personas.</p></div>'
              '<div class="xmas-card"><h3>🏠 En casa o en la oficina</h3><p>Lo llevamos listo para servir en Valencia y área metropolitana. Cada persona elige su segundo.</p></div>'
              '<div class="xmas-card"><h3>💬 Pide tu fecha</h3><p>Escríbenos por WhatsApp con el día, la dirección y cuántos sois. Plazos: consúltanos por WhatsApp.</p></div>')
alua = block("#c8102e", "Navidad 2026 · Valencia", "Tu menú de <span class='acc'>Navidad</span>, en casa o en la oficina",
             "Celebra sin cocinar: el menú de Navidad de ALÚA llega a tu mesa listo para servir, para la familia o para todo el equipo.",
             alua_cards, wa_alua, "Pedir por WhatsApp", "Más abajo tienes el menú completo y el PDF.",
             extra_css=".xmas{margin-bottom:28px}").replace('<h1 class="xmas-h">', '<h2 class="xmas-h">').replace('</h1><p class="xmas-lead">', '</h2><p class="xmas-lead">')
(OUT / "alua.html").write_text(alua); print("alua")

# ───────── ALÚA: artículo completo en modo navideño ─────────
PAGE_CSS = r"""
.alua-fiestas.xmas{width:100vw;max-width:none;margin:0 calc(50% - 50vw) 0;padding:clamp(56px,7vw,90px) max(16px,calc(50vw - 590px)) clamp(170px,22vw,260px);border-radius:0}
.alua-fiestas.xmas>.wp-block-group{position:relative;z-index:1;margin-left:0!important;margin-right:0!important}
.alua-fiestas.xmas>.wp-block-group+.wp-block-group{margin-top:28px!important}
.alua-fiestas.xmas .nav-hero{background:linear-gradient(135deg,rgba(18,72,44,.82),rgba(10,40,26,.82))!important;backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);border:1px solid rgba(255,255,255,.16);box-shadow:0 20px 50px rgba(0,0,0,.4)}
.alua-fiestas.xmas .nav-menu{box-shadow:0 24px 60px rgba(0,0,0,.45);position:relative}
.alua-fiestas.xmas .nav-menu::before{content:"\\1F384";position:absolute;top:-22px;left:50%;transform:translateX(-50%);font-size:40px;filter:drop-shadow(0 4px 8px rgba(0,0,0,.4))}
.alua-fiestas.xmas .nav-order{background:rgba(255,255,255,.08)!important;border-color:rgba(255,211,110,.55)!important;backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);border-radius:18px;color:#f6f2ec}
.alua-fiestas.xmas .nav-order h2,.alua-fiestas.xmas .nav-order h3{color:#ffd36e!important}
.alua-fiestas.xmas .nav-order p,.alua-fiestas.xmas .nav-order li,.alua-fiestas.xmas .nav-order strong{color:#f6f2ec!important}
.alua-fiestas.xmas .nav-order a:not(.wp-block-button__link){color:#ffd36e!important}
.alua-fiestas.xmas .nav-order .wp-block-button__link{background:#c8102e!important;color:#fff!important;border-color:#c8102e!important}
.xmas-h2 .xw{background:linear-gradient(180deg,#fff 0,#fff .38em,#ffd36e .44em);-webkit-background-clip:text;background-clip:text;color:transparent}
.xmas-h2 .acc .xw{--x:1}
@media (max-width:640px){.alua-fiestas.xmas{padding-left:12px;padding-right:12px}}
"""
PAGE_JS = r"""
(function(){
  var g=document.querySelector('.alua-fiestas'), tpl=document.getElementById('xmas-scene');
  if(!g||!tpl||g.classList.contains('xmas')) return;
  g.classList.add('xmas'); g.style.setProperty('--a','#c8102e');
  g.insertBefore(tpl.content.cloneNode(true), g.firstChild);
  var h=g.querySelector('.nav-hero h1'); if(h){h.classList.add('xmas-h2')}
})();
"""
alua_page = (f'<style>{CSS}{PAGE_CSS}</style>\n<template id="xmas-scene">{SCENE}</template>\n'
             f'<script>document.addEventListener("DOMContentLoaded",function(){{{PAGE_JS}{JS.replace(".xmas-h\x27", ".xmas-h, .xmas-h2\x27")}}});</script>')
(OUT / "alua_page.html").write_text(alua_page); print("alua_page", len(alua_page))
