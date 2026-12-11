<?php
/**
 * Plugin Name: LevanteHUB · Diagnóstico de seguridad (solo lectura)
 * Description: Busca código malicioso (spam de productos para Google) sin cambiar nada. Solo responde con la clave de la oficina (aquí solo está su huella sha256). Nunca muestra contraseñas ni el contenido de wp-config.php.
 * Version: 1.1 (11-dic-2026) · ver archivos y carpetas
 */
if (!defined('ABSPATH')) exit;

add_action('rest_api_init', function () {
	register_rest_route('lh-oficina/v1', '/diagnostico', ['methods' => 'GET', 'permission_callback' => function ($r) {
		return hash_equals('b3a7e3a6ad015ca0576eb44f563ee8ace0fe48924a327e0c9ca6566b5b032d9a', hash('sha256', (string) $r->get_param('k')));
	}, 'callback' => 'lh_diag_run']);
});

function lh_diag_run($r) {
	@set_time_limit(60);
	// v1.1: ver un archivo (?ver=ruta) o listar una carpeta (?dir=ruta), siempre dentro de la web y nunca wp-config.php.
	$ver = (string) $r->get_param('ver'); $dir = (string) $r->get_param('dir');
	if ($ver !== '' || $dir !== '') {
		$rel = ltrim(str_replace('..', '', $ver !== '' ? $ver : $dir), '/');
		$p = ABSPATH . $rel;
		if (stripos(basename($p), 'wp-config') !== false) return ['error' => 'No se muestra wp-config'];
		if ($dir !== '') {
			$l = [];
			foreach ((array) glob(rtrim($p, '/') . '/{,.}*', GLOB_BRACE) as $f) { $b = basename($f); if ($b === '.' || $b === '..') continue; $l[$b] = is_dir($f) ? 'dir' : [filesize($f), gmdate('Y-m-d H:i', filemtime($f))]; if (count($l) > 300) break; }
			return ['dir' => $rel, 'n' => count($l), 'lista' => $l];
		}
		if (!is_file($p)) return ['error' => 'No existe'];
		$c = (string) @file_get_contents($p, false, null, 0, 40000);
		$c = preg_replace('/(DB_PASSWORD|password|passwd|secret|api_key|token)([\'"]?\s*[,=:>]+\s*)[\'"][^\'"]{4,}[\'"]/i', '$1$2"***"', $c);
		return ['ver' => $rel, 'bytes' => filesize($p), 'fecha' => gmdate('Y-m-d H:i', filemtime($p)), 'md5' => md5_file($p), 'contenido' => $c];
	}
	if ($r->get_param('ini')) return ['auto_prepend_file' => ini_get('auto_prepend_file'), 'auto_append_file' => ini_get('auto_append_file'), 'user_ini' => ini_get('user_ini.filename'), 'incluidos' => array_map(function ($f) { return substr($f, strlen(ABSPATH)); }, get_included_files())];
	$out = ['wp' => get_bloginfo('version'), 'php' => PHP_VERSION, 'abspath' => ABSPATH];
	$out['plugins_activos'] = (array) get_option('active_plugins', []);
	if (!function_exists('get_plugins')) require_once ABSPATH . 'wp-admin/includes/plugin.php';
	$pl = [];
	foreach (get_plugins() as $f => $d) $pl[$f] = $d['Name'] . ' ' . $d['Version'] . ' | ' . $d['Author'];
	$out['plugins_instalados'] = $pl;
	$mu = [];
	foreach ((array) glob(WPMU_PLUGIN_DIR . '/*') as $f) $mu[basename($f)] = [filesize($f), gmdate('Y-m-d H:i', filemtime($f))];
	$out['mu_plugins'] = $mu;
	$wc = [];
	foreach ((array) glob(WP_CONTENT_DIR . '/*') as $f) $wc[basename($f)] = is_dir($f) ? 'dir' : [filesize($f), gmdate('Y-m-d H:i', filemtime($f))];
	$out['wp_content'] = $wc;
	$root = [];
	foreach ((array) glob(ABSPATH . '{,.}*', GLOB_BRACE) as $f) { $b = basename($f); if ($b === '.' || $b === '..') continue; $root[$b] = is_dir($f) ? 'dir' : [filesize($f), gmdate('Y-m-d H:i', filemtime($f))]; }
	$out['raiz'] = $root;
	$out['tema'] = [get_stylesheet(), get_template()];
	$ht = @file_get_contents(ABSPATH . '.htaccess');
	$out['htaccess'] = $ht === false ? null : substr($ht, 0, 6000);
	$ix = @file_get_contents(ABSPATH . 'index.php');
	$out['index_php'] = $ix === false ? null : substr($ix, 0, 1500);
	$admins = [];
	foreach (get_users(['role__in' => ['administrator', 'editor'], 'fields' => ['ID', 'user_login', 'user_email', 'user_registered']]) as $u) {
		$admins[] = [$u->ID, $u->user_login, substr(strrchr($u->user_email, '@'), 1), $u->user_registered, implode(',', get_userdata($u->ID)->roles)];
	}
	$out['usuarios_admin'] = $admins;
	$cr = [];
	foreach ((array) _get_cron_array() as $t => $hooks) foreach ($hooks as $h => $x) $cr[$h] = gmdate('Y-m-d H:i', $t);
	$out['cron'] = $cr;
	// Opciones grandes o raras (spam guardado en la base de datos).
	global $wpdb;
	$out['opciones_grandes'] = $wpdb->get_results("SELECT option_name, LENGTH(option_value) AS len, autoload FROM {$wpdb->options} WHERE LENGTH(option_value) > 50000 ORDER BY len DESC LIMIT 25", ARRAY_A);
	$out['opciones_sospechosas'] = $wpdb->get_col("SELECT option_name FROM {$wpdb->options} WHERE option_value LIKE '%Lichterkette%' OR option_value LIKE '%Serviettenringe%' OR option_value LIKE '%base64_decode%' OR option_value LIKE '%eval(%' LIMIT 25");
	$out['entradas_spam'] = $wpdb->get_results("SELECT ID, post_type, post_status, LEFT(post_title,80) t FROM {$wpdb->posts} WHERE post_title LIKE '%Lichterkette%' OR post_content LIKE '%Lichterkette%' OR post_content LIKE '%Serviettenringe%' LIMIT 25", ARRAY_A);
	$out['tablas'] = $wpdb->get_col('SHOW TABLES');
	// Archivos PHP sospechosos o cambiados en los últimos 45 días.
	$pat = '/(Lichterkette|Serviettenringe|eval\s*\(\s*(base64_decode|gzinflate|str_rot13|gzuncompress|\$)|base64_decode\s*\(\s*\$|gzinflate\s*\(\s*base64|str_rot13\s*\(|preg_replace\s*\(.{0,40}\/e[\'"]|\$_(COOKIE|REQUEST|POST)\s*\[[^\]]+\]\s*\(|assert\s*\(\s*\$_|create_function|\\\\x[0-9a-f]{2}\\\\x[0-9a-f]{2}\\\\x[0-9a-f]{2}|Googlebot|HTTP_USER_AGENT.{0,200}(google|bot)|\"@type\"\s*:\s*\"Product\"|schema\.org.{0,60}Product)/i';
	$recientes = []; $sosp = []; $n = 0; $lim = time() - 45 * 86400;
	$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(ABSPATH, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::LEAVES_ONLY);
	foreach ($it as $f) {
		$p = $f->getPathname();
		if (strpos($p, '/wp-content/cache/') !== false || strpos($p, '/wp-content/litespeed/') !== false) continue;
		$ext = strtolower(pathinfo($p, PATHINFO_EXTENSION));
		if (!in_array($ext, ['php', 'phtml', 'php5', 'php7', 'phar', 'inc', 'ico', 'js', 'txt', 'html', 'htaccess'], true) && basename($p) !== '.htaccess') continue;
		if (++$n > 60000) break;
		$rel = substr($p, strlen(ABSPATH));
		$m = $f->getMTime();
		if ($ext !== 'js' && $ext !== 'txt' && $ext !== 'html' && $m > $lim && strpos($rel, 'mu-plugins/l') === false) $recientes[$rel] = gmdate('Y-m-d H:i', $m);
		if ($f->getSize() > 3000000) continue;
		if (in_array($ext, ['js', 'txt', 'html'], true) && strpos($rel, 'uploads/') === false) continue;
		if ($ext !== 'php' && strpos($rel, 'uploads/') !== false && in_array($ext, ['ico', 'txt', 'html'], true)) { $c = @file_get_contents($p, false, null, 0, 400); if ($c !== false && stripos($c, '<?php') !== false) $sosp[$rel] = 'PHP escondido en ' . $ext; continue; }
		if ($ext === 'js' || $ext === 'txt' || $ext === 'html' || $ext === 'ico') continue;
		if (strpos($rel, 'uploads/') !== false) { $sosp[$rel] = 'PHP dentro de uploads (' . gmdate('Y-m-d', $m) . ')'; continue; }
		$c = @file_get_contents($p);
		if ($c !== false && preg_match($pat, $c, $mm)) {
			if (preg_match('#^wp-(admin|includes)/#', $rel) && !preg_match('/Lichterkette|Serviettenringe/i', $c)) continue;
			$sosp[$rel] = substr($mm[0], 0, 80) . ' (' . gmdate('Y-m-d', $m) . ', ' . strlen($c) . ' b)';
		}
	}
	arsort($recientes);
	$out['archivos_revisados'] = $n;
	$out['php_cambiados_45_dias'] = array_slice($recientes, 0, 150, true);
	$out['sospechosos'] = array_slice($sosp, 0, 200, true);
	return $out;
}
