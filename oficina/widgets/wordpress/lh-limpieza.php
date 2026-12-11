<?php
/**
 * Plugin Name: LevanteHUB · Limpieza del hackeo (11-dic-2026)
 * Description: Quita el código malo que enseñaba a Google una tienda falsa. No borra nada para siempre: lo mueve a una carpeta de cuarentena fuera de la web. Solo actúa con la clave de la oficina (aquí solo está su huella sha256).
 * Version: 1.3 (11-dic-2026) · copias de seguridad públicas a cuarentena
 */
if (!defined('ABSPATH')) exit;

add_action('rest_api_init', function () {
	register_rest_route('lh-oficina/v1', '/limpieza', ['methods' => 'GET', 'permission_callback' => function ($r) {
		return hash_equals('b3a7e3a6ad015ca0576eb44f563ee8ace0fe48924a327e0c9ca6566b5b032d9a', hash('sha256', (string) $r->get_param('k')));
	}, 'callback' => 'lh_limpieza_run']);
});

function lh_limpieza_cuarentena() {
	$q = dirname(dirname(rtrim(ABSPATH, '/'))) . '/lh-cuarentena/' . basename(rtrim(ABSPATH, '/')) . '-' . gmdate('Ymd-His');
	if (!is_dir($q)) wp_mkdir_p($q);
	return $q;
}

function lh_limpieza_mover($rel, $q) {
	$src = ABSPATH . $rel;
	if (!file_exists($src)) return 'no estaba';
	$dst = $q . '/' . str_replace('/', '__', $rel) . (is_dir($src) ? '' : '.txt');
	return @rename($src, $dst) ? 'movido a cuarentena' : 'NO se pudo mover';
}

function lh_limpieza_run($r) {
	@set_time_limit(120);
	global $wp_version;
	if ($r->get_param('cuenta')) return lh_limpieza_cuenta();
	if ($r->get_param('copias')) {
		// v1.3: copias de seguridad y restos que cualquiera podía descargar desde la web -> cuarentena fuera de la web (no se borran).
		$q = lh_limpieza_cuarentena(); $h = [];
		foreach ((array) glob(ABSPATH . '{*.zip,*.sql,*.sql.gz,*.tar,*.tar.gz,*.bk,*.bak,.htaccess.b*,.htaccess_old,error_log}', GLOB_BRACE) as $f) $h[basename($f)] = lh_limpieza_mover(basename($f), $q);
		return ['cuarentena' => $q, 'hecho' => $h];
	}
	if ($r->get_param('buscar')) return lh_limpieza_buscar((string) $r->get_param('buscar'), preg_replace('/[^a-z0-9.-]/', '', strtolower((string) $r->get_param('web'))));
	$hacer = (bool) $r->get_param('hacer');
	$out = ['wp' => $wp_version, 'modo' => $hacer ? 'limpiar' : 'solo mirar'];
	$j = wp_remote_get('https://api.wordpress.org/core/checksums/1.0/?version=' . rawurlencode($wp_version), ['timeout' => 30]);
	$sums = json_decode(wp_remote_retrieve_body($j), true)['checksums'] ?? [];
	if (isset($sums[$wp_version])) $sums = $sums[$wp_version];
	if (count($sums) < 1000) return ['error' => 'No se pudieron leer las huellas oficiales de WordPress'];

	// 1) Archivos del núcleo cambiados y archivos PHP que sobran en wp-admin / wp-includes.
	$mod = []; $sobran = [];
	foreach ($sums as $f => $md5) if (strpos($f, 'wp-content/') !== 0 && file_exists(ABSPATH . $f) && md5_file(ABSPATH . $f) !== $md5) $mod[] = $f;
	foreach (['wp-admin', 'wp-includes'] as $d) {
		$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(ABSPATH . $d, FilesystemIterator::SKIP_DOTS));
		foreach ($it as $f) { $rel = substr($f->getPathname(), strlen(ABSPATH)); if (!isset($sums[$rel]) && preg_match('/\.(php|phtml|phar|inc|ico)$/i', $rel)) $sobran[] = $rel; }
	}
	foreach ((array) glob(ABSPATH . '*.php') as $f) { $rel = basename($f); if (!isset($sums[$rel]) && $rel !== 'wp-config.php') $sobran[] = $rel; }
	$out['nucleo_cambiado'] = $mod; $out['nucleo_sobra'] = $sobran;
	if (!$hacer) return $out;

	$q = lh_limpieza_cuarentena();
	$out['cuarentena'] = $q;
	$hecho = [];
	// 2) Reponer los archivos del núcleo cambiados con la copia oficial (comprobada con su huella). Primero se guarda el malo en cuarentena.
	foreach ($mod as $f) {
		$x = wp_remote_get('https://core.svn.wordpress.org/tags/' . $wp_version . '/' . $f, ['timeout' => 30]);
		$c = wp_remote_retrieve_body($x);
		if (md5($c) !== $sums[$f]) { $hecho[$f] = 'NO: la copia oficial no coincide con la huella'; continue; }
		@copy(ABSPATH . $f, $q . '/' . str_replace('/', '__', $f) . '.txt');
		$tmp = ABSPATH . $f . '.lhnuevo';
		if (file_put_contents($tmp, $c) === false || !@rename($tmp, ABSPATH . $f)) { @unlink($tmp); $hecho[$f] = 'NO se pudo escribir'; continue; }
		if (function_exists('opcache_invalidate')) @opcache_invalidate(ABSPATH . $f, true);
		$hecho[$f] = 'repuesto con la copia oficial';
	}
	// 3) Después (ya nadie los carga), mover a cuarentena los archivos que sobran y las puertas traseras conocidas.
	foreach ($hecho as $f => $v) if (strpos($v, 'NO') === 0) { $out['hecho'] = $hecho; $out['parado'] = 'No se movió nada más: el núcleo no se pudo reponer y la web aún carga esos archivos.'; return $out; }
	foreach ($sobran as $f) $hecho[$f] = lh_limpieza_mover($f, $q);
	$extra = ['wp-content/plugins/insta-gallery'];
	foreach ($extra as $f) $hecho[$f] = lh_limpieza_mover($f, $q);
	$out['hecho'] = $hecho;
	if (function_exists('opcache_reset')) @opcache_reset();
	do_action('litespeed_purge_all');
	return $out;
}

