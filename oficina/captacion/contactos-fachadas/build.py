import json
d=json.load(open('contactos.json'))[::-1]
data=json.dumps(d,ensure_ascii=False).replace('</','<\\/')
tpl=r'''<title>Contactos de Fachadas</title>
<meta name="claude:search" content="Lista de contactos de captación de Fachadas Levante: administradores de fincas, arquitectos y otros profesionales de Valencia, cada uno con un WhatsApp y un correo de presentación listos para copiar. Se puede buscar, filtrar por tipo y marcar a quién ya se ha escrito. Parecido a un pequeño CRM o una agenda de prospección.">
<meta name="claude:viewport-fit-sides" content="cover">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600&family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{color-scheme:light dark;--bg:light-dark(#fff,#0a0d18);--ink:light-dark(#0b0d12,#eef1f8);--mute:light-dark(#555b6a,#a7aec0);--zone:light-dark(#eef2ff,#141a30);--line:light-dark(#d5dbef,#27304d);--cob:#1240e0;--ok:light-dark(#0b7a3b,#5fd38f)}
:root[data-theme=light]{color-scheme:light}:root[data-theme=dark]{color-scheme:dark}
*{box-sizing:border-box;min-width:0}
body{background:var(--bg);color:var(--ink);font:16px/1.55 Inter,system-ui,sans-serif;overflow-x:clip;margin:0}
.band{padding-block:clamp(20px,3vw,40px);padding-left:max(5vw,16px,env(safe-area-inset-left,0px));padding-right:max(5vw,16px,env(safe-area-inset-right,0px))}
header{background:var(--cob);color:#fff;margin-top:calc(-1*env(safe-area-inset-top,0px));padding-top:calc(env(safe-area-inset-top,0px) + 2rem)}
h1{font:600 clamp(30px,5vw,48px)/1.05 "Space Grotesk",system-ui,sans-serif;margin:0 0 10px}
header p{margin:0;max-width:70ch;opacity:.92}
.wrap{max-width:1240px;margin:0 auto}
.nums{display:flex;flex-wrap:wrap;gap:12px 32px;margin-top:18px}.nums b{display:block;font:600 30px/1 "Space Grotesk",sans-serif}
.bar{display:flex;flex-wrap:wrap;gap:10px;align-items:center;background:var(--zone);border-bottom:1px solid var(--line)}
input,select{font:16px Inter,sans-serif;min-height:44px;padding:8px 12px;border:1px solid var(--line);border-radius:8px;background:var(--bg);color:var(--ink)}
#q{flex:1 1 220px}
label.chk{display:flex;gap:6px;align-items:center;min-height:44px}
.list{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,360px),1fr));gap:14px}
.c{border:1px solid var(--line);border-radius:10px;padding:14px 16px;display:flex;flex-direction:column;gap:8px;background:var(--bg)}
.c.done{opacity:.55}
.c h3{margin:0;font:600 18px/1.25 "Space Grotesk",sans-serif}
.meta{color:var(--mute);font-size:14px}
.tels a{color:var(--cob);font-weight:600;margin-right:12px}
:root[data-theme=dark] .tels a{color:#8aa6ff}
@media(prefers-color-scheme:dark){:root:not([data-theme=light]) .tels a{color:#8aa6ff}}
.btns{display:flex;flex-wrap:wrap;gap:8px;margin-top:auto}
button,.b{font:600 14px Inter,sans-serif;min-height:44px;padding:8px 12px;border-radius:8px;border:1px solid var(--cob);background:var(--cob);color:#fff;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center}
button.sec{background:transparent;color:inherit;border-color:var(--line)}
button:focus-visible,a:focus-visible,input:focus-visible{outline:3px solid #ff8a00;outline-offset:2px}
details{font-size:14px}summary{cursor:pointer;color:var(--mute);min-height:32px}
pre{white-space:pre-wrap;font:14px/1.5 Inter,sans-serif;background:var(--zone);padding:10px;border-radius:8px;margin:6px 0 0}
.note{font-size:14px;color:var(--mute);max-width:80ch}
.st{font-size:13px;color:var(--ok);min-height:1em}
</style>
<header class="band"><div class="wrap">
<h1>Contactos de Fachadas Levante</h1>
<p>Todos los contactos que ha reunido Gevor, cada uno con un WhatsApp y un correo de presentación listos para copiar. Nadie ha sido contactado todavía: lo envías tú cuando quieras.</p>
<div class="nums" id="nums"></div>
</div></header>
<div class="band bar"><div class="wrap" style="display:flex;flex-wrap:wrap;gap:10px;width:100%">
<input id="q" type="search" placeholder="Buscar por nombre, barrio o municipio" aria-label="Buscar">
<select id="t" aria-label="Tipo"><option value="">Todos los tipos</option><option value="adm">Administradores de fincas</option><option value="arq">Arquitectos y técnicos</option><option value="otro">Otros</option></select>
<label class="chk"><input type="checkbox" id="hide"> Ocultar los ya contactados</label>
</div></div>
<main class="band"><div class="wrap">
<p class="note">WhatsApp solo se abre con móviles (6xx o 7xx); para los fijos copia el texto o llama con el guion. La lista no tiene correos de cada empresa: copia el correo y pégalo en el formulario o en el correo que aparezca en su web. Lo de «ya contactado» se guarda solo en este navegador.</p>
<div class="list" id="list"></div>
</div></main>
<script>
{
const D=__DATA__;
const WEB="https://fachadaslevante.es";
const kind=o=>/arquitect|aparejad|ingenier|técnic/i.test(o.tipo)?'arq':/fincas|administra/i.test(o.tipo)?'adm':'otro';
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let done={};try{done=JSON.parse(localStorage.getItem('fl-done')||'{}')}catch(e){}
const save=()=>{try{localStorage.setItem('fl-done',JSON.stringify(done))}catch(e){}};
const nm=o=>o.nombre.replace(/\s*\(.*?\)\s*/g,' ').trim();
function wa(o){const k=kind(o);
const quien=k==='arq'?'Si tenéis algún proyecto de rehabilitación que necesite trabajos en altura, lo ejecutamos con acceso vertical y coordinación de obra.':k==='adm'?'Si tenéis alguna comunidad con la fachada, el patio de luces, las bajantes o la terraza pendientes, os damos prioridad en el presupuesto y visitamos el edificio sin compromiso.':'Si tenéis algún edificio con la fachada, el patio de luces, las bajantes o la terraza pendientes, os damos prioridad en el presupuesto y visitamos sin compromiso.';
return `Hola, equipo de ${nm(o)}. Somos Fachadas Levante, de Valencia: rehabilitamos y pintamos fachadas sin andamio, con trabajos verticales. Empezamos el mismo día, normalmente sin ocupar la acera y con presupuesto por partidas listo para la junta de vecinos.\n\n${quien}\n\nPrecio orientativo en 2 minutos: ${WEB}/presupuesto-fachadas-valencia/\nTeléfono y WhatsApp: 746 069 546\n\n¡Gracias y buen día!`}
function mail(o){const k=kind(o);
const asunto=k==='arq'?'Ejecución de rehabilitaciones con trabajos verticales en Valencia':'Fachadas de vuestras comunidades sin andamio · prioridad en presupuesto';
const pag=k==='arq'?WEB+'/arquitectos-rehabilitacion-valencia/':WEB+'/administradores-de-fincas-valencia/';
const intro=k==='arq'?'Ejecutamos proyectos de rehabilitación con acceso vertical (sin andamio) y coordinación de obra, también en patios y medianeras donde el andamio no llega.':'Trabajamos habitualmente con administradores de fincas y preparamos presupuestos comparables, por partidas e informes con fotos, listos para presentar en junta.';
return `Asunto: ${asunto}\n\nHola, equipo de ${nm(o)}:\n\nSomos Fachadas Levante, empresa de Valencia especializada en rehabilitación y pintura de fachadas sin andamio, con trabajos verticales. ${intro}\n\nQué hacemos:\n· Pintura y rehabilitación de fachadas\n· Reparación de grietas y desprendimientos\n· Patios de luces\n· Cambio de bajantes sin obras en las viviendas\n· Impermeabilización de terrazas y cubiertas, y reparación de tejados\n\nPor qué sin andamio: empezamos el mismo día, normalmente sin licencia de ocupación de la vía, sin alquiler de estructura durante semanas y sin que nadie acceda a las viviendas por los balcones.\n\nA quien venga de este mensaje le damos prioridad en el presupuesto y visitamos el edificio sin compromiso.\n\nMás información: ${pag}\nTrabajos realizados: ${WEB}/trabajos-realizados/\nPrecio orientativo en 2 minutos: ${WEB}/presupuesto-fachadas-valencia/\n\nUn saludo,\nFachadas Levante\nTeléfono y WhatsApp: 746 069 546\nCarrer de Quart de les Valls, 1 · 46014 València`}
const llam="«Hola, somos Fachadas Levante: rehabilitamos fachadas sin andamio, con trabajos verticales, más rápido y molestando menos a los vecinos. ¿Tenéis alguna comunidad pendiente para la que podamos pasaros presupuesto? A vosotros os damos prioridad.» Si dicen que sí: visita gratis y el simulador de precio.";
const mob=t=>/^[67]/.test(t);
function card(o,i){const m=o.telefonos.filter(mob)[0];const w=wa(o),e=mail(o);
const tels=o.telefonos.length?o.telefonos.map(t=>`<a href="tel:+34${t}">${t.replace(/(\d{3})(\d{3})(\d{3})/,'$1 $2 $3')}</a>`).join(''):'<span class="meta">Sin teléfono en la lista (ver su ficha o tarjeta del '+esc(o.fecha)+')</span>';
const links=o.urls.map((u,j)=>`<a class="meta" href="${esc(u)}">${j?'Otra ficha':'Ficha o web'}</a>`).join(' · ');
return `<article class="c${done[o.nombre]?' done':''}" data-i="${i}">
<h3>${esc(o.nombre)}</h3><div class="meta">${esc(o.tipo)} · ${esc(o.zona||'Valencia')}</div>
<div class="tels">${tels}</div>${links?'<div>'+links+'</div>':''}
<details><summary>Ver WhatsApp</summary><pre>${esc(w)}</pre></details>
<details><summary>Ver correo</summary><pre>${esc(e)}</pre></details>
<details><summary>Guion de llamada</summary><pre>${esc(llam)}</pre></details>
<div class="btns">${m?`<a class="b" href="https://wa.me/34${m}?text=${encodeURIComponent(w)}">Abrir WhatsApp</a>`:''}<button class="sec" data-c="w">Copiar WhatsApp</button><button class="sec" data-c="e">Copiar correo</button><button class="sec" data-c="d">${done[o.nombre]?'Desmarcar':'Ya contactado'}</button></div><div class="st" aria-live="polite"></div></article>`}
const $=s=>document.querySelector(s);
function draw(){const q=$('#q').value.toLowerCase(),t=$('#t').value,h=$('#hide').checked;
$('#list').innerHTML=D.map((o,i)=>[o,i]).filter(([o])=>(!t||kind(o)===t)&&(!h||!done[o.nombre])&&(!q||(o.nombre+' '+o.zona+' '+o.tipo).toLowerCase().includes(q))).map(([o,i])=>card(o,i)).join('')||'<p>No hay contactos con ese filtro.</p>';
const n=Object.keys(done).length;
$('#nums').innerHTML=`<div><b>${D.length}</b>contactos</div><div><b>${D.filter(o=>kind(o)==='adm').length}</b>administradores de fincas</div><div><b>${D.filter(o=>o.telefonos.some(mob)).length}</b>con móvil para WhatsApp</div><div><b>${n}</b>ya contactados</div>`}
$('#list').addEventListener('click',async ev=>{const b=ev.target.closest('button');if(!b)return;const c=b.closest('.c'),o=D[c.dataset.i],st=c.querySelector('.st');
if(b.dataset.c==='d'){if(done[o.nombre])delete done[o.nombre];else done[o.nombre]=new Date().toLocaleDateString('es-ES');save();draw();return}
const txt=b.dataset.c==='w'?wa(o):mail(o);try{await navigator.clipboard.writeText(txt);st.textContent='Copiado.'}catch(e){st.textContent='No se pudo copiar: abre «Ver» y selecciona el texto.'}});
['#q','#t','#hide'].forEach(s=>$(s).addEventListener('input',draw));
draw();
}
</script>'''
open('contactos-fachadas.html','w').write(tpl.replace('__DATA__',data))
