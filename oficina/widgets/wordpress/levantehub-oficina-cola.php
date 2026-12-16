<?php
/**
 * Plugin Name: LevanteHUB · Cola de órdenes de la oficina
 * Version: 1.5 (16-dic-2026): «guardar» acepta «padre» (página madre, p. ej. /ru/ o /en/ en Erevan Print) y «plantilla» (solo default, elementor_header_footer o elementor_canvas).
 * Version 1.4 (6-dic-2026): añade «menu_anadir» (un enlace nuevo en los menús, sin tocar el resto) y «menu_quitar».
 * Version 1.3: «reemplazar» ya no rompe Elementor: dentro de _elementor_data busca y pone el texto en formato JSON, y si el resultado no es JSON válido no lo guarda.
 * Version 1.2: añade «actualizar_archivo»: la oficina puede actualizar sola este archivo y los demás complementos de LevanteHUB (levantehub-*.php, lh-*.php) desde oficina/widgets/wordpress/, sin cPanel.
 * Version 1.1: «meta» (ocultar de Google / ocultar el título de la plantilla) y «redireccion».
 * Description: La oficina de agentes deja órdenes (publicar artículo, arreglar un enlace, limpiar caché) en el repositorio Haruuth/levantehub-contenido, archivo oficina/wordpress/<web>.json. Esta web las lee de GitHub y las ejecuta. Sin claves: solo quien puede escribir en ese repositorio puede dar órdenes.
 */
if (!defined('ABSPATH')) exit;

function lh_cola_host() { return preg_replace('/^www\./', '', parse_url(home_url(), PHP_URL_HOST)); }

function lh_cola_get($path) {
	$u = 'https://raw.githubusercontent.com/Haruuth/levantehub-contenido/main/' . str_replace('%2F', '/', rawurlencode($path));
	$r = wp_remote_get($u, ['timeout' => 20, 'headers' => ['User-Agent' => 'levantehub-oficina', 'Cache-Control' => 'no-cache']]);
	if (is_wp_error($r) || wp_remote_retrieve_response_code($r) !== 200) return null;
	return wp_remote_retrieve_body($r);
}

function lh_cola_out($p) {
	return ['id' => $p->ID, 'tipo' => $p->post_type, 'estado' => $p->post_status, 'slug' => $p->post_name, 'titulo' => $p->post_title, 'link' => get_permalink($p)];
}

function lh_cola_purge() {
	wp_cache_flush(); do_action('litespeed_purge_all');
	if (class_exists('autoptimizeCache')) autoptimizeCache::clearall();
	if (class_exists('\\Elementor\\Plugin')) \Elementor\Plugin::$instance->files_manager->clear_cache();
}

