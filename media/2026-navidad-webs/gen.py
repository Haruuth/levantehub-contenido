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
    <g fill="#0f3a22"><path d="M60 175l26-80 26 80z"/><path d="M92 175l18-56 18 56z"/><path d="M1090 168l28-86 28 86z"/><path d="M1140 172l18-54 18 54z"/></g>
  </svg>
  <canvas class="xmas-snow"></canvas>
</div>
"""

CSS = r"""
.xmas{--a:#e1151b;--ink:#f6f2ec;position:relative;overflow:hidden;border-radius:22px;color:var(--ink);background:radial-gradient(120% 90% at 70% 0%,#24305a 0%,#0e1430 45%,#070a18 100%);isolation:isolate;font-family:inherit;margin:0 auto;max-width:1180px}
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
.xmas-in{position:relative;z-index:1;padding:clamp(28px,6vw,72px) clamp(20px,5vw,64px) clamp(150px,22vw,250px)}
.xmas-kicker{display:inline-block;font-size:.8rem;letter-spacing:.18em;text-transform:uppercase;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.25);padding:.4em .9em;border-radius:99px;backdrop-filter:blur(4px)}
.xmas-h{position:relative;display:inline-block;margin:.5em 0 .35em;font-size:clamp(2.1rem,5.4vw,4.4rem);line-height:1.04;font-weight:800;letter-spacing:-.01em;text-shadow:0 4px 24px rgba(0,0,0,.45)}
.xmas-h .xw{position:relative;display:inline-block}
.xmas-h .xw::before{content:"";position:absolute;left:-.04em;right:-.04em;top:.165em;height:.09em;border-radius:.12em .12em .04em .04em;background:linear-gradient(#fff,#eef3ff);box-shadow:0 .03em .04em rgba(0,0,0,.25);pointer-events:none}
.xmas-h .xw::after{content:"";position:absolute;left:22%;width:.07em;height:.1em;top:.24em;border-radius:0 0 .1em .1em;background:#fff;box-shadow:.45em .01em 0 -.01em #fff,.9em -.01em 0 0 #fff;pointer-events:none}
.xmas-h .acc,.xmas-h .acc .xw{color:var(--a)}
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
@media (max-width:640px){.xmas{border-radius:0}.xmas-moon{width:46px;height:46px;top:14px;right:14px}.xmas-sleigh{width:72vw;top:1%}.xmas-in{padding-top:64px}}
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
