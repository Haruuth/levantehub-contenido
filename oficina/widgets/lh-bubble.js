/* LevanteHUB · burbuja saltarina reutilizable. Sin dependencias.
   NÚMERO: siempre el WhatsApp de LevanteHUB (34661299230), nunca el del cliente.
   Uso: <script>window.LHBubble={urls:{hy:"…",ru:"…",en:"…",es:"…"},wa:"37441620002"}</script>
        <script src="https://levantehub.es/widgets/lh-bubble.js" defer></script>
   Idioma: se toma de <html lang>. Al cerrar el mensaje el botón queda fijo, sin saltar. */
(function(){
  if(window.__lhBubble)return;window.__lhBubble=1;
  var C=window.LHBubble||{};
  var T={
    hy:{q:"Ցանկանո՞ւմ եք նման կայք, որը նաև հաճախորդներ է բերում:",go:"Տեսնել առաջարկը",wa:"Գրել WhatsApp-ով",x:"Փակել",aria:"Կայքի պատվեր",m:"Բարև, ցանկանում եմ կայք պատվիրել և իմանալ գինը:"},
    ru:{q:"Хотите такой же сайт, который приводит клиентов?",go:"Узнать подробнее",wa:"Написать в WhatsApp",x:"Закрыть",aria:"Заказать сайт",m:"Здравствуйте! Хочу заказать сайт, подскажите стоимость."},
    en:{q:"Want a website like this one, that also brings you customers?",go:"See how it works",wa:"Message on WhatsApp",x:"Close",aria:"Get a website",m:"Hi! I would like a website, can you send me a quote?"},
    es:{q:"¿Quieres una web así, que también atraiga clientes?",go:"Ver cómo funciona",wa:"Escribir por WhatsApp",x:"Cerrar",aria:"Quiero una web",m:"Hola, quiero una web y me gustaría un presupuesto."}
  };
  var l=(C.lang||document.documentElement.lang||"en").slice(0,2).toLowerCase();
  if(!T[l])l="en";var t=T[l];
  var url=(C.urls&&(C.urls[l]||C.urls.en))||"https://levantehub.es";
  var KEY="lhBubbleClosed",closed=false;
  try{closed=localStorage.getItem(KEY)==="1"}catch(e){}
  var css="#lhb{position:fixed;left:16px;bottom:84px;z-index:99998;font:15px/1.4 system-ui,-apple-system,Segoe UI,Roboto,sans-serif}"+
  "#lhb button.f{all:unset;box-sizing:border-box;width:58px;height:58px;min-width:58px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:28px;line-height:1;font-family:'Apple Color Emoji','Segoe UI Emoji','Noto Color Emoji',sans-serif;background:linear-gradient(135deg,#4f8cff,#8c5bff);box-shadow:0 8px 24px rgba(0,0,0,.35);color:#fff}"+
  "#lhb.jump button.f{animation:lhbj 1.8s ease-in-out infinite}"+
  "@keyframes lhbj{0%,60%,100%{transform:translateY(0)}70%{transform:translateY(-14px)}80%{transform:translateY(0)}88%{transform:translateY(-6px)}}"+
  "@media (prefers-reduced-motion:reduce){#lhb.jump button.f{animation:none}}"+
  "#lhb .p{position:absolute;left:0;bottom:70px;width:min(290px,calc(100vw - 32px));background:#fff;color:#111;border-radius:16px;padding:16px;box-shadow:0 12px 36px rgba(0,0,0,.35);display:none}"+
  "#lhb.open .p{display:block}"+
  "#lhb .p p{margin:0 0 12px;padding-right:18px;font-weight:600}"+
  "#lhb .p a{display:block;text-align:center;padding:12px;border-radius:12px;font-weight:800;text-decoration:none;margin-top:8px}"+
  "#lhb .p a.g{background:#4f8cff;color:#fff}#lhb .p a.w{background:#25D366;color:#073}"+
  "#lhb .p .x{position:absolute;top:6px;right:10px;border:0;background:none;font-size:20px;cursor:pointer;color:#555}"+
  "@media (max-width:700px){#lhb{bottom:84px}}";
  function init(){
    var s=document.createElement("style");s.textContent=css;document.head.appendChild(s);
    var d=document.createElement("div");d.id="lhb";d.className=closed?"":"jump";
    var wa=C.wa?'<a class="w" href="https://wa.me/'+C.wa+'?text='+encodeURIComponent(t.m)+'" rel="noopener">'+t.wa+'</a>':"";
    var go=C.urls?'<a class="g" href="'+url+'">'+t.go+' →</a>':"";
    d.innerHTML='<div class="p" role="dialog" aria-label="'+t.aria+'"><button class="x" aria-label="'+t.x+'">×</button><p>'+t.q+'</p>'+go+wa+'</div><button class="f" aria-label="'+t.aria+'" aria-expanded="false">💬</button>';
    document.body.appendChild(d);
    var f=d.querySelector(".f");
    function open(){d.classList.add("open");f.setAttribute("aria-expanded","true")}
    function close(){d.classList.remove("open","jump");f.setAttribute("aria-expanded","false");try{localStorage.setItem(KEY,"1")}catch(e){}}
    f.addEventListener("click",function(){d.classList.contains("open")?close():open()});
    d.querySelector(".x").addEventListener("click",close);
    if(!closed)setTimeout(function(){if(!d.classList.contains("open"))open()},6000);
  }
  if(document.readyState!=="loading")init();else document.addEventListener("DOMContentLoaded",init);
})();