function lh_cola_ejecutar($o) {
	$a = $o['accion'] ?? '';
	if ($a === 'guardar') {
		$c = $o['contenido'] ?? null;
		if (!empty($o['contenido_archivo'])) { $c = lh_cola_get($o['contenido_archivo']); if ($c === null) return ['ok' => false, 'error' => 'No se pudo leer ' . $o['contenido_archivo']]; }
		$d = ['post_type' => $o['tipo'] ?? 'post', 'post_status' => $o['estado'] ?? 'publish', 'comment_status' => 'closed', 'ping_status' => 'closed'];
		if (!empty($o['post_id'])) $d['ID'] = (int) $o['post_id'];
		if (isset($o['titulo'])) $d['post_title'] = $o['titulo'];
		if ($c !== null) $d['post_content'] = $c;
		if (isset($o['slug'])) $d['post_name'] = $o['slug'];
		if (isset($o['extracto'])) $d['post_excerpt'] = $o['extracto'];
		if (isset($o['padre'])) $d['post_parent'] = (int) $o['padre'];
		if (isset($o['plantilla']) && in_array($o['plantilla'], ['default', 'elementor_header_footer', 'elementor_canvas'], true)) $d['page_template'] = $o['plantilla'];
		if (!empty($o['categorias'])) $d['post_category'] = array_map('intval', (array) $o['categorias']);
		$id = !empty($o['post_id']) ? wp_update_post(wp_slash($d), true) : wp_insert_post(wp_slash($d), true);
		if (is_wp_error($id)) return ['ok' => false, 'error' => $id->get_error_message()];
		if (isset($o['seo_titulo'])) update_post_meta($id, '_yoast_wpseo_title', $o['seo_titulo']);
		if (isset($o['seo_desc'])) update_post_meta($id, '_yoast_wpseo_metadesc', $o['seo_desc']);
		if (!empty($o['imagen_url'])) {
			require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
			$img = media_sideload_image(esc_url_raw($o['imagen_url']), $id, sanitize_text_field($o['imagen_alt'] ?? ''), 'id');
			if (!is_wp_error($img)) { set_post_thumbnail($id, $img); if (!empty($o['imagen_alt'])) update_post_meta($img, '_wp_attachment_image_alt', sanitize_text_field($o['imagen_alt'])); }
		} elseif (!empty($o['imagen_id'])) set_post_thumbnail($id, (int) $o['imagen_id']);
		lh_cola_purge();
		return ['ok' => true] + lh_cola_out(get_post($id));
	}
	if ($a === 'reemplazar') {
		global $wpdb;
		$b = (string) ($o['buscar'] ?? ''); $p = (string) ($o['poner'] ?? '');
		if ($b === '') return ['ok' => false, 'error' => 'Falta buscar'];
		$ids = !empty($o['post_id']) ? [(int) $o['post_id']] : array_unique(array_merge(
			$wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_status IN ('publish','draft','private') AND post_content LIKE %s", '%' . $wpdb->esc_like($b) . '%')),
			$wpdb->get_col($wpdb->prepare("SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key IN ('_elementor_data','_menu_item_url') AND meta_value LIKE %s", '%' . $wpdb->esc_like($b) . '%'))
		));
		$hechos = [];
		foreach ($ids as $i) {
			$post = get_post($i); if (!$post) continue; $n = 0;
			if (strpos($post->post_content, $b) !== false) { $n += substr_count($post->post_content, $b); wp_update_post(wp_slash(['ID' => $i, 'post_content' => str_replace($b, $p, $post->post_content)])); }
			$m = get_post_meta($i, '_menu_item_url', true); if (is_string($m) && strpos($m, $b) !== false) { $n++; update_post_meta($i, '_menu_item_url', wp_slash(str_replace($b, $p, $m))); }
			// Elementor guarda la página como JSON: el texto se busca y se pone escapado como JSON, y solo se guarda si sigue siendo JSON válido.
			$m = get_post_meta($i, '_elementor_data', true);
			if (is_string($m) && $m !== '') {
				$bj = substr(wp_json_encode($b), 1, -1); $pj = substr(wp_json_encode($p), 1, -1);
				if (strpos($m, $bj) !== false) { $nuevo = str_replace($bj, $pj, $m); if (json_decode($nuevo) !== null) { $n++; update_post_meta($i, '_elementor_data', wp_slash($nuevo)); } }
			}
			if ($n) $hechos[] = ['id' => $i, 'titulo' => $post->post_title, 'tipo' => $post->post_type, 'cambios' => $n];
		}
		lh_cola_purge();
		return ['ok' => (bool) $hechos, 'cambiado_en' => $hechos] + ($hechos ? [] : ['error' => 'Texto no encontrado']);
	}
	if ($a === 'papelera') { $r = wp_trash_post((int) ($o['post_id'] ?? 0)); lh_cola_purge(); return ['ok' => (bool) $r]; }
	if ($a === 'meta') {
		// Solo ajustes de SEO y de mostrar/ocultar el título de la plantilla (sin cambiar el diseño).
		$permitidas = ['_yoast_wpseo_meta-robots-noindex', '_yoast_wpseo_meta-robots-nofollow', 'site-post-title', 'ast-title-bar-display', 'ast-banner-title-visibility'];
		$id = (int) ($o['post_id'] ?? 0); if (!$id || !get_post($id)) return ['ok' => false, 'error' => 'Falta post_id'];
		$hechos = [];
		foreach ((array) ($o['meta'] ?? []) as $k => $v) {
			if (!in_array($k, $permitidas, true)) return ['ok' => false, 'error' => 'Ajuste no permitido: ' . $k];
			if ($v === null || $v === '') delete_post_meta($id, $k); else update_post_meta($id, $k, sanitize_text_field((string) $v));
			$hechos[$k] = $v;
		}
		lh_cola_purge();
		return ['ok' => true, 'meta' => $hechos] + lh_cola_out(get_post($id));
	}
	if ($a === 'redireccion') {
		// Redirección 301 de una dirección que da «página no encontrada» a otra de la misma web. Se deshace con "quitar": true.
		$de = '/' . trim((string) parse_url((string) ($o['de'] ?? ''), PHP_URL_PATH), '/') . '/';
		$r = get_option('lh_cola_redirecciones', []);
		if (!empty($o['quitar'])) { unset($r[$de]); update_option('lh_cola_redirecciones', $r, false); lh_cola_purge(); return ['ok' => true, 'quitada' => $de]; }
		$a2 = wp_validate_redirect(home_url((string) ($o['a'] ?? '/')), '');
		if ($de === '//' || !$a2) return ['ok' => false, 'error' => 'Faltan de/a o el destino no es de esta web'];
		$r[$de] = $a2; update_option('lh_cola_redirecciones', $r, false); lh_cola_purge();
		return ['ok' => true, 'de' => $de, 'a' => $a2];
	}
	if ($a === 'actualizar_archivo') {
		// Actualiza un complemento propio de LevanteHUB en wp-content/mu-plugins con la versión del repositorio.
		// Solo nombres levantehub-*.php o lh-*.php, solo desde oficina/widgets/wordpress/, y solo si el PHP no tiene errores de sintaxis.
		$n = basename((string) ($o['archivo'] ?? ''));
		if (!preg_match('/^(levantehub|lh)-[a-z0-9-]+\.php$/', $n)) return ['ok' => false, 'error' => 'Nombre de archivo no permitido'];
		$c = lh_cola_get('oficina/widgets/wordpress/' . $n);
		if ($c === null || strpos($c, '<?php') !== 0 || strpos($c, "defined('ABSPATH')") === false) return ['ok' => false, 'error' => 'No se pudo leer el archivo o no es un complemento válido'];
		try { token_get_all($c, TOKEN_PARSE); } catch (\Throwable $e) { return ['ok' => false, 'error' => 'El archivo tiene un error de sintaxis; no se instala: ' . $e->getMessage()]; }
		$dir = defined('WPMU_PLUGIN_DIR') ? WPMU_PLUGIN_DIR : WP_CONTENT_DIR . '/mu-plugins';
		if (!is_dir($dir) || !is_writable($dir)) return ['ok' => false, 'error' => 'La carpeta mu-plugins no se puede escribir'];
		$dest = $dir . '/' . $n; $tmp = $dest . '.nuevo';
		if (file_exists($dest)) @copy($dest, $dest . '.anterior');
		if (file_put_contents($tmp, $c) === false || !@rename($tmp, $dest)) { @unlink($tmp); return ['ok' => false, 'error' => 'No se pudo escribir ' . $n]; }
		if (function_exists('opcache_invalidate')) @opcache_invalidate($dest, true);
		lh_cola_purge();
		return ['ok' => true, 'archivo' => $n, 'bytes' => strlen($c)];
	}
	if ($a === 'menu_anadir' || $a === 'menu_quitar') {
		// Menús donde ya hay un enlace que contiene «menu_con» (p. ej. la portada de un idioma). Añade un enlace propio después de la posición «despues_de» (1 = tras el primero) o lo quita.
		$con = (string) ($o['menu_con'] ?? ''); $url = (string) ($o['url'] ?? ''); $tit = sanitize_text_field((string) ($o['titulo'] ?? ''));
		if ($con === '' || $url === '' || ($a === 'menu_anadir' && $tit === '')) return ['ok' => false, 'error' => 'Faltan menu_con, url o titulo'];
		$hechos = [];
		foreach (wp_get_nav_menus() as $menu) {
			$items = wp_get_nav_menu_items($menu->term_id, ['post_status' => 'any']); if (!$items) continue;
			$top = array_values(array_filter($items, function ($it) { return (int) $it->menu_item_parent === 0; }));
			$tiene = false; foreach ($top as $it) { if (strpos((string) $it->url, $con) !== false) { $tiene = true; break; } }
			if (!$tiene) continue;
			$ya = null; foreach ($items as $it) { if (untrailingslashit((string) $it->url) === untrailingslashit($url)) { $ya = $it; break; } }
			if ($a === 'menu_quitar') { if ($ya) { wp_delete_post($ya->ID, true); $hechos[] = ['menu' => $menu->name, 'quitado' => $url]; } continue; }
			if ($ya) { $hechos[] = ['menu' => $menu->name, 'ya_estaba' => true]; continue; }
			$pos = max(0, min(count($top), (int) ($o['despues_de'] ?? 1)));
			usort($top, function ($x, $y) { return $x->menu_order - $y->menu_order; });
			$orden = $pos ? (int) $top[$pos - 1]->menu_order + 1 : 1;
			foreach ($items as $it) { if ((int) $it->menu_order >= $orden) wp_update_post(['ID' => $it->ID, 'menu_order' => (int) $it->menu_order + 1]); }
			$id = wp_update_nav_menu_item($menu->term_id, 0, ['menu-item-title' => $tit, 'menu-item-url' => esc_url_raw($url), 'menu-item-type' => 'custom', 'menu-item-status' => 'publish', 'menu-item-position' => $orden]);
			$hechos[] = ['menu' => $menu->name, 'anadido' => !is_wp_error($id), 'posicion' => $orden];
		}
		lh_cola_purge();
		return ['ok' => (bool) $hechos, 'menus' => $hechos] + ($hechos ? [] : ['error' => 'Ningún menú contiene ' . $con]);
	}
	if ($a === 'purgar') { lh_cola_purge(); return ['ok' => true]; }
	return ['ok' => false, 'error' => 'Acción desconocida: ' . $a];
}

