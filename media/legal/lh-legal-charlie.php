<?php
/**
 * Plugin Name: LevanteHUB · Páginas legales de Charlie Brownie
 * Description: Crea (una sola vez) Aviso legal, Política de privacidad y Política de cookies si no existen. Datos del titular facilitados por el dueño el 2-dic-2026.
 */
if (!defined('ABSPATH')) exit;
add_action('init', function () {
    if (get_option('lh_legal_charlie_v1')) return;
    $titular = 'Luzmila Navarro Toro';
    $nif = '26888288T';
    $dir = 'Calle Calixto III, 35, bajo, 46008 Valencia';
    $mail = 'info@charliebrownie.es';
    $tel = '961 930 329';
    $p = [
      'aviso-legal' => ['Aviso legal', "<h2>Datos del titular</h2><p>En cumplimiento de la Ley 34/2002, de servicios de la sociedad de la información y de comercio electrónico (LSSI-CE), se informa de que este sitio web, charliebrownie.es, pertenece a:</p><ul><li>Titular: $titular</li><li>NIF: $nif</li><li>Domicilio: $dir</li><li>Correo electrónico: <a href=\"mailto:$mail\">$mail</a></li><li>Teléfono: $tel</li><li>Actividad: restaurante (Charlie Brownie)</li></ul><h2>Uso del sitio web</h2><p>El acceso a esta web es libre y gratuito. Quien la utiliza se compromete a hacer un uso adecuado de sus contenidos y a no emplearlos para actividades ilícitas o contrarias a la buena fe.</p><h2>Contenidos y responsabilidad</h2><p>La carta, los precios, los horarios y la información de la web son orientativos y pueden cambiar sin previo aviso. Para cualquier duda, consulta directamente con el restaurante. El titular no se hace responsable de los daños derivados de un uso indebido de la web ni de los contenidos de sitios externos enlazados.</p><h2>Propiedad intelectual</h2><p>Los textos, fotografías, logotipos y diseño de esta web pertenecen a su titular o se usan con autorización. No se permite su reproducción sin permiso expreso.</p><h2>Legislación aplicable</h2><p>Este aviso legal se rige por la legislación española. Para cualquier controversia, las partes se someten a los juzgados y tribunales de Valencia, salvo que la ley disponga otra cosa.</p>"],
      'politica-de-privacidad' => ['Política de privacidad', "<h2>Responsable del tratamiento</h2><p>$titular, NIF $nif, $dir. Correo: <a href=\"mailto:$mail\">$mail</a>. Teléfono: $tel.</p><h2>Qué datos tratamos y para qué</h2><p>Cuando haces una reserva o nos escribes (por teléfono, WhatsApp, correo o formulario), tratamos tu nombre, teléfono, correo y los datos de la reserva solo para gestionarla y responderte. No usamos tus datos para enviarte publicidad sin tu permiso.</p><h2>Base legal</h2><p>La gestión de tu reserva o consulta (artículo 6.1.b del RGPD) y, en su caso, tu consentimiento (artículo 6.1.a).</p><h2>Cuánto tiempo los guardamos</h2><p>El tiempo necesario para atender tu reserva o consulta y, después, durante los plazos que exige la ley.</p><h2>A quién se comunican</h2><p>No cedemos tus datos a terceros, salvo obligación legal. Algunos proveedores técnicos (alojamiento web, correo, WhatsApp) pueden tratarlos por cuenta nuestra con las garantías exigidas por el RGPD.</p><h2>Tus derechos</h2><p>Puedes pedir el acceso, la rectificación, la supresión, la oposición, la limitación o la portabilidad de tus datos escribiendo a <a href=\"mailto:$mail\">$mail</a>. Si crees que no se han respetado tus derechos, puedes reclamar ante la Agencia Española de Protección de Datos (www.aepd.es).</p>"],
      'politica-de-cookies' => ['Política de cookies', "<h2>Qué son las cookies</h2><p>Las cookies son pequeños archivos que una web guarda en tu navegador para funcionar o para saber cómo se usa.</p><h2>Cookies que usa esta web</h2><ul><li><strong>Técnicas:</strong> necesarias para que la web funcione (por ejemplo, recordar tu elección sobre las cookies).</li><li><strong>Analíticas (Google Analytics):</strong> nos ayudan a saber cuántas personas visitan la web y qué páginas ven, de forma agregada. Solo se activan si las aceptas.</li></ul><p>Además, usamos un contador de visitas propio que no guarda cookies ni datos que te identifiquen.</p><h2>Cómo aceptarlas o rechazarlas</h2><p>Puedes aceptar o rechazar las cookies no necesarias en el aviso que aparece al entrar, y también borrarlas o bloquearlas en la configuración de tu navegador.</p><h2>Responsable</h2><p>$titular, NIF $nif. Para cualquier duda: <a href=\"mailto:$mail\">$mail</a>.</p>"],
    ];
    foreach ($p as $slug => $d) {
        if (get_page_by_path($slug, OBJECT, 'page')) continue;
        wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $d[0], 'post_content' => $d[1], 'comment_status' => 'closed']);
    }
    update_option('lh_legal_charlie_v1', time());
}, 20);
