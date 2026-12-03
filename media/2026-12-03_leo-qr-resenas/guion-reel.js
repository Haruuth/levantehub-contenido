// 3-dic-2026 · Reel de Leo (crecimiento) basado en patrones de reels que funcionan (error + QR de reseñas). Personaje de la semana (rotación).
const U='https://levantehub.es/herramientas/qr-resenas-google';
module.exports={day:'2026-12-03',slug:'leo-qr-resenas',formato:'explicacion',guia:U,
escenas:[
 {t:'r-hook',kicker:'⚠ TU MOSTRADOR',title:'Nadie te deja **reseñas**',voz_texto:'Pides reseñas y nadie las deja.',seg:3},
 {t:'r-say',title:'Si tiene que **buscarte**, lo deja para luego',body:'Y se le olvida.',voz_texto:'Si tiene que buscarte, lo deja para luego.',seg:3.2},
 {t:'r-say',title:'Ponle un **QR** en el mostrador',body:'Lo escanea y se abre tu reseña',voz_texto:'Ponle un QR en el mostrador.',seg:3.2},
 {t:'r-demo',n:'1',title:'Pega tu **enlace de reseñas**',seg:3,ui:{marco:'navegador',url:'levantehub.es/herramientas',elementos:[{id:'a',t:'campo',etiqueta:'Enlace de reseñas',valor:'g.page/tu-negocio'},{id:'b',t:'boton',texto:'Crear QR'}],acciones:[{a:'resaltar',id:'a'},{a:'clic',id:'b'}]},voz_texto:'Pega tu enlace de reseñas.'},
 {t:'r-demo',n:'2',title:'Descarga el **QR o el cartel A4**',seg:3,ui:{marco:'navegador',url:'levantehub.es/herramientas',elementos:[{id:'a',t:'boton',texto:'Descargar cartel A4'},{id:'b',t:'texto',texto:'Gratis · sin registro'}],acciones:[{a:'clic',id:'a'},{a:'resaltar',id:'b'}]},voz_texto:'Descarga el QR o el cartel.'},
 {t:'r-say',title:'Pídela a todos. **Sin regalos**',body:'Google no lo permite.',voz_texto:'Pídela a todos, sin regalos.',seg:3},
 {t:'r-cta',title:'**Mándaselo** a un amigo con negocio',btn:'QR gratis · levantehub.es',voz_texto:'Mándaselo a un amigo con negocio.',seg:3}
],
reel_caption:'«¿Nos dejas una reseña?» y nadie la deja. Pásate al QR 👇\n\nQR y cartel A4 gratis para pedir reseñas en Google, sin registro. Mándaselo a un amigo con negocio.\nhttps://levantehub.es/herramientas/qr-resenas-google\n\n#reseñasgoogle #fichadegoogle #negociolocal #valencia #LevanteHUB'
};