function lh_cola_procesar() {
	if (get_transient('lh_cola_bloqueo')) return ['ocupado' => true, 'nota' => 'Se acaba de revisar; vuelve a intentarlo en 30 segundos'];
	set_transient('lh_cola_bloqueo', 1, 30);
	$json = lh_cola_get('oficina/wordpress/' . lh_cola_host() . '.json');
	$hechas = get_option('lh_cola_hechas', []);
	$nuevas = [];
	if ($json) {
		$lista = json_decode($json, true);
		if (is_array($lista)) {
			if (!empty($lista['ordenes'])) $lista = $lista['ordenes'];
			$prev = get_current_user_id();
			$adm = get_users(['role' => 'administrator', 'number' => 1, 'orderby' => 'ID']);
			if ($adm) wp_set_current_user($adm[0]->ID);
			kses_remove_filters();
			foreach ($lista as $o) {
				if (empty($o['id']) || isset($hechas[$o['id']])) continue;
				$res = lh_cola_ejecutar($o);
				$hechas[$o['id']] = ['fecha' => current_time('mysql')] + $res;
				$nuevas[$o['id']] = $hechas[$o['id']];
			}
			wp_set_current_user($prev);
			if (count($hechas) > 300) $hechas = array_slice($hechas, -300, null, true);
			update_option('lh_cola_hechas', $hechas, false);
		}
	}
	return ['web' => lh_cola_host(), 'leida' => (bool) $json, 'nuevas' => $nuevas];
}

