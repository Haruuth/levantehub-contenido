/* LevanteHUB · botón «Web creada por LevanteHUB» + botón de contacto propio de cada web. Sin dependencias.
   (4-dic-2026) Para que nadie confunda a LevanteHUB con la empresa de la web:
   - El botón de LevanteHUB va QUIETO abajo a la IZQUIERDA y dice claramente que la web la ha hecho LevanteHUB.
   - El contacto de la empresa (su WhatsApp o teléfono) va abajo a la DERECHA y se mueve (pulso), para que se vea que el contacto es ese.
     Si la web ya tiene su propio botón flotante de WhatsApp/llamar, se le añade el pulso; si no tiene, se crea uno con su número.
   NÚMERO de LevanteHUB: siempre 34661299230 (C.wa). El número de la empresa se toma de los enlaces wa.me / tel: de la propia web
   (o de C.own = "34XXXXXXXXX" si se quiere fijar a mano).
   Uso: <script>window.LHBubble={wa:"34661299230",lang:"es"}</script>
        <script src="https://cdn.jsdelivr.net/gh/Haruuth/levantehub-contenido@main/oficina/widgets/lh-bubble.js" defer></script>
   Idioma: C.lang o <html lang>. Al cerrar el mensaje de LevanteHUB ya no se abre solo. */
