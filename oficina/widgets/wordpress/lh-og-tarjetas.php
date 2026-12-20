<?php
/**
 * Plugin Name: LevanteHUB · Tarjetas para compartir
 * Description: Cada página lleva su tarjeta cuadrada 800x800 (foto real del negocio, logo original y 1-2 líneas grandes) cuando se comparte por WhatsApp, Facebook o X (orden del dueño, 20-dic-2026). Las tarjetas están en oficina/widgets/wordpress/og/<web>/ del repositorio Haruuth/levantehub-contenido; este complemento las sube una sola vez a la biblioteca de medios y cambia solo las etiquetas og:image / twitter:image de Yoast. No cambia nada visible de las páginas. Para deshacer una página, borra su línea del mapa.
 * Version: 1.2 (20-dic-2026): + Charlie Brownie y La Pizca de Sal (OK del dueño en el chat)
 */
if (!defined('ABSPATH')) exit;

function lh_og_host() { return strtolower(preg_replace('/^www\./', '', parse_url(home_url(), PHP_URL_HOST))); }

function lh_og_mapa() {
    $m = [
        // MAPA-INICIO (lo escribe scripts/og/wp_clientes.py de Haruuth/levantehub-web)
        'unicovalencia.com' => [
            '/pub-en-valencia-instagram/' => ['pub-en-valencia-instagram.jpg', '71818666', 'Pub en Valencia · ÚNICO Valencia'],
            '/juego-impostor/' => ['juego-impostor.jpg', '3b3ce75b', 'Juego del impostor · ÚNICO Valencia'],
            '/terrazas-plaza-ayuntamiento-valencia-mobiliario-2026/' => ['terrazas-plaza-ayuntamiento-valencia-mobiliario-2026.jpg', '208d0eb7', 'Terrazas ayuntamiento · ÚNICO Valencia'],
            '/hojas-reclamaciones-bares-valencia/' => ['hojas-reclamaciones-bares-valencia.jpg', '7d7d3664', 'Hojas de reclamaciones · ÚNICO Valencia'],
            '/alergenos-bares-restaurantes-valencia/' => ['alergenos-bares-restaurantes-valencia.jpg', '79f78de0', 'Alérgenos en bares · ÚNICO Valencia'],
            '/agua-gratis-bares-restaurantes-valencia/' => ['agua-gratis-bares-restaurantes-valencia.jpg', 'f9d6c2c9', 'Agua gratis en bares · ÚNICO Valencia'],
            '/reservas-para-grupos-valencia/' => ['reservas-para-grupos-valencia.jpg', '7f54146b', 'Reservas para grupos · ÚNICO Valencia'],
            '/barra-camareros-eventos-privados-valencia/' => ['barra-camareros-eventos-privados-valencia.jpg', '9f2c3798', 'Camareros y barra móvil · ÚNICO Valencia'],
            '/horarios-bares-pubs-discotecas-valencia/' => ['horarios-bares-pubs-discotecas-valencia.jpg', 'db7345e6', 'Horarios de pubs · ÚNICO Valencia'],
            '/terrazas-valencia-permisos-horarios/' => ['terrazas-valencia-permisos-horarios.jpg', 'aa014447', 'Terrazas permisos · ÚNICO Valencia'],
            '/abrir-bar-valencia-licencia-declaracion-responsable/' => ['abrir-bar-valencia-licencia-declaracion-responsable.jpg', '3cf9e88b', 'Abrir un bar en Valencia · ÚNICO Valencia'],
            '/cambio-titularidad-bar-valencia/' => ['cambio-titularidad-bar-valencia.jpg', '5550beb9', 'Cambio de titularidad · ÚNICO Valencia'],
            '/musica-bares-valencia-amenizacion-permisos/' => ['musica-bares-valencia-amenizacion-permisos.jpg', '076bf5d9', 'Música en bares · ÚNICO Valencia'],
            '/derecho-admision-pubs-valencia/' => ['derecho-admision-pubs-valencia.jpg', 'bc88d808', 'Derecho de admisión · ÚNICO Valencia'],
            '/aviso-legal/' => ['aviso-legal.jpg', '56e76f07', 'Pub en Valencia · ÚNICO Valencia'],
            '/politica-de-privacidad/' => ['politica-de-privacidad.jpg', '56e76f07', 'Pub en Valencia · ÚNICO Valencia'],
            '/politica-de-cookies/' => ['politica-de-cookies.jpg', '56e76f07', 'Pub en Valencia · ÚNICO Valencia'],
            '/navidad-y-nochevieja-en-valencia/' => ['navidad-y-nochevieja-en-valencia.jpg', '0b763788', 'Navidad y nochevieja · ÚNICO Valencia'],
            '/trabaja-con-nosotros/' => ['trabaja-con-nosotros.jpg', '51e71c52', 'Trabaja con nosotros · ÚNICO Valencia'],
            '/dardos-en-valencia/' => ['dardos-en-valencia.jpg', '1215746a', 'Bar con dardos · ÚNICO Valencia'],
            '/actualidad-valencia/' => ['actualidad-valencia.jpg', 'c47ba6b5', 'Actualidad Valencia · ÚNICO Valencia'],
            '/reserva-unico/' => ['reserva-unico.jpg', '4bca9384', 'Reserva en ÚNICO · ÚNICO Valencia'],
            '/reserva-iconic/' => ['reserva-iconic.jpg', '7df20045', 'Reserva en ICONIC · ÚNICO Valencia'],
        ],
        'aluacatering.es' => [
            '/' => ['inicio.jpg', '1b728834', 'Catering en Valencia · ALUA Catering'],
            '/menu-navidad-a-domicilio-valencia/' => ['menu-navidad-a-domicilio-valencia.jpg', '2f1fdd2b', 'Menú de navidad · ALUA Catering'],
            '/catering-para-empresas-en-valencia/' => ['catering-para-empresas-en-valencia.jpg', '2861eb91', 'Catering para empresas · ALUA Catering'],
            '/catering-canapes-valencia/' => ['catering-canapes-valencia.jpg', '52d35e97', 'Bandejas de canapés · ALUA Catering'],
            '/comida-casera-para-llevar-en-valencia/' => ['comida-casera-para-llevar-en-valencia.jpg', '61b9ab56', 'Comida casera · ALUA Catering'],
            '/catering-para-bautizos-en-valencia/' => ['catering-para-bautizos-en-valencia.jpg', '85f434de', 'Catering bautizos · ALUA Catering'],
            '/eventos-corporativos-valencia/' => ['eventos-corporativos-valencia.jpg', '5897c6c6', 'Eventos corporativos · ALUA Catering'],
            '/canapes-para-eventos-valencia/' => ['canapes-para-eventos-valencia.jpg', 'f0470df9', 'Canapés para eventos · ALUA Catering'],
            '/coffee-break-valencia/' => ['coffee-break-valencia.jpg', '523e2fff', 'Coffee break · ALUA Catering'],
            '/catering-a-domicilio-en-valencia/' => ['catering-a-domicilio-en-valencia.jpg', 'ae800536', 'Catering a domicilio · ALUA Catering'],
            '/precio-catering-valencia/' => ['precio-catering-valencia.jpg', '4872402e', 'Precio del catering · ALUA Catering'],
            '/paella-a-domicilio-valencia/' => ['paella-a-domicilio-valencia.jpg', '93796bf0', 'Paella a domicilio · ALUA Catering'],
            '/catering-cumpleanos-valencia/' => ['catering-cumpleanos-valencia.jpg', '7e6d6291', 'Catering cumpleaños · ALUA Catering'],
            '/contacto/' => ['contacto.jpg', 'aea5c8b6', 'Pide tu presupuesto · ALUA Catering'],
            '/pedir-presupuesto/' => ['pedir-presupuesto.jpg', 'aea5c8b6', 'Pide tu presupuesto · ALUA Catering'],
            '/presupuesto-whatsapp/' => ['presupuesto-whatsapp.jpg', 'aea5c8b6', 'Pide tu presupuesto · ALUA Catering'],
            '/aviso-legal/' => ['aviso-legal.jpg', '1b728834', 'Catering en Valencia · ALUA Catering'],
            '/politica-de-privacidad/' => ['politica-de-privacidad.jpg', '1b728834', 'Catering en Valencia · ALUA Catering'],
            '/politica-de-cookies/' => ['politica-de-cookies.jpg', '1b728834', 'Catering en Valencia · ALUA Catering'],
        ],
        'fachadaslevante.es' => [
            '/' => ['inicio.jpg', 'f7aaba6e', 'Fachadas en Valencia · Fachadas Levante'],
            '/trabajos-verticales-o-andamios-valencia/' => ['trabajos-verticales-o-andamios-valencia.jpg', '3ab64216', '¿verticales o andamios? · Fachadas Levante'],
            '/ite-valencia-informe-evaluacion-edificio/' => ['ite-valencia-informe-evaluacion-edificio.jpg', '9a5dbb4e', 'ITE en Valencia · Fachadas Levante'],
            '/contacto/' => ['contacto.jpg', 'f53f76b4', 'Hablemos de tu edificio · Fachadas Levante'],
            '/presupuesto-fachadas-valencia/' => ['presupuesto-fachadas-valencia.jpg', 'faa07af1', 'Calcula el precio · Fachadas Levante'],
            '/trabajos-realizados/' => ['trabajos-realizados.jpg', '7d513f0c', 'Trabajos realizados · Fachadas Levante'],
            '/guias/' => ['guias.jpg', '748a218f', 'Guías de fachadas · Fachadas Levante'],
            '/reparacion-de-bajantes-sin-obras-valencia/' => ['reparacion-de-bajantes-sin-obras-valencia.jpg', '769ad48c', 'Cambio de bajantes · Fachadas Levante'],
            '/rehabilitacion-patios-de-luces-valencia/' => ['rehabilitacion-patios-de-luces-valencia.jpg', '68203dfe', 'Patios de luces · Fachadas Levante'],
            '/impermeabilizacion-de-terrazas-valencia/' => ['impermeabilizacion-de-terrazas-valencia.jpg', '26992343', 'Impermeabilización de terrazas · Fachadas Levante'],
            '/arquitectos-rehabilitacion-valencia/' => ['arquitectos-rehabilitacion-valencia.jpg', 'bed899a1', 'Rehabilitación para arquitectos · Fachadas Levante'],
            '/administradores-de-fincas-valencia/' => ['administradores-de-fincas-valencia.jpg', 'ad9cce97', 'Administradores de fincas · Fachadas Levante'],
            '/reparacion-de-tejados-valencia/' => ['reparacion-de-tejados-valencia.jpg', '59bf0245', 'Reparación de tejados · Fachadas Levante'],
            '/reformas-y-restauracion-valencia/' => ['reformas-y-restauracion-valencia.jpg', 'adbffe29', 'Restauración de fachadas · Fachadas Levante'],
            '/servicios-de-trabajos-verticales-en-valencia/' => ['servicios-de-trabajos-verticales-en-valencia.jpg', '9b31d085', 'Trabajos verticales · Fachadas Levante'],
            '/limpieza-de-fachadas-valencia/' => ['limpieza-de-fachadas-valencia.jpg', 'fd9b901c', 'Limpieza de fachadas · Fachadas Levante'],
            '/pintura-de-fachadas-valencia/' => ['pintura-de-fachadas-valencia.jpg', 'f400654f', 'Pintura de fachadas · Fachadas Levante'],
            '/reparacion-de-grietas-valencia/' => ['reparacion-de-grietas-valencia.jpg', '8cc42d2c', 'Reparación de grietas · Fachadas Levante'],
            '/rehabilitacion-de-edificios-valencia/' => ['rehabilitacion-de-edificios-valencia.jpg', 'fe86611e', 'Rehabilitación de edificios · Fachadas Levante'],
            '/revestimiento-de-fachadas-valencia/' => ['revestimiento-de-fachadas-valencia.jpg', 'c646a605', 'Reparación de monocapa · Fachadas Levante'],
            '/aviso-legal/' => ['aviso-legal.jpg', 'f7aaba6e', 'Fachadas en Valencia · Fachadas Levante'],
            '/politica-de-privacidad/' => ['politica-de-privacidad.jpg', 'f7aaba6e', 'Fachadas en Valencia · Fachadas Levante'],
            '/politica-de-cookies/' => ['politica-de-cookies.jpg', 'f7aaba6e', 'Fachadas en Valencia · Fachadas Levante'],
        ],
        'charliebrownie.es' => [
            '/' => ['inicio.jpg', 'a31a069e', 'Cocina fusión · Charlie Brownie'],
            '/reservar/' => ['reservar.jpg', '1ea30cbd', 'Reserva tu mesa · Charlie Brownie'],
            '/contacto/' => ['contacto.jpg', 'e6b980df', 'Contacto y reservas · Charlie Brownie'],
            '/carta/' => ['carta.jpg', '05f5063b', 'Nuestra carta · Charlie Brownie'],
            '/menu-del-dia-valencia/' => ['menu-del-dia-valencia.jpg', '9d109101', 'Menú del día · Charlie Brownie'],
            '/menu-grupos-valencia/' => ['menu-grupos-valencia.jpg', 'b053a018', 'Menú para grupos · Charlie Brownie'],
            '/que-comer-charlie-brownie-valencia/' => ['que-comer-charlie-brownie-valencia.jpg', '1ac614eb', 'Qué pedir en charlie · Charlie Brownie'],
            '/aviso-legal/' => ['aviso-legal.jpg', '2e099afd', 'Cocina fusión · Charlie Brownie'],
            '/politica-de-privacidad/' => ['politica-de-privacidad.jpg', '2e099afd', 'Cocina fusión · Charlie Brownie'],
            '/politica-de-cookies/' => ['politica-de-cookies.jpg', '2e099afd', 'Cocina fusión · Charlie Brownie'],
        ],
        'lapizcadesal.es' => [
            '/' => ['inicio.jpg', 'ecaa1202', 'La pizca de sal · La Pizca de Sal'],
            '/menu-del-dia-valencia/' => ['menu-del-dia-valencia.jpg', '9cb03fc5', 'Menú del día · La Pizca de Sal'],
            '/reserva-directa/' => ['reserva-directa.jpg', '7feb2705', 'Reserva tu mesa · La Pizca de Sal'],
            '/reservar-mesa-restaurante-valencia/' => ['reservar-mesa-restaurante-valencia.jpg', '7feb2705', 'Reserva tu mesa · La Pizca de Sal'],
            '/comidas-y-cenas-de-empresa/' => ['comidas-y-cenas-de-empresa.jpg', '0e117297', 'Comidas y cenas de empresa · La Pizca de Sal'],
            '/menu-la-pizca-de-sal/' => ['menu-la-pizca-de-sal.jpg', 'a06a129d', 'Nuestro menú · La Pizca de Sal'],
            '/carta-de-vinos/' => ['carta-de-vinos.jpg', 'c0690559', 'Carta de vinos · La Pizca de Sal'],
            '/carta/' => ['carta.jpg', 'ed08627d', 'Nuestra carta · La Pizca de Sal'],
            '/arroces-valencia-centro/' => ['arroces-valencia-centro.jpg', '482485c9', 'Arroces en Valencia · La Pizca de Sal'],
            '/aviso-legal/' => ['aviso-legal.jpg', 'ecaa1202', 'La pizca de sal · La Pizca de Sal'],
            '/politica-de-privacidad/' => ['politica-de-privacidad.jpg', 'ecaa1202', 'La pizca de sal · La Pizca de Sal'],
            '/politica-de-cookies/' => ['politica-de-cookies.jpg', 'ecaa1202', 'La pizca de sal · La Pizca de Sal'],
        ],
        // MAPA-FIN
    ];
    return $m[lh_og_host()] ?? [];
}