// Redirecciones 301 guardadas por la cola (solo si la dirección da «página no encontrada»)
add_action('template_redirect', function () {
	if (!is_404()) return;
	$r = get_option('lh_cola_redirecciones', []); if (!$r) return;
	$p = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/') . '/';
	if (isset($r[$p])) { wp_safe_redirect($r[$p], 301); exit; }
}, 1);

// Cada 5 minutos con el cron de WordPress
add_filter('cron_schedules', function ($s) { $s['lh_5min'] = ['interval' => 300, 'display' => 'Cada 5 minutos']; return $s; });
add_action('init', function () { if (!wp_next_scheduled('lh_cola_evento')) wp_schedule_event(time() + 60, 'lh_5min', 'lh_cola_evento'); });
add_action('lh_cola_evento', 'lh_cola_procesar');

// Rutas públicas: «procesar» solo ejecuta lo que hay en el repositorio; las demás solo leen contenido publicado.
add_action('rest_api_init', function () {
	$ns = 'lh-oficina/v1';
	register_rest_route($ns, '/procesar', ['methods' => ['GET', 'POST'], 'permission_callback' => '__return_true', 'callback' => 'lh_cola_procesar']);
	register_rest_route($ns, '/resultado', ['methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function ($r) {
		$h = get_option('lh_cola_hechas', []);
		return $r['id'] ? ($h[$r['id']] ?? ['pendiente' => true]) : array_slice($h, -30, null, true);
	}]);
	register_rest_route($ns, '/buscar', ['methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function ($r) {
		global $wpdb; $l = '%' . $wpdb->esc_like((string) $r['texto']) . '%';
		$a = $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_status='publish' AND post_content LIKE %s", $l));
		$b = $wpdb->get_col($wpdb->prepare("SELECT m.post_id FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID=m.post_id WHERE p.post_status='publish' AND m.meta_key IN ('_elementor_data','_menu_item_url') AND m.meta_value LIKE %s", $l));
		return array_map(function ($i) { return lh_cola_out(get_post($i)); }, array_values(array_unique(array_merge($a, $b))));
	}]);
	register_rest_route($ns, '/leer', ['methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function ($r) {
		$p = $r['id'] ? get_post((int) $r['id']) : get_page_by_path((string) $r['slug'], OBJECT, ['post', 'page']);
		if (!$p || $p->post_status !== 'publish' || post_password_required($p)) return new WP_Error('no', 'No existe', ['status' => 404]);
		return lh_cola_out($p) + ['contenido' => $p->post_content, 'extracto' => $p->post_excerpt, 'categorias' => wp_get_post_categories($p->ID), 'imagen' => get_the_post_thumbnail_url($p, 'full'), 'seo_titulo' => get_post_meta($p->ID, '_yoast_wpseo_title', true), 'seo_desc' => get_post_meta($p->ID, '_yoast_wpseo_metadesc', true)];
	}]);
});