(function(){
  if(window.__lhBubble)return;window.__lhBubble=1;
  var C=window.LHBubble||{};
  var LH=String(C.wa||"34661299230").replace(/\D/g,"");
  var host=location.hostname.replace(/^www\./,"");
  var T={
    hy:{tag:"Կայքը ստեղծել է LevanteHUB-ը",q:"Ցանկանո՞ւմ եք նման կայք Ձեր բիզնեսի համար:",go:"Տեսնել առաջարկը",wa:"Պատվիրել կայք LevanteHUB-ից",x:"Փակել",aria:"LevanteHUB — կայքի պատվեր",m:"Բարև LevanteHUB, տեսա "+host+" կայքը և ուզում եմ նման կայք իմ բիզնեսի համար:",own:"Գրեք մեզ",call:"Զանգահարել"},
    ru:{tag:"Сайт создан LevanteHUB",q:"Хотите такой же сайт для своего бизнеса?",go:"Узнать подробнее",wa:"Заказать сайт у LevanteHUB",x:"Закрыть",aria:"LevanteHUB — заказать сайт",m:"Здравствуйте, LevanteHUB! Я увидел сайт "+host+" и хочу такой же сайт для своего бизнеса.",own:"Напишите нам",call:"Позвонить"},
    en:{tag:"Website made by LevanteHUB",q:"Want a website like this for your own business?",go:"See how it works",wa:"Ask LevanteHUB for my website",x:"Close",aria:"LevanteHUB — get a website",m:"Hi LevanteHUB! I saw the website "+host+" and I would like a website like this for my business.",own:"Message us",call:"Call us"},
    es:{tag:"Web creada por LevanteHUB",q:"¿Quieres una web así para tu negocio?",go:"Ver cómo funciona",wa:"Pedir mi web a LevanteHUB",x:"Cerrar",aria:"LevanteHUB — pedir una web",m:"Hola LevanteHUB, he visto la web "+host+" y quiero una web así para mi negocio.",own:"Escríbenos",call:"Llámanos"}
  };
  var l=(C.lang||document.documentElement.lang||"en").slice(0,2).toLowerCase();
  if(!T[l])l="en";var t=T[l];
  var url=(C.urls&&(C.urls[l]||C.urls.en))||"";
  var LOGO=C.logo||"https://cdn.jsdelivr.net/gh/Haruuth/levantehub-contenido@0fa9959079ec9cfdbdb0c742acfef67ea2e96b7d/oficina/widgets/lh-logo.png";
  var KEY="lhBubbleClosed",closed=false;
  try{closed=localStorage.getItem(KEY)==="1"}catch(e){}
  var css=
  /* LevanteHUB: abajo a la izquierda, quieto */
  "#lhb{position:fixed;left:16px;bottom:20px;z-index:99998;font:15px/1.4 system-ui,-apple-system,Segoe UI,Roboto,sans-serif}"+
  "#lhb button.f{all:unset;box-sizing:border-box;display:flex;align-items:center;gap:8px;height:44px;padding:0 12px 0 4px;border-radius:999px;cursor:pointer;background:#fff;color:#111;border:1px solid rgba(0,0,0,.1);box-shadow:0 6px 18px rgba(0,0,0,.25);font:600 12px/1.2 system-ui,-apple-system,Segoe UI,Roboto,sans-serif}"+
  "#lhb button.f img{width:36px;height:36px;border-radius:50%;display:block;pointer-events:none}"+
  "#lhb button.f span{max-width:150px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}"+
  "@media (max-width:700px){#lhb button.f span{display:none}#lhb button.f{padding:0 4px}}"+
  "#lhb .p{position:absolute;left:0;bottom:56px;width:min(290px,calc(100vw - 32px));background:#fff;color:#111;border-radius:16px;padding:16px;box-shadow:0 12px 36px rgba(0,0,0,.35);display:none}"+
  "#lhb.open .p{display:block}"+
  "#lhb .p small{display:block;margin:0 0 6px;padding-right:18px;font-size:12px;font-weight:700;color:#4f8cff;text-transform:uppercase;letter-spacing:.03em}"+
  "#lhb .p p{margin:0 0 12px;padding-right:18px;font-weight:600}"+
  "#lhb .p a{display:block;text-align:center;padding:12px;border-radius:12px;font-weight:800;text-decoration:none;margin-top:8px}"+
  "#lhb .p a.g{background:#eef3ff;color:#1d4ed8}#lhb .p a.w{background:#4f8cff;color:#fff}"+
  "#lhb .p .x{position:absolute;top:6px;right:10px;border:0;background:none;font-size:20px;cursor:pointer;color:#555}"+
  /* Contacto de la empresa: abajo a la derecha, con movimiento */
  "#lhown{all:unset;box-sizing:border-box;position:fixed;right:16px;bottom:24px;z-index:99997;width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;background:#25D366;color:#fff;box-shadow:0 8px 24px rgba(0,0,0,.3)}"+
  "#lhown svg{width:32px;height:32px;fill:#fff;display:block}"+
  "#lhown.tel{background:#0f766e}"+
  "#lhown b{position:absolute;right:68px;top:50%;transform:translateY(-50%);background:#fff;color:#111;font:700 13px/1 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;padding:8px 10px;border-radius:10px;white-space:nowrap;box-shadow:0 4px 14px rgba(0,0,0,.2)}"+
  ".lh-pulse{animation:lhpulse 2.2s ease-out infinite!important}"+
  "#lhown.lh-pulse{animation:lhpulse 2.2s ease-out infinite,lhwig 6s ease-in-out infinite!important}"+
  "@keyframes lhpulse{0%{box-shadow:0 0 0 0 rgba(37,211,102,.6),0 8px 24px rgba(0,0,0,.3)}70%{box-shadow:0 0 0 16px rgba(37,211,102,0),0 8px 24px rgba(0,0,0,.3)}100%{box-shadow:0 0 0 0 rgba(37,211,102,0),0 8px 24px rgba(0,0,0,.3)}}"+
  "@keyframes lhwig{0%,88%,100%{transform:rotate(0)}90%{transform:rotate(-12deg)}93%{transform:rotate(10deg)}96%{transform:rotate(-6deg)}}"+
  "@media (prefers-reduced-motion:reduce){.lh-pulse,#lhown.lh-pulse{animation:none!important}}";
  var WA_ICON='<svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3C8.8 3 3 8.7 3 15.8c0 2.5.7 4.9 2 7L3 29l6.4-2c2 1.1 4.3 1.7 6.6 1.7 7.2 0 13-5.7 13-12.8S23.2 3 16 3zm0 23.4c-2.1 0-4.1-.6-5.8-1.7l-.4-.2-3.8 1.2 1.2-3.7-.3-.4c-1.2-1.8-1.8-3.8-1.8-5.9C5.1 10 10 5.3 16 5.3S26.9 10 26.9 15.8 22 26.4 16 26.4zm6-7.9c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.4-.5-2.6-1.6-1-.9-1.6-1.9-1.8-2.2-.2-.3 0-.5.1-.7l.5-.6c.2-.2.2-.4.3-.6.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.1-1.2 2.7s1.2 3.1 1.4 3.4c.2.2 2.4 3.6 5.7 5 .8.3 1.4.5 1.9.7.8.3 1.5.2 2.1.1.6-.1 1.9-.8 2.2-1.5.3-.7.3-1.4.2-1.5-.1-.2-.3-.3-.6-.4z"/></svg>';
  var TEL_ICON='<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>';

  function num(h){var m=/(?:wa\.me\/|api\.whatsapp\.com\/send\/?\?(?:[^#]*&)?phone=|whatsapp:\/\/send\?(?:[^#]*&)?phone=)\+?(\d{7,15})/i.exec(h||"");return m?m[1]:""}
  function isContact(a){var h=a.getAttribute("href")||"";if(/^tel:/i.test(h))return true;var n=num(h);return !!n&&n!==LH}
  function ownNumbers(){
    var wa="",tel="";
    if(C.own)wa=String(C.own).replace(/\D/g,"");
    /* WhatsApp de cada negocio por si la página no lo enlaza (p. ej. artículos del blog) */
    var KNOWN={"charliebrownie.es":"34961930329","lapizcadesal.es":"34652166026","fachadaslevante.es":"34746069546","unicovalencia.com":"34637030809","aluacatering.es":"34653058456","erevanprint.com":"37441620002"};
    if(!wa&&KNOWN[host])wa=KNOWN[host];
    var as=document.querySelectorAll('a[href*="wa.me/"],a[href*="whatsapp.com/send"],a[href^="whatsapp:"],a[href^="tel:"]');
    for(var i=0;i<as.length;i++){var a=as[i];if(a.closest("#lhb,#lhown"))continue;var h=a.getAttribute("href")||"";
      if(!wa){var n=num(h);if(n&&n!==LH)wa=n}
      if(!tel&&/^tel:/i.test(h)){var tn=h.replace(/^tel:/i,"").replace(/[^\d+]/g,"");if(tn.replace(/\D/g,"").slice(-9)!==LH.slice(-9))tel=tn}}
    if(!wa){ /* número de WhatsApp usado por formularios de reserva (en scripts de la propia web) */
      var re=/wa\.me\/\+?(\d{7,15})/g,m,html=document.documentElement.innerHTML;
      while((m=re.exec(html))){if(m[1]!==LH){wa=m[1];break}}}
    return{wa:wa,tel:tel};
  }
  function isFixed(el){for(var e=el;e&&e!==document.body;e=e.parentElement){var p=getComputedStyle(e).position;if(p==="fixed"||p==="sticky")return true}return false}
  function visible(el){var r=el.getBoundingClientRect();if(!r.width||!r.height)return false;var s=getComputedStyle(el);return s.visibility!=="hidden"&&s.display!=="none"&&+s.opacity!==0}
  /* Botones flotantes de contacto que la web ya tiene (WhatsApp/llamar/joinchat) */
  function floatingContacts(){
    var out=[],seen=[];
    var as=document.querySelectorAll('a[href*="wa.me/"],a[href*="whatsapp.com/send"],a[href^="whatsapp:"],a[href^="tel:"],.joinchat__button');
    for(var i=0;i<as.length;i++){var a=as[i];if(a.closest("#lhb,#lhown,#lhnov"))continue;
      if(a.tagName==="A"&&!isContact(a))continue;
      if(!visible(a)||!isFixed(a))continue;
      var r=a.getBoundingClientRect();if(r.top<innerHeight*.5)continue; /* solo los de abajo (no la cabecera) */
      if(seen.indexOf(a)<0){seen.push(a);out.push(a)}}
    return out;
  }
  /* Pie «Desarrollado por LevanteHUB» traducido al idioma de la página (en español se deja igual) */
  var FT={
    hy:{by:"Մշակվել է՝",sub:"Վեբ դիզայն և տեղային SEO · Վալենսիա, Իսպանիա",q:"Ստանալ գնառաջարկ",d:"Անվճար կայքի ստուգում"},
    ru:{by:"Разработано",sub:"Веб-дизайн и локальное SEO · Валенсия, Испания",q:"Запросить цену",d:"Бесплатная проверка сайта"},
    en:{by:"Developed by",sub:"Web design and local SEO · Valencia, Spain",q:"Get a quote",d:"Free website check"}
  };
  function footer(){
    var ft=FT[l];if(!ft)return;
    var boxes=document.querySelectorAll(".levantehub-credito");
    for(var i=0;i<boxes.length;i++){var b=boxes[i];
      var p=b.querySelector("p");
      if(p)for(var n=p.firstChild;n;n=n.nextSibling){if(n.nodeType===3&&/Desarrollado por/.test(n.nodeValue)){n.nodeValue=n.nodeValue.replace("Desarrollado por",ft.by);break}}
      var sp=p&&p.querySelector("span");if(sp&&/Valencia/.test(sp.textContent))sp.textContent=ft.sub;
      var as=b.querySelectorAll("a");
      for(var j=0;j<as.length;j++){var h=as[j].getAttribute("href")||"";
        if(/\/contacto/.test(h))as[j].textContent=ft.q;
        else if(/\/diagnostico/.test(h))as[j].textContent=ft.d;}
    }
  }
  /* Que no se solapen con nada: selector de idiomas, avisos de WhatsApp de la web, barras de abajo, campanita… */
  var OURS="#lhb,#lhown";
  function obstacles(withNov){
    var out=[],all=document.body.getElementsByTagName("*");
    for(var i=0;i<all.length;i++){var e=all[i];
      if(e.offsetParent!==null||e.closest(OURS))continue;
      if(!withNov&&e.closest("#lhnov"))continue;
      var st=getComputedStyle(e);if(st.position!=="fixed"||st.display==="none"||st.visibility==="hidden"||+st.opacity===0)continue;
      var r=e.getBoundingClientRect();if(r.width<8||r.height<8)continue;
      if(r.bottom<innerHeight*.4||r.height>innerHeight*.45)continue;
      if((r.height>120||r.width>innerWidth*.5)&&/cookie|cmplz|consent|gdpr/i.test((e.id||"")+" "+(typeof e.className==="string"?e.className:"")))continue; /* banners de cookies grandes (temporales) no cuentan; el iconito sí */
      out.push(r)}
    var bl=document.querySelector("#lhnov .bell");if(bl){var br=bl.getBoundingClientRect();if(br.width)out.push(br)} /* campanita de novedades */
    if(withNov){var nb=document.querySelector("#lhnov .b");if(nb){var rr=nb.getBoundingClientRect();if(rr.width)out.push(rr)}}
    return out;
  }
  function hit(a,b){return !(a.right<=b.left||a.left>=b.right||a.bottom<=b.top||a.top>=b.bottom)}
  function place(el,base,obs){
    var w=el.getBoundingClientRect(),h=w.height,b=base;
    for(var n=0;n<8;n++){var me={left:w.left-4,right:w.right+4,top:innerHeight-b-h-4,bottom:innerHeight-b+4},moved=false;
      for(var i=0;i<obs.length;i++){if(hit(me,obs[i])){b=Math.ceil(innerHeight-obs[i].top+10);moved=true;break}}
      if(!moved)break}
    if(b>innerHeight*.6)b=base;
    el.style.bottom=b+"px";
  }
  function init(){
    footer();
    var s=document.createElement("style");s.textContent=css;document.head.appendChild(s);
    /* 1) LevanteHUB a la izquierda */
    var d=document.createElement("div");d.id="lhb";
    var wa='<a class="w" href="https://wa.me/'+LH+'?text='+encodeURIComponent(t.m)+'" target="_blank" rel="noopener">'+t.wa+'</a>';
    var go=url?'<a class="g" href="'+url+'">'+t.go+' →</a>':"";
    d.innerHTML='<div class="p" role="dialog" aria-label="'+t.aria+'"><button class="x" aria-label="'+t.x+'">×</button><small>'+t.tag+'</small><p>'+t.q+'</p>'+go+wa+'</div><button class="f" aria-label="'+t.aria+'" aria-expanded="false"><img src="'+LOGO+'" width="36" height="36" alt=""><span>'+t.tag+'</span></button>';
    document.body.appendChild(d);
    var f=d.querySelector(".f");
    function open(){d.classList.add("open");f.setAttribute("aria-expanded","true")}
    function close(){d.classList.remove("open");f.setAttribute("aria-expanded","false");try{localStorage.setItem(KEY,"1")}catch(e){}}
    f.addEventListener("click",function(){d.classList.contains("open")?close():open()});
    d.querySelector(".x").addEventListener("click",close);
    function popupClash(){var pp=d.querySelector(".p");if(!d.classList.contains("open"))return false;var r=pp.getBoundingClientRect(),o=obstacles(true);for(var i=0;i<o.length;i++)if(hit(r,o[i]))return true;return false}
    if(!closed)setTimeout(function(){if(d.classList.contains("open"))return;open();if(popupClash()){d.classList.remove("open");f.setAttribute("aria-expanded","false")}},12000);
    /* 2) Contacto de la empresa a la derecha, con movimiento */
    var made=null;
    function own(){
      var fl=floatingContacts();
      if(fl.length){for(var i=0;i<fl.length;i++)fl[i].classList.add("lh-pulse");if(made){made.remove();made=null}return}
      if(made)return;
      var n=ownNumbers();if(!n.wa&&!n.tel)return;
      made=document.createElement("a");made.id="lhown";made.className="lh-pulse"+(n.wa?"":" tel");
      made.href=n.wa?"https://wa.me/"+n.wa:"tel:"+n.tel;
      if(n.wa){made.target="_blank";made.rel="noopener"}
      made.setAttribute("aria-label",n.wa?t.own:t.call);
      made.innerHTML=(n.wa?WA_ICON:TEL_ICON)+'<b>'+(n.wa?t.own:t.call)+'</b>';
      document.body.appendChild(made);
      setTimeout(function(){var b=made&&made.querySelector("b");if(b)b.style.display="none"},8000);
    }
    /* esperar a que carguen los botones de plugins (joinchat, etc.) antes de crear uno propio */
    function layout(){var o=obstacles(false);place(d,20,o);if(made)place(made,24,o);if(popupClash()){d.classList.remove("open");f.setAttribute("aria-expanded","false")}}
    layout();setInterval(layout,900);addEventListener("resize",layout);
    setTimeout(own,2500);var k=0,iv=setInterval(function(){own();if(++k>8)clearInterval(iv)},3000);
  }
  if(document.readyState!=="loading")init();else document.addEventListener("DOMContentLoaded",init);
})();