function lh_og_ruta() {
    $p = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    $p = '/' . trim((string) $p, '/') . '/';
    return $p === '//' ? '/' : $p;
}

// La tarjeta de la página que se está viendo (o null si no tiene, o si aún no está en la biblioteca de medios).
function lh_og_actual() {
    static $r = false;
    if ($r !== false) return $r;
    $r = null;
    if (is_admin() || is_feed() || is_404()) return $r;
    $m = lh_og_mapa(); $p = lh_og_ruta();
    if (!isset($m[$p])) return $r;
    list($f, $h, $alt) = $m[$p];
    $ids = get_option('lh_og_ids', []);
    $id = (int) ($ids[$f . '@' . $h] ?? 0);
    $url = $id ? wp_get_attachment_url($id) : '';
    if (!$url) return $r;
    $r = ['url' => set_url_scheme($url, 'https'), 'alt' => $alt];
    return $r;
}

// Sube a la biblioteca de medios las tarjetas que faltan (máx. 8 por llamada). GET/POST /wp-json/lh-og/v1/sincronizar
function lh_og_sincronizar() {
    $m = lh_og_mapa(); $ids = get_option('lh_og_ids', []);
    $hechas = []; $errores = []; $faltan = 0; $n = 0;
    $vistos = [];
    foreach ($m as $ruta => $v) {
        list($f, $h, $alt) = $v; $k = $f . '@' . $h;
        if (isset($vistos[$k])) continue; $vistos[$k] = 1;
        if (!empty($ids[$k]) && wp_get_attachment_url((int) $ids[$k])) continue;
        if ($n >= 8) { $faltan++; continue; }
        $n++;
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $u = 'https://raw.githubusercontent.com/Haruuth/levantehub-contenido/main/oficina/widgets/wordpress/og/' . lh_og_host() . '/' . rawurlencode($f) . '?v=' . $h;
        $tmp = download_url($u, 30);
        if (is_wp_error($tmp)) { $errores[$f] = $tmp->get_error_message(); continue; }
        $id = media_handle_sideload(['name' => 'tarjeta-' . pathinfo($f, PATHINFO_FILENAME) . '-' . $h . '.jpg', 'tmp_name' => $tmp], 0, $alt);
        if (is_wp_error($id)) { @unlink($tmp); $errores[$f] = $id->get_error_message(); continue; }
        update_post_meta($id, '_wp_attachment_image_alt', $alt);
        $ids[$k] = $id; update_option('lh_og_ids', $ids, false);
        $hechas[$f] = wp_get_attachment_url($id);
    }
    if ($hechas) {
        wp_cache_flush(); do_action('litespeed_purge_all');
        if (class_exists('autoptimizeCache')) autoptimizeCache::clearall();
    }
    return ['ok' => empty($errores), 'subidas' => $hechas, 'errores' => $errores, 'faltan' => $faltan, 'en_mapa' => count($vistos)];
}
add_action('rest_api_init', function () {
    register_rest_route('lh-og/v1', '/sincronizar', ['methods' => ['GET', 'POST'], 'permission_callback' => '__return_true', 'callback' => 'lh_og_sincronizar']);
});

