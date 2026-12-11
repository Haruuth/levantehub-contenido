<?php
/**
 * Plugin Name: LevanteHUB · Seguridad y vigilante
 * Description: Cierra puertas (intentos de acceso, lista de usuarios, editor de archivos, PHP en uploads, copias de seguridad descargables) y cada noche compara la web con las huellas oficiales de WordPress y de sus plugins. Repara sola el núcleo de WordPress con la copia oficial y manda a cuarentena (fuera de la web, sin borrar) los archivos que sobran. Pedido por el dueño el 11-dic-2026 tras el hackeo de La Pizca de Sal.
 * Version: 1.1 (11-dic-2026) · sin falsas alarmas por los index.php vacíos de los plugins
 */
if (!defined('ABSPATH')) exit;

define('LHSEG_CLAVE', 'b3a7e3a6ad015ca0576eb44f563ee8ace0fe48924a327e0c9ca6566b5b032d9a');

/* ---------- 1. Puertas cerradas ---------- */

// Nadie puede editar plugins ni temas desde el escritorio de WordPress (lo primero que usa un intruso).
add_filter('map_meta_cap', function ($caps, $cap) {
	if (in_array($cap, ['edit_plugins', 'edit_themes', 'edit_files'], true)) return ['do_not_allow'];
	return $caps;
}, 10, 2);

// XML-RPC: fuera los métodos con contraseña y el «multicall» (prueba cientos de contraseñas de golpe). Jetpack sigue funcionando.
add_filter('xmlrpc_enabled', '__return_false');
add_filter('xmlrpc_methods', function ($m) { unset($m['system.multicall'], $m['system.listMethods'], $m['pingback.ping']); return $m; });

// La lista de usuarios ya no es pública (ni por la API ni con ?author=1).
add_filter('rest_endpoints', function ($e) {
	if (is_user_logged_in()) return $e;
	foreach (array_keys($e) as $k) if (strpos($k, '/wp/v2/users') === 0) unset($e[$k]);
	return $e;
});
add_action('template_redirect', function () {
	if (!is_user_logged_in() && isset($_GET['author'])) { wp_safe_redirect(home_url('/'), 301); exit; }
}, 0);

// Intentos de acceso: 5 fallos desde la misma conexión en 15 minutos = bloqueada 1 hora.
function lhseg_ip() { return (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? ''); }
add_filter('authenticate', function ($user) {
	$ip = lhseg_ip();
	if ($ip !== '' && get_transient('lhseg_bloq_' . md5($ip))) return new WP_Error('lhseg_bloqueado', 'Demasiados intentos. Prueba dentro de una hora.');
	return $user;
}, 1);
add_action('wp_login_failed', function () {
	$ip = lhseg_ip(); if ($ip === '') return;
	$k = 'lhseg_fallos_' . md5($ip); $n = (int) get_transient($k) + 1;
	set_transient($k, $n, 15 * MINUTE_IN_SECONDS);
	if ($n >= 5) set_transient('lhseg_bloq_' . md5($ip), 1, HOUR_IN_SECONDS);
});
add_filter('login_errors', function () { return 'Usuario o contraseña incorrectos.'; });

// Reglas del servidor: copias de seguridad, registros y archivos internos no se pueden descargar; en uploads no se ejecuta PHP.
function lhseg_reglas() {
	if (!function_exists('insert_with_markers')) require_once ABSPATH . 'wp-admin/includes/misc.php';
	$raiz = ABSPATH . '.htaccess';
	if (is_writable($raiz)) insert_with_markers($raiz, 'LevanteHUB seguridad', [
		'<FilesMatch "\.(zip|sql|tgz|tar|rar|7z|bak|bk|old|orig|swp|log|ini|sh|env)$">',
		'Require all denied',
		'</FilesMatch>',
		'<FilesMatch "^(error_log|wp-config\.php|wp-config-sample\.php|readme\.html|license\.txt|\.user\.ini|php\.ini)$">',
		'Require all denied',
		'</FilesMatch>',
	]);
	$up = wp_get_upload_dir()['basedir'] . '/.htaccess';
	if (is_dir(dirname($up)) && (!file_exists($up) || is_writable($up))) insert_with_markers($up, 'LevanteHUB sin PHP', [
		'<FilesMatch "\.(php|php[0-9]|phtml|phar|pht|phps|cgi|pl|py|sh)$">',
		'Require all denied',
		'</FilesMatch>',
	]);
}

/* ---------- 2. Vigilante ---------- */

function lhseg_cuarentena($site) {
	$q = dirname(dirname(rtrim(ABSPATH, '/'))) . '/lh-cuarentena/' . $site . '-' . gmdate('Ymd-His');
	if (!is_dir($q)) wp_mkdir_p($q);
	return $q;
}

function lhseg_sumas($ver) {
	$k = 'lhseg_sumas_' . md5($ver);
	$s = get_transient($k);
	if (is_array($s) && count($s) > 1000) return $s;
	$j = wp_remote_get('https://api.wordpress.org/core/checksums/1.0/?version=' . rawurlencode($ver), ['timeout' => 30]);
	$s = json_decode(wp_remote_retrieve_body($j), true)['checksums'] ?? [];
	if (isset($s[$ver])) $s = $s[$ver];
	if (count($s) > 1000) set_transient($k, $s, DAY_IN_SECONDS);
	return $s;
}