// v1.1 (solo mirar): revisa las otras webs WordPress de la misma cuenta del hosting con las huellas oficiales de su versión.
function lh_limpieza_cuenta() {
	$base = dirname(rtrim(ABSPATH, '/'));
	$out = [];
	$rara = $base . '/wp-includes';
	if (is_dir($rara)) { $l = []; foreach ((array) glob($rara . '/{,.}*', GLOB_BRACE) as $f) { $b = basename($f); if ($b !== '.' && $b !== '..') $l[] = $b . (is_dir($f) ? '/' : ' ' . filesize($f) . 'b ' . gmdate('Y-m-d', filemtime($f))); } $out['public_html/wp-includes'] = array_slice($l, 0, 40); }
	$root = []; foreach ((array) glob($base . '/{,.}*', GLOB_BRACE) as $f) { $b = basename($f); if ($b !== '.' && $b !== '..' && !is_dir($f)) $root[] = $b . ' ' . filesize($f) . 'b ' . gmdate('Y-m-d', filemtime($f)); } $out['public_html_archivos'] = $root;
	foreach ((array) glob($base . '/*', GLOB_ONLYDIR) as $dir) {
		$site = basename($dir); $vf = $dir . '/wp-includes/version.php';
		if (!file_exists($dir . '/wp-settings.php') || !file_exists($vf)) continue;
		$wp_version = null; include $vf;
		$j = wp_remote_get('https://api.wordpress.org/core/checksums/1.0/?version=' . rawurlencode((string) $wp_version), ['timeout' => 30]);
		$sums = json_decode(wp_remote_retrieve_body($j), true)['checksums'] ?? [];
		if (isset($sums[$wp_version])) $sums = $sums[$wp_version];
		if (count($sums) < 1000) { $out[$site] = 'sin huellas para ' . $wp_version; continue; }
		$mod = []; $sob = [];
		foreach ($sums as $f => $md5) if (strpos($f, 'wp-content/') !== 0 && file_exists($dir . '/' . $f) && md5_file($dir . '/' . $f) !== $md5) $mod[] = $f;
		foreach (['wp-admin', 'wp-includes'] as $d) { $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir . '/' . $d, FilesystemIterator::SKIP_DOTS)); foreach ($it as $f) { $rel = substr($f->getPathname(), strlen($dir) + 1); if (!isset($sums[$rel]) && preg_match('/\.(php|phtml|phar|inc|ico)$/i', $rel)) $sob[] = $rel; } }
		foreach ((array) glob($dir . '/*.php') as $f) { $rel = basename($f); if (!isset($sums[$rel]) && $rel !== 'wp-config.php') $sob[] = $rel; }
		$pl = [];
		foreach ((array) glob($dir . '/wp-content/plugins/*', GLOB_ONLYDIR) as $p) $pl[] = basename($p);
		$out[$site] = ['wp' => $wp_version, 'nucleo_cambiado' => $mod, 'nucleo_sobra' => $sob, 'plugins' => $pl, 'mu' => array_map('basename', (array) glob($dir . '/wp-content/mu-plugins/*'))];
	}
	return $out;
}

// v1.2 (solo mirar): qué archivos PHP de una web de la cuenta contienen un texto (solo nombre y número de línea).
function lh_limpieza_buscar($txt, $web) {
	$base = dirname(rtrim(ABSPATH, '/'));
	$dir = ($web !== '' && is_dir($base . '/' . $web)) ? $base . '/' . $web : rtrim(ABSPATH, '/');
	$hits = []; $n = 0;
	$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
	foreach ($it as $f) {
		$p = $f->getPathname();
		if (!preg_match('/\.(php|phtml|inc|ini|htaccess)$/i', $p) && basename($p) !== '.htaccess' && basename($p) !== '.user.ini') continue;
		if (strpos($p, '/wp-content/cache/') !== false || $f->getSize() > 3000000) continue;
		if (++$n > 80000) break;
		$c = @file_get_contents($p); if ($c === false) continue;
		$pos = stripos($c, $txt);
		if ($pos !== false) $hits[] = substr($p, strlen($dir) + 1) . ':' . (substr_count(substr($c, 0, $pos), "\n") + 1);
		if (count($hits) > 50) break;
	}
	return ['web' => basename($dir), 'buscado' => $txt, 'revisados' => $n, 'encontrado_en' => $hits];
}