// Yoast: quita su og:image / twitter:image / twitter:card solo en las páginas con tarjeta lista.
add_filter('wpseo_frontend_presenters', function ($p) {
    if (!lh_og_actual() || !is_array($p)) return $p;
    return array_values(array_filter($p, function ($x) {
        return !preg_match('/\\\\(Open_Graph|Twitter)\\\\(Image_Presenter|Card_Presenter)$/', get_class($x));
    }));
});
add_action('wp_head', function () {
    $t = lh_og_actual();
    if (!$t) return;
    $u = esc_url($t['url']); $a = esc_attr($t['alt']);
    echo "\n<!-- LevanteHUB · tarjeta para compartir -->\n";
    echo '<meta property="og:image" content="' . $u . '" />' . "\n";
    echo '<meta property="og:image:secure_url" content="' . $u . '" />' . "\n";
    echo '<meta property="og:image:width" content="800" />' . "\n";
    echo '<meta property="og:image:height" content="800" />' . "\n";
    echo '<meta property="og:image:type" content="image/jpeg" />' . "\n";
    echo '<meta property="og:image:alt" content="' . $a . '" />' . "\n";
    echo '<meta name="twitter:card" content="summary" />' . "\n";
    echo '<meta name="twitter:image" content="' . $u . '" />' . "\n";
}, 99);
