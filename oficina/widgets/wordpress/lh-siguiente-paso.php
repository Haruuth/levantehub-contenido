<?php
/**
 * Plugin Name: LevanteHUB · Siguiente paso (Clarity)
 * Description: Botones de reservar o llamar donde Microsoft Clarity ve que la gente toca sin efecto o no llega al botón. Copia el botón que ya existe en la propia página (mismo diseño) y solo añade; si algo no está, no hace nada. No toca plantilla, cabecera, pie ni menús. Deshacer: borrar este archivo de mu-plugins.
 * Version: 1.7 (19-dic-2026, Clarity ALUA catering para empresas: casi nadie pasa de la primera pantalla y el botón de presupuesto quedaba justo debajo; los botones suben encima del texto y se añade «Llamar») · 1.6 (18-dic-2026, Clarity: ÚNICO reserva de eventos, los textos del precio de la zona, de los tickets y de las mesas altas llevan a su paso del formulario; Erevan Print portadas, toda la tarjeta de cada servicio lleva a pedir presupuesto) · 1.5 (17-dic-2026, Clarity ALUA portada en el móvil: la mitad no pasa del 20 %; botón «Llamar» junto a «Pedir presupuesto» en la primera pantalla) · 1.4 (16-dic-2026, mapas de calor de Clarity: ALUA menú de Navidad «Ver los platos» baja visible a la carta; La Pizca precio del Menú La Pizca lleva a reservar y «llámanos» del menú del día es enlace de llamar; Charlie Brownie portada, «Reservar una mesa» baja al formulario y botón de reservar repetido tras las especialidades; ÚNICO barra para fiestas con WhatsApp arriba y fotos que se abren en grande) · 1.3: ALUA contacto, correos de la frase como enlaces, botón de WhatsApp junto a Llamar y Enviar correo, enlaces de «Contacto directo» como botones y dirección a Google Maps) · 1.2: ALUA coffee break, cada tarjeta de opción lleva a pedir presupuesto por WhatsApp) · 1.1: botones bien alineados en el móvil · La Pizca de Sal (carta y menú del día) y Charlie Brownie (carta), con OK del dueño en el panel de métricas.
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
             . 'if(e&&e.innerHTML.indexOf("llámanos")>-1&&!e.querySelector("a[href^=tel]")){e.innerHTML=e.innerHTML.replace("llámanos","<a href=\"tel:+34652166026\" style=\"color:inherit;text-decoration:underline;font-weight:700\">llámanos</a>");}'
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
    if ($host === 'aluacatering.es' && $path === '/coffee-break-valencia/') {
        // Clarity (30 días, PC): 34 de 40 clics sin efecto, casi todos en las tarjetas de opciones y su lista; 3 en «Envíanos fecha, ubicación…».
        $js = <<<'JS'
var B=document.querySelector(".alua-cb-cta-content a.alua-btn[href*='wa.me']");var W=B?B.href.split("?")[0]:"https://wa.me/34653058456";
document.querySelectorAll(".alua-cb-format").forEach(function(c){var h=c.querySelector("h3"),b=c.querySelector(".alua-cb-format-body");if(!h||!b||c.querySelector(".lh-sp-cb"))return;var n=h.textContent.trim();var d=document.createElement("div");d.className="alua-btns lh-sp-cb";d.style.marginTop="20px";var a=document.createElement("a");a.className="alua-btn";a.href=W+"?text="+encodeURIComponent("Hola ALUA Catering, quiero presupuesto para un coffee break «"+n+"». Fecha:  Asistentes:  Ubicación: ");a.textContent="Pedir presupuesto de este";d.appendChild(a);b.appendChild(d);c.style.cursor="pointer";c.addEventListener("click",function(e){if(e.target.closest&&e.target.closest("a"))return;window.location.href=a.href;});});
if(B){var p=document.querySelector(".alua-cb-cta-content .alua-lead");var t="Envíanos fecha, ubicación, horario y número aproximado de asistentes";if(p&&!p.querySelector("a")&&p.innerHTML.indexOf(t)>-1){p.innerHTML=p.innerHTML.replace(t,"<a href=\""+B.href.replace(/"/g,"&quot;")+"\" style=\"color:inherit;text-decoration:underline;font-weight:700\">"+t+"</a>");}var k=document.querySelector(".alua-cb-cta-content .alua-kicker");if(k){k.style.cursor="pointer";k.addEventListener("click",function(){window.location.href=B.href;});}}
JS;
    }
    if ($host === 'aluacatering.es' && $path === '/contacto/') {
        // Clarity (30 días, PC): 4 de 6 clics sin efecto en los correos escritos como texto en «Escríbenos a …» y 2 de 6 en la caja «Contacto directo».
        echo '<style>.alua-contact-links{align-items:stretch!important;width:100%}.alua-contact-links a{display:block;padding:14px 16px;border:1px solid rgba(223,63,18,.35)!important;text-align:center}.alua-contact-links a:hover{background:#fff6f2}.lh-sp-dir{color:inherit;text-decoration:none;display:block}.lh-sp-dir:hover{color:#df3f12}.lh-sp-dir small{display:block;margin-top:4px;color:#df3f12;font-weight:700;font-size:.85rem}.alua-contacto-cta-copy a{color:#df3f12;font-weight:700;text-decoration:underline}</style>' . "\n";
        $js = <<<'JS'
var W="https://wa.me/34653058456";var q=document.querySelector(".alua-contacto-cta-copy");
function lk(el){if(!el||el.querySelector("a"))return;var h=el.innerHTML;["aluacatering2026@gmail.com","contacto@aluacatering.es"].forEach(function(m){h=h.split(m).join("<a href=\"mailto:"+m+"\">"+m+"</a>");});h=h.split("653 058 456").join("<a href=\"tel:+34653058456\">653 058 456</a>");el.innerHTML=h;}
lk(q);
var ac=document.querySelector(".alua-contacto-actions");if(ac&&!document.getElementById("lh-sp-wa")){var s=ac.querySelector(".alua-contacto-btn");if(s){var n=s.cloneNode(true);n.id="lh-sp-wa";n.className="alua-contacto-btn";n.href=W+"?text="+encodeURIComponent("Hola ALUA Catering, quiero presupuesto para un evento. Fecha:  Invitados:  Ubicación: ");n.target="_blank";n.rel="noopener";n.textContent="WhatsApp";ac.insertBefore(n,ac.firstChild);}}
document.querySelectorAll(".alua-horario-box").forEach(function(b){var h=b.querySelector("h2");if(!h||h.textContent.indexOf("Contacto directo")<0)return;var p=b.querySelector("p");if(p&&!p.querySelector("a")&&p.textContent.indexOf("Calixt")>-1){var a=document.createElement("a");a.className="lh-sp-dir";a.href="https://www.google.com/maps/search/?api=1&query="+encodeURIComponent("ALUA Catering, Carrer de Calixt III 35, 46008 Valencia");a.target="_blank";a.rel="noopener";a.innerHTML=p.innerHTML+"<small>Ver en Google Maps ›</small>";p.innerHTML="";p.appendChild(a);}var l=b.querySelector(".alua-contact-links");if(l&&!l.querySelector(".lh-sp-wa2")){var w=document.createElement("a");w.className="lh-sp-wa2";w.href=W;w.target="_blank";w.rel="noopener";w.textContent="💬 WhatsApp 653 058 456";l.insertBefore(w,l.children[1]||null);}});
JS;
    }
    if ($host === 'lapizcadesal.es' && $path === '/menu-la-pizca-de-sal/') {
        // Clarity (móvil, 7 días): 5 de 7 toques sin efecto en el bloque del precio (30 € por persona) y sus títulos: lo tocan como si fuera un botón.
        $js = 'var x=document.querySelector(".menu-price__box");var c=document.querySelector("a.menu-cta__button");if(x&&!document.getElementById("lh-sp-menu")){var h=c?c.getAttribute("href"):"/#reservas";var n=document.createElement("a");n.id="lh-sp-menu";n.className="menu-cta__button";n.href=h;n.textContent="Reservar este menú";n.style.cssText="margin-top:18px;width:100%;background:var(--menu-gold,#c79b54);border-color:var(--menu-gold,#c79b54);color:#17110b!important";x.appendChild(n);x.style.cursor="pointer";x.addEventListener("click",function(ev){if(ev.target.closest&&ev.target.closest("a"))return;window.location.href=h;});}';
    }
    if ($host === 'aluacatering.es' && $path === '/menu-navidad-a-domicilio-valencia/') {
        // Clarity (móvil, 7 días): «Ver los platos» se tocaba sin notar nada: el salto a la carta no se veía.
        $js = 'var t=document.getElementById("carta-navidad");document.querySelectorAll("a[href=\"#carta-navidad\"]").forEach(function(a){a.addEventListener("click",function(ev){if(!t)return;ev.preventDefault();t.scrollIntoView({behavior:"smooth",block:"start"});try{history.replaceState(null,"","#carta-navidad");}catch(z){}t.style.transition="box-shadow .4s";t.style.boxShadow="0 0 0 4px #c9a85c";setTimeout(function(){t.style.boxShadow="";},1600);});});';
    }
    if ($host === 'charliebrownie.es' && $path === '/') {
        // Clarity (móvil, 7 días): la mitad solo llega al 20 % de la portada y «Reservar una mesa» llevaba al bloque de reservas del final, muy abajo; el formulario está antes.
        $js = 'var f=document.getElementById("cute-reservar");if(f){f.style.scrollMarginTop="90px";document.querySelectorAll(".cbh-hero a[href=\"#cbh-reservas\"]").forEach(function(a){a.setAttribute("href","#cute-reservar");});document.querySelectorAll("a[href=\"#cute-reservar\"],a[href=\"https://charliebrownie.es/#cute-reservar\"]").forEach(function(a){a.addEventListener("click",function(ev){ev.preventDefault();f.scrollIntoView({behavior:"smooth",block:"start"});try{history.replaceState(null,"","#cute-reservar");}catch(z){}});});var g=document.querySelector(".cbh-hero .cbh-buttons");var w=document.querySelector("#especialidades .cbh-wrap");if(g&&w&&!document.getElementById("lh-sp-res")){var n=g.cloneNode(true);n.id="lh-sp-res";n.style.marginTop="32px";n.style.justifyContent="center";var as=n.querySelectorAll("a");if(as.length>1){as[0].className="cbh-btn cbh-btn-dark";as[1].className="cbh-btn cbh-btn-outline";as[1].style.color="inherit";as[1].style.borderColor="currentColor";}w.appendChild(n);n.querySelectorAll("a[href=\"#cute-reservar\"]").forEach(function(a){a.addEventListener("click",function(ev){ev.preventDefault();f.scrollIntoView({behavior:"smooth",block:"start"});});});}}';
    }
    if ($host === 'unicovalencia.com' && $path === '/barra-camareros-eventos-privados-valencia/') {
        // Clarity (PC, 30 días): el 57 % se va antes del 25 % de la página y pulsan las fotos de los montajes como si se abrieran.
        $js = 'var a=document.querySelector(".uv-actions");var w=document.querySelector("#preguntas-barra a.uv-btn[href*=\"wa.me\"]")||document.querySelector("a.uv-btn[href*=\"wa.me\"]")||document.querySelector("a.uv-link[href*=\"wa.me\"]");if(a&&w&&!document.getElementById("lh-sp-wa")){var n=a.querySelector(".uv-btn-outline")||a.querySelector(".uv-btn");n=n.cloneNode(true);n.id="lh-sp-wa";n.href=w.href;n.target="_blank";n.rel="noopener";n.textContent="Presupuesto por WhatsApp";a.appendChild(n);}document.querySelectorAll("#ideas-montaje figure.uv-card img").forEach(function(i){if(i.closest("a"))return;var l=document.createElement("a");l.href=i.currentSrc||i.src;l.target="_blank";l.rel="noopener";l.setAttribute("aria-label","Ver la foto en grande: "+(i.alt||""));l.style.display="block";l.style.cursor="zoom-in";i.parentNode.insertBefore(l,i);l.appendChild(i);});';
    }
    if ($host === 'aluacatering.es' && $path === '/') {
        // Clarity (móvil, 7 días): la mitad de la gente no pasa del 20 % de la portada; arriba solo había «Pedir presupuesto» por WhatsApp.
        $js = 'var g=document.querySelector(".alua-hero-copy .alua-btns");if(g&&!document.getElementById("lh-sp-tel")){var l=g.querySelector("a.alua-btn.light")||g.querySelector("a.alua-btn");if(l){var n=l.cloneNode(true);n.id="lh-sp-tel";n.className="alua-btn light";n.href="tel:+34653058456";n.removeAttribute("target");n.textContent="Llamar 653 058 456";g.appendChild(n);}}';
    }
    if ($host === 'aluacatering.es' && $path === '/catering-para-empresas-en-valencia/') {
        // Clarity (7 días hasta el 18-dic): casi nadie pasa de la primera pantalla (ven 2 de cada 10 partes) y «Pedir presupuesto por WhatsApp» quedaba justo por debajo (790 px en un móvil de 664 px; 952 px en un PC de 900 px).
        echo '<style>.alua-hero .alua-actions.lh-sp-up{margin:0 0 24px}@media(max-width:640px){.alua-hero .alua-hero__inner{padding-top:44px}}</style>' . "\n";
        $js = 'var c=document.querySelector(".alua-hero .alua-hero__content");if(c&&!document.getElementById("lh-sp-tel")){var t=c.querySelector("#alua-hero-title"),g=c.querySelector(".alua-actions");if(t&&g){g.classList.add("lh-sp-up");t.parentNode.insertBefore(g,t.nextSibling);var l=g.querySelector("a.alua-btn--light");if(l){var n=l.cloneNode(true);n.id="lh-sp-tel";n.href="tel:+34653058456";n.removeAttribute("target");n.textContent="Llamar 653 058 456";g.insertBefore(n,l);}}}';
    }
    if ($host === 'unicovalencia.com' && $path === '/reserva-unico/') {
        // Clarity (PC, 30 días): el 100 % de los clics de enfado y 11 de 13 clics sin efecto eran sobre los textos del precio de la zona y de los tickets.
        echo '<style>.ur-info ul li:nth-child(2),.ur-info ul li:nth-child(3),.ur-info ul li:nth-child(4){cursor:pointer}.ur-info ul li:nth-child(2):hover,.ur-info ul li:nth-child(3):hover,.ur-info ul li:nth-child(4):hover{text-decoration:underline}.ur-info ul li:nth-child(2)::after,.ur-info ul li:nth-child(3)::after,.ur-info ul li:nth-child(4)::after{content:" ↓";color:#b8901f;font-weight:700}.ur-sec.lh-sp-mark{outline:3px solid #E8BE55;outline-offset:6px;border-radius:10px;transition:outline-color .6s}</style>' . "\n";
        $js = <<<'JS'
function sec(t){var l=document.querySelectorAll(".ur .ur-sec .ur-lab");for(var i=0;i<l.length;i++){if(l[i].textContent.indexOf(t)>-1)return l[i].closest(".ur-sec");}return null;}
document.addEventListener("click",function(e){var li=e.target.closest&&e.target.closest(".ur-info ul li");if(!li||e.target.closest("a,button"))return;var x=li.textContent,s=null;
if(x.indexOf("Reserva de la zona")>-1)s=sec("Local");else if(x.indexOf("tickets")>-1)s=sec("Tickets");else if(x.indexOf("mesas altas")>-1)s=sec("catering");
if(!s)return;s.scrollIntoView({behavior:"smooth",block:"center"});s.classList.add("lh-sp-mark");setTimeout(function(){var n=sec(s.querySelector(".ur-lab").textContent);if(n)n.classList.remove("lh-sp-mark");},1800);});
JS;
    }
    if ($host === 'erevanprint.com') {
        // Clarity (/ru/, PC, 17-18 dic): el único clic sin efecto era en la tarjeta «Каталоги и брошюры»; solo su enlace del pie respondía.
        $js = 'document.querySelectorAll(".services article.svc").forEach(function(c){var a=c.querySelector("a.svcLink");if(!a||c.getAttribute("data-lh-sp"))return;c.setAttribute("data-lh-sp","1");c.style.cursor="pointer";c.addEventListener("click",function(e){if(e.target.closest("a,summary,details,button"))return;a.click();});});';
    }
    if ($js === '') return;
    echo '<script>(function(){function go(){try{' . $js . '}catch(x){}}if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",go);else go();})();</script>' . "\n";
}, 99);