// Revisa una web (esta u otra de la misma cuenta) y repara lo seguro. Devuelve el informe.
function lhseg_revisar_web($dir, $reparar = true) {
	$dir = rtrim($dir, '/'); $site = basename($dir);
	$r = ['web' => $site, 'fecha' => gmdate('c'), 'nucleo_cambiado' => [], 'sobran' => [], 'php_en_uploads' => [], 'copias_publicas' => [], 'plugins_cambiados' => [], 'reparado' => [], 'errores' => []];
	$wp_version = null; @include $dir . '/wp-includes/version.php';
	$sums = $wp_version ? lhseg_sumas($wp_version) : [];
	if (count($sums) < 1000) { $r['errores'][] = 'sin huellas oficiales para ' . $wp_version; return $r; }
	$r['wp'] = $wp_version;
	foreach ($sums as $f => $md5) if (strpos($f, 'wp-content/') !== 0 && file_exists($dir . '/' . $f) && md5_file($dir . '/' . $f) !== $md5) $r['nucleo_cambiado'][] = $f;
	foreach (['wp-admin', 'wp-includes'] as $d) {
		if (!is_dir($dir . '/' . $d)) continue;
		$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir . '/' . $d, FilesystemIterator::SKIP_DOTS));
		foreach ($it as $f) { $rel = substr($f->getPathname(), strlen($dir) + 1); if (!isset($sums[$rel]) && preg_match('/\.(php|phtml|phar|inc|ico)$/i', $rel)) $r['sobran'][] = $rel; }
	}
	foreach ((array) glob($dir . '/*.php') as $f) { $b = basename($f); if (!isset($sums[$b]) && $b !== 'wp-config.php') $r['sobran'][] = $b; }
	foreach ((array) glob($dir . '/{*.zip,*.sql,*.sql.gz,*.tar,*.tar.gz,*.tgz,*.rar,*.7z,*.bak,*.bk,.htaccess.b*,.htaccess_old,error_log}', GLOB_BRACE) as $f) $r['copias_publicas'][] = basename($f);
	if (is_dir($dir . '/wp-content/uploads')) {
		$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir . '/wp-content/uploads', FilesystemIterator::SKIP_DOTS));
		foreach ($it as $f) { $p = $f->getPathname(); if (preg_match('/\.(php[0-9]?|phtml|phar)$/i', $p)) { $c = (string) @file_get_contents($p, false, null, 0, 200000); if ($f->getSize() > 400 || preg_match('/eval|base64|gzinflate|str_rot13|assert|system|exec|passthru|shell_|popen|proc_open|include|require|file_put|fopen|curl_|\$_(GET|POST|REQUEST|COOKIE|FILES)/i', $c)) $r['php_en_uploads'][] = substr($p, strlen($dir) + 1); } }
	}
	// Plugins de wordpress.org comparados con sus huellas (solo aviso; no se tocan solos).
	foreach ((array) glob($dir . '/wp-content/plugins/*', GLOB_ONLYDIR) as $pd) {
		$slug = basename($pd); $ver = '';
		foreach ((array) glob($pd . '/*.php') as $pf) { $h = @file_get_contents($pf, false, null, 0, 8000); if ($h && preg_match('/^[ \t\/*#@]*Plugin Name:/mi', $h) && preg_match('/^[ \t\/*#@]*Version:\s*([^\s]+)/mi', $h, $m)) { $ver = $m[1]; break; } }
		if ($ver === '') continue;
		$k = 'lhseg_pl_' . md5($slug . $ver); $cs = get_transient($k);
		if ($cs === false) { $x = wp_remote_get('https://downloads.wordpress.org/plugin-checksums/' . $slug . '/' . $ver . '.json', ['timeout' => 20]); $cs = json_decode(wp_remote_retrieve_body($x), true)['files'] ?? 'no'; set_transient($k, $cs, WEEK_IN_SECONDS); }
		if (!is_array($cs)) continue;
		$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($pd, FilesystemIterator::SKIP_DOTS));
		foreach ($it as $f) {
			$rel = substr($f->getPathname(), strlen($pd) + 1);
			if (!preg_match('/\.(php|phtml|phar|inc)$/i', $rel)) continue;
			if (!isset($cs[$rel])) { $r['plugins_cambiados'][] = $slug . '/' . $rel . ' (sobra)'; continue; }
			$h = is_array($cs[$rel]['md5']) ? $cs[$rel]['md5'] : [$cs[$rel]['md5']];
			if (!in_array(md5_file($f->getPathname()), $h, true)) $r['plugins_cambiados'][] = $slug . '/' . $rel;
		}
	}
	if (!$reparar) return $r;
	// Reparar: núcleo con la copia oficial comprobada; después, lo que sobra y las copias públicas a cuarentena. Nada se borra.
	$todo = array_merge($r['nucleo_cambiado'], $r['sobran'], $r['copias_publicas']);
	if (!$todo) return $r;
	$q = lhseg_cuarentena($site); $ok = true;
	foreach ($r['nucleo_cambiado'] as $f) {
		$c = wp_remote_retrieve_body(wp_remote_get('https://core.svn.wordpress.org/tags/' . $wp_version . '/' . $f, ['timeout' => 30]));
		if (md5($c) !== $sums[$f]) { $ok = false; $r['errores'][] = $f . ': la copia oficial no coincide'; continue; }
		@copy($dir . '/' . $f, $q . '/' . str_replace('/', '__', $f) . '.txt');
		$tmp = $dir . '/' . $f . '.lhnuevo';
		if (file_put_contents($tmp, $c) === false || !@rename($tmp, $dir . '/' . $f)) { @unlink($tmp); $ok = false; $r['errores'][] = $f . ': no se pudo escribir'; continue; }
		if (function_exists('opcache_invalidate')) @opcache_invalidate($dir . '/' . $f, true);
		$r['reparado'][] = $f . ' (copia oficial)';
	}
	if ($ok) {
		foreach (array_merge($r['sobran'], $r['copias_publicas']) as $f) { // el PHP en uploads solo se avisa: allí ya no se puede ejecutar
			if (@rename($dir . '/' . $f, $q . '/' . str_replace('/', '__', $f) . '.txt')) $r['reparado'][] = $f . ' (a cuarentena)';
			else $r['errores'][] = $f . ': no se pudo mover';
		}
	} else $r['errores'][] = 'No se movió nada más porque el núcleo no se pudo reponer.';
	$r['cuarentena'] = $q;
	if (function_exists('opcache_reset')) @opcache_reset();
	return $r;
}

