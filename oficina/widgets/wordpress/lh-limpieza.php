<?php
/**
 * Plugin Name: LevanteHUB · Limpieza del hackeo (11-dic-2026)
 * Description: Quita el código malo que enseñaba a Google una tienda falsa. No borra nada para siempre: lo mueve a una carpeta de cuarentena fuera de la web. Solo actúa con la clave de la oficina (aquí solo está su huella sha256).
 * Version: 1.0 (11-dic-2026)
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