// Webs de la misma cuenta sin este vigilante: las revisa la primera web (por orden alfabético) que sí lo tiene.
function lhseg_hermanas_sin_vigilante() {
	$base = dirname(rtrim(ABSPATH, '/')); $con = []; $sin = [];
	foreach ((array) glob($base . '/*', GLOB_ONLYDIR) as $d) {
		if (!file_exists($d . '/wp-settings.php')) continue;
		if (file_exists($d . '/wp-content/mu-plugins/lh-seguridad.php')) $con[] = basename($d); else $sin[] = $d;
	}
	sort($con);
	return ($con && $con[0] === basename(rtrim(ABSPATH, '/'))) ? $sin : [];
}

function lhseg_ronda() {
	@set_time_limit(300);
	lhseg_reglas();
	$inf = ['yo' => lhseg_revisar_web(ABSPATH, true), 'otras' => []];
	foreach (lhseg_hermanas_sin_vigilante() as $d) $inf['otras'][basename($d)] = lhseg_revisar_web($d, true);
	update_option('lhseg_informe', $inf, false);
	if (!empty($inf['yo']['reparado'])) do_action('litespeed_purge_all');
	return $inf;
}

add_action('lhseg_noche', 'lhseg_ronda');
add_action('init', function () {
	if (!wp_next_scheduled('lhseg_noche')) wp_schedule_event(strtotime('tomorrow 03:17:00') - (int) (get_option('gmt_offset') * HOUR_IN_SECONDS), 'daily', 'lhseg_noche');
	if (get_option('lhseg_version') !== '1.1') { update_option('lhseg_version', '1.1', false); lhseg_reglas(); }
});

function lhseg_resumen($i) {
	$n = function ($r) { return count($r['nucleo_cambiado']) + count($r['sobran']) + count($r['php_en_uploads']) + count($r['copias_publicas']) + count($r['plugins_cambiados']); };
	$out = ['web' => $i['yo']['web'] ?? '', 'fecha' => $i['yo']['fecha'] ?? null, 'problemas' => $n($i['yo']), 'reparados' => count($i['yo']['reparado'] ?? []), 'errores' => count($i['yo']['errores'] ?? []), 'otras' => []];
	foreach (($i['otras'] ?? []) as $w => $r) $out['otras'][$w] = ['problemas' => $n($r), 'reparados' => count($r['reparado']), 'errores' => count($r['errores'])];
	$out['estado'] = ($out['problemas'] || $out['errores'] || array_filter($out['otras'], function ($o) { return $o['problemas'] || $o['errores']; })) ? 'alerta' : 'ok';
	return $out;
}

add_action('rest_api_init', function () {
	// Público: solo números (sin nombres de archivo). ?revisar=1 lanza una ronda si la última tiene más de 1 hora.
	register_rest_route('lh-oficina/v1', '/seguridad', ['methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function ($q) {
		$conclave = hash_equals(LHSEG_CLAVE, hash('sha256', (string) $q->get_param('k')));
		$i = get_option('lhseg_informe');
		$viejo = !$i || strtotime($i['yo']['fecha'] ?? '2000-01-01') < time() - HOUR_IN_SECONDS;
		if ($q->get_param('revisar') && ($viejo || $conclave)) $i = lhseg_ronda();
		if (!$i) return ['estado' => 'sin revisar todavía'];
		return $conclave ? ['resumen' => lhseg_resumen($i), 'detalle' => $i] : lhseg_resumen($i);
	}]);
});
