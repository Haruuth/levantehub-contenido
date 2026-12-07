<?php
/* Toby · cuentas de clientes (toby.am)
 * Registro con correo, enlace de verificación y acceso sin contraseña (enlace mágico).
 * Los datos se guardan FUERA de la carpeta pública: /home/<usuario>/toby-datos
 * Correos enviados desde hello@toby.am. Aviso de cada cuenta nueva a hello@toby.am.
 */
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

const DESDE = 'hello@toby.am';
const AVISO = 'hello@toby.am';
const WEB = 'https://toby.am';
const DUR_VERIF = 86400;          // el enlace del correo vale 24 h
const DUR_SESION = 15552000;      // la sesión dura 180 días
const DUR_ADMIN = 2592000;        // la sesión del panel dura 30 días
/* correos que pueden entrar en el panel de administración (toby.am/admin/) */
const ADMINS = ['hello@toby.am', 'secretaria@levantehub.es', 'haruuth@gmail.com'];

$BASE = dirname(__DIR__, 3) . '/toby-datos';
foreach (['usuarios', 'tokens', 'limites'] as $d) {
    if (!is_dir("$BASE/$d")) { @mkdir("$BASE/$d", 0700, true); }
}

function out(array $d, int $c = 200): void { http_response_code($c); echo json_encode($d, JSON_UNESCAPED_UNICODE); exit; }
function leer(string $f): ?array { if (!is_file($f)) return null; $j = json_decode((string)file_get_contents($f), true); return is_array($j) ? $j : null; }
function escribir(string $f, array $d): void { $t = $f . '.' . bin2hex(random_bytes(4)); file_put_contents($t, json_encode($d, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX); @chmod($t, 0600); rename($t, $f); }
function h(string $s): string { return hash('sha256', $s); }
function fusuario(string $email): string { global $BASE; return "$BASE/usuarios/" . h($email) . '.json'; }
function ftoken(string $tok): string { global $BASE; return "$BASE/tokens/" . h($tok) . '.json'; }
function limpiar(string $s, int $n): string { $s = trim(preg_replace('/[\x00-\x1F\x7F]/u', '', $s) ?? ''); return mb_substr($s, 0, $n); }
function lengua($l): string { return in_array($l, ['hy', 'ru', 'en'], true) ? $l : 'hy'; }

/* límite de envíos: por correo y por IP */
function limite(string $clave, int $max, int $ventana): bool {
    global $BASE; $f = "$BASE/limites/" . h($clave) . '.json'; $ahora = time();
    $l = array_values(array_filter(leer($f)['t'] ?? [], fn($t) => $t > $ahora - $ventana));
    if (count($l) >= $max) return false;
    $l[] = $ahora; escribir($f, ['t' => $l]); return true;
}

function mascotas($p): array {
    $r = [];
    foreach (array_slice(is_array($p) ? $p : [], 0, 12) as $m) {
        if (!is_array($m)) continue;
        $nd = array_values(array_filter(array_map(fn($x) => limpiar((string)$x, 20), (array)($m['needs'] ?? [])), fn($x) => preg_match('/^[a-z]{2,20}$/', $x)));
        $r[] = [
            'name' => limpiar((string)($m['name'] ?? ''), 40),
            'k' => ($m['k'] ?? '') === 'cat' ? 'cat' : 'dog',
            'breed' => preg_match('/^[a-z0-9_]{0,30}$/', (string)($m['breed'] ?? '')) ? (string)($m['breed'] ?? '') : '',
            'birth' => preg_match('/^\d{4}-\d{2}$/', (string)($m['birth'] ?? '')) ? (string)$m['birth'] : '',
            'w' => is_numeric($m['w'] ?? null) ? max(0.3, min(100, round((float)$m['w'], 1))) : null,
            'needs' => array_slice($nd, 0, 8),
        ];
    }
    return $r;
}
function publico(array $u): array { return ['email' => $u['email'], 'name' => $u['name'], 'phone' => $u['phone'], 'pets' => $u['pets'], 'lang' => $u['lang'], 'boxStart' => $u['boxStart'] ?? null, 'since' => $u['created']]; }

/* ---------- textos del correo ---------- */
$TX = [
 'hy' => ['s_reg' => 'Հաստատեք ձեր էլ. հասցեն · Toby', 's_in' => 'Ձեր մուտքի հղումը · Toby',
   'hi' => 'Բարև, %s։', 'reg' => 'Շնորհակալություն, որ միացաք Toby-ին։ Սեղմեք կոճակը՝ հասցեն հաստատելու և %s-ի էջը բացելու համար։',
   'in' => 'Սեղմեք կոճակը՝ Toby-ի ձեր հաշիվ մտնելու համար։ Գաղտնաբառ պետք չէ։', 'btn_reg' => 'Հաստատել հասցեն', 'btn_in' => 'Մուտք գործել',
   'exp' => 'Հղումը գործում է 24 ժամ։ Եթե դուք չեք խնդրել այս նամակը, պարզապես անտեսեք այն։', 'pie' => 'Toby · շների և կատուների կեր Երևանում · WhatsApp +374 41 620002', 'friend' => 'ձեր ընկերոջ'],
 'ru' => ['s_reg' => 'Подтвердите почту · Toby', 's_in' => 'Ваша ссылка для входа · Toby',
   'hi' => 'Здравствуйте, %s!', 'reg' => 'Спасибо, что присоединились к Toby. Нажмите кнопку, чтобы подтвердить почту и открыть страницу %s.',
   'in' => 'Нажмите кнопку, чтобы войти в аккаунт Toby. Пароль не нужен.', 'btn_reg' => 'Подтвердить почту', 'btn_in' => 'Войти',
   'exp' => 'Ссылка действует 24 часа. Если вы не запрашивали это письмо, просто проигнорируйте его.', 'pie' => 'Toby · корм для собак и кошек в Ереване · WhatsApp +374 41 620002', 'friend' => 'вашего питомца'],
 'en' => ['s_reg' => 'Confirm your email · Toby', 's_in' => 'Your sign-in link · Toby',
   'hi' => 'Hi %s!', 'reg' => 'Thanks for joining Toby. Tap the button to confirm your email and open %s\'s page.',
   'in' => 'Tap the button to sign in to your Toby account. No password needed.', 'btn_reg' => 'Confirm my email', 'btn_in' => 'Sign in',
   'exp' => 'The link works for 24 hours. If you didn\'t ask for this email, just ignore it.', 'pie' => 'Toby · dog and cat food in Yerevan · WhatsApp +374 41 620002', 'friend' => 'your pet'],
];

function enviar(string $para, string $asunto, string $html, string $texto, string $responder = DESDE): bool {
    $lim = 'b' . bin2hex(random_bytes(8));
    $cab = "From: Toby <" . DESDE . ">\r\nReply-To: $responder\r\nMIME-Version: 1.0\r\nContent-Type: multipart/alternative; boundary=\"$lim\"\r\nX-Mailer: toby.am";
    $cuerpo = "--$lim\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($texto))
        . "--$lim\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html)) . "--$lim--";
    return mail($para, '=?UTF-8?B?' . base64_encode($asunto) . '?=', $cuerpo, $cab, '-f' . DESDE);
}

function correo_enlace(array $u, string $tipo, string $tok): bool {
    global $TX; $l = lengua($u['lang']); $x = $TX[$l];
    $ruta = $l === 'hy' ? '/' : "/$l/";
    $url = WEB . $ruta . '?cuenta=' . urlencode($tok);
    $pet = $u['pets'][0]['name'] ?? '';
    $e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $parrafo = $tipo === 'reg' ? sprintf($x['reg'], $pet !== '' ? $pet : $x['friend']) : $x['in'];
    $btn = $tipo === 'reg' ? $x['btn_reg'] : $x['btn_in'];
    $saludo = sprintf($x['hi'], $u['name']);
    $html = '<!doctype html><html lang="' . $l . '"><body style="margin:0;background:#fff7ec;font-family:Nunito,\'Noto Sans Armenian\',Arial,sans-serif;color:#22192e">'
      . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fff7ec;padding:28px 12px"><tr><td align="center">'
      . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#ffffff;border:3px solid #22192e;border-radius:28px;overflow:hidden">'
      . '<tr><td style="background:#f7a23b;padding:22px 24px 0" align="center"><img src="' . WEB . '/img/toby-cachorro.png" width="140" height="140" alt="Toby" style="display:block;border:0"></td></tr>'
      . '<tr><td style="padding:26px 28px 8px"><h1 style="margin:0 0 12px;font-size:26px;line-height:1.2;font-weight:900">' . $e($saludo) . '</h1>'
      . '<p style="margin:0 0 22px;font-size:17px;line-height:1.55;color:#4a3f55">' . $e($parrafo) . '</p>'
      . '<table role="presentation" cellpadding="0" cellspacing="0"><tr><td style="background:#c8283f;border-radius:999px"><a href="' . $e($url) . '" style="display:inline-block;padding:15px 30px;color:#ffffff;font-size:17px;font-weight:900;text-decoration:none">' . $e($btn) . '</a></td></tr></table>'
      . '<p style="margin:22px 0 0;font-size:13px;line-height:1.5;color:#7a6f85">' . $e($x['exp']) . '</p>'
      . '<p style="margin:12px 0 0;font-size:12px;line-height:1.4;color:#9a90a5;word-break:break-all">' . $e($url) . '</p></td></tr>'
      . '<tr><td style="padding:18px 28px 24px;border-top:2px solid #f3e6d6;font-size:13px;color:#7a6f85">' . $e($x['pie']) . '</td></tr>'
      . '</table></td></tr></table></body></html>';
    $texto = "$saludo\n\n$parrafo\n\n$url\n\n{$x['exp']}\n\n{$x['pie']}";
    return enviar($u['email'], $tipo === 'reg' ? $x['s_reg'] : $x['s_in'], $html, $texto);
}

function aviso_nueva(array $u): void {
    $lin = [];
    foreach ($u['pets'] as $p) { $lin[] = "- {$p['name']} (" . ($p['k'] === 'cat' ? 'gato' : 'perro') . ($p['breed'] ? ", {$p['breed']}" : '') . ($p['w'] ? ", {$p['w']} kg" : '') . ')'; }
    $t = "Nueva cuenta confirmada en toby.am\n\nNombre: {$u['name']}\nCorreo: {$u['email']}\nTeléfono: " . ($u['phone'] ?: '—') . "\nIdioma: {$u['lang']}\nMascotas:\n" . implode("\n", $lin) . "\n";
    $html = '<pre style="font:15px/1.5 Arial,sans-serif">' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '</pre>';
    enviar(AVISO, 'Nueva cuenta en toby.am: ' . $u['name'], $html, $t, $u['email']);
}

function nuevo_token(string $tipo, string $email, int $dur): string {
    $tok = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
    escribir(ftoken($tok), ['tipo' => $tipo, 'email' => $email, 'exp' => time() + $dur]);
    return $tok;
}
function sesion(): ?array {
    $tok = (string)($_SERVER['HTTP_X_TOBY_SESION'] ?? '');
    if (!preg_match('/^[A-Za-z0-9_-]{40,60}$/', $tok)) return null;
    $t = leer(ftoken($tok));
    if (!$t || $t['tipo'] !== 'sesion' || $t['exp'] < time()) return null;
    $u = leer(fusuario($t['email']));
    return $u ? ['u' => $u, 'tok' => $tok] : null;
}

/* ---------- peticiones ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['ok' => false, 'error' => 'metodo'], 405);
$in = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($in)) out(['ok' => false, 'error' => 'datos'], 400);
$accion = (string)($in['accion'] ?? '');
$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';

if ($accion === 'registro' || $accion === 'acceso') {
    if (!empty($in['web'])) out(['ok' => true]); // campo trampa para robots
    $email = mb_strtolower(limpiar((string)($in['email'] ?? ''), 120));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) out(['ok' => false, 'error' => 'email'], 400);
    if (!limite("ip:$ip", 15, 3600) || !limite("mail:$email", 4, 3600)) out(['ok' => false, 'error' => 'espera'], 429);
    $f = fusuario($email); $u = leer($f); $lang = lengua($in['lang'] ?? 'hy');
    if ($accion === 'acceso') {
        if ($u) { $u['lang'] = $lang; escribir($f, $u); correo_enlace($u, 'in', nuevo_token('verif', $email, DUR_VERIF)); }
        out(['ok' => true]); // misma respuesta exista o no (no revela quién tiene cuenta)
    }
    $nombre = limpiar((string)($in['name'] ?? ''), 60);
    $pets = mascotas($in['pets'] ?? []);
    if ($nombre === '' || !$pets || $pets[0]['name'] === '') out(['ok' => false, 'error' => 'faltan'], 400);
    if ($u && !empty($u['verified'])) { $u['lang'] = $lang; escribir($f, $u); correo_enlace($u, 'in', nuevo_token('verif', $email, DUR_VERIF)); out(['ok' => true, 'existe' => true]); }
    $u = ['email' => $email, 'name' => $nombre, 'phone' => limpiar((string)($in['phone'] ?? ''), 30), 'pets' => $pets, 'lang' => $lang,
          'verified' => false, 'created' => $u['created'] ?? date('c'), 'updated' => date('c'), 'boxStart' => null];
    escribir($f, $u);
    if (!correo_enlace($u, 'reg', nuevo_token('verif', $email, DUR_VERIF))) out(['ok' => false, 'error' => 'envio'], 500);
    out(['ok' => true]);
}

if ($accion === 'verificar') {
    $tok = (string)($in['token'] ?? '');
    if (!preg_match('/^[A-Za-z0-9_-]{40,60}$/', $tok)) out(['ok' => false, 'error' => 'enlace'], 400);
    $ft = ftoken($tok); $t = leer($ft);
    if (!$t || $t['tipo'] !== 'verif' || $t['exp'] < time()) { if ($t) @unlink($ft); out(['ok' => false, 'error' => 'caducado'], 410); }
    @unlink($ft);
    $f = fusuario($t['email']); $u = leer($f);
    if (!$u) out(['ok' => false, 'error' => 'caducado'], 410);
    $nueva = empty($u['verified']);
    $u['verified'] = true; $u['updated'] = date('c'); escribir($f, $u);
    if ($nueva) aviso_nueva($u);
    out(['ok' => true, 'nueva' => $nueva, 'sesion' => nuevo_token('sesion', $u['email'], DUR_SESION), 'cuenta' => publico($u)]);
}


/* ---------- panel de administración ---------- */
function correo_admin(string $email, string $tok): bool {
    $url = WEB . '/admin/?t=' . urlencode($tok);
    $e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $html = '<!doctype html><html lang="es"><body style="margin:0;background:#fff7ec;font-family:Nunito,Arial,sans-serif;color:#22192e">'
      . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fff7ec;padding:28px 12px"><tr><td align="center">'
      . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#fff;border:3px solid #22192e;border-radius:28px;overflow:hidden">'
      . '<tr><td style="background:#22192e;padding:20px 24px 0" align="center"><img src="' . WEB . '/img/toby-cachorro.png" width="110" height="110" alt="Toby" style="display:block;border:0"></td></tr>'
      . '<tr><td style="padding:24px 28px"><h1 style="margin:0 0 10px;font-size:24px;font-weight:900">Panel de Toby</h1>'
      . '<p style="margin:0 0 20px;font-size:16px;line-height:1.5;color:#4a3f55">Pulsa el botón para entrar en el panel de administración de toby.am. El enlace vale 24 horas y una sola vez.</p>'
      . '<table role="presentation" cellpadding="0" cellspacing="0"><tr><td style="background:#22192e;border-radius:999px"><a href="' . $e($url) . '" style="display:inline-block;padding:14px 28px;color:#fff;font-size:16px;font-weight:900;text-decoration:none">Entrar en el panel</a></td></tr></table>'
      . '<p style="margin:18px 0 0;font-size:13px;color:#7a6f85">Si no has pedido este correo, ignóralo: nadie puede entrar sin este enlace.</p></td></tr></table></td></tr></table></body></html>';
    return enviar($email, 'Entrar en el panel · Toby', $html, "Entrar en el panel de Toby:\n$url\n\nEl enlace vale 24 horas y una sola vez.");
}
function sesion_admin(): ?string {
    $tok = (string)($_SERVER['HTTP_X_TOBY_ADMIN'] ?? '');
    if (!preg_match('/^[A-Za-z0-9_-]{40,60}$/', $tok)) return null;
    $t = leer(ftoken($tok));
    if (!$t || $t['tipo'] !== 'admin' || $t['exp'] < time() || !in_array($t['email'], ADMINS, true)) return null;
    return $t['email'];
}
if (strncmp($accion, 'admin_', 6) === 0) {
    if ($accion === 'admin_acceso') {
        $email = mb_strtolower(limpiar((string)($in['email'] ?? ''), 120));
        if (!limite("ip:$ip", 15, 3600)) out(['ok' => false, 'error' => 'espera'], 429);
        if (in_array($email, ADMINS, true) && limite("adm:$email", 5, 3600)) correo_admin($email, nuevo_token('adminverif', $email, DUR_VERIF));
        out(['ok' => true]);
    }
    if ($accion === 'admin_verificar') {
        $tok = (string)($in['token'] ?? '');
        if (!preg_match('/^[A-Za-z0-9_-]{40,60}$/', $tok)) out(['ok' => false, 'error' => 'enlace'], 400);
        $ft = ftoken($tok); $t = leer($ft); if ($t) @unlink($ft);
        if (!$t || $t['tipo'] !== 'adminverif' || $t['exp'] < time() || !in_array($t['email'], ADMINS, true)) out(['ok' => false, 'error' => 'caducado'], 410);
        out(['ok' => true, 'sesion' => nuevo_token('admin', $t['email'], DUR_ADMIN), 'email' => $t['email']]);
    }
    $adm = sesion_admin();
    if (!$adm) out(['ok' => false, 'error' => 'sesion'], 401);
    if ($accion === 'admin_lista') {
        $l = [];
        foreach (glob("$BASE/usuarios/*.json") ?: [] as $f) { $u = leer($f); if ($u) $l[] = $u + ['verified' => false]; }
        usort($l, fn($a, $b) => strcmp($b['created'] ?? '', $a['created'] ?? ''));
        out(['ok' => true, 'yo' => $adm, 'clientes' => $l]);
    }
    if ($accion === 'admin_borrar') {
        $email = mb_strtolower(limpiar((string)($in['email'] ?? ''), 120));
        $f = fusuario($email); if (is_file($f)) @unlink($f);
        out(['ok' => true]);
    }
    if ($accion === 'admin_salir') { @unlink(ftoken((string)$_SERVER['HTTP_X_TOBY_ADMIN'])); out(['ok' => true]); }
    out(['ok' => false, 'error' => 'accion'], 400);
}

$s = sesion();
if (!$s) out(['ok' => false, 'error' => 'sesion'], 401);
$u = $s['u'];
if ($accion === 'yo') out(['ok' => true, 'cuenta' => publico($u)]);
if ($accion === 'guardar') {
    $c = (array)($in['cuenta'] ?? []);
    if (isset($c['name']) && limpiar((string)$c['name'], 60) !== '') $u['name'] = limpiar((string)$c['name'], 60);
    if (isset($c['phone'])) $u['phone'] = limpiar((string)$c['phone'], 30);
    if (isset($c['pets'])) { $p = mascotas($c['pets']); if ($p) $u['pets'] = $p; }
    if (array_key_exists('boxStart', $c)) $u['boxStart'] = preg_match('/^\d{4}-\d{2}-\d{2}/', (string)$c['boxStart']) ? substr((string)$c['boxStart'], 0, 10) : null;
    if (isset($c['lang'])) $u['lang'] = lengua($c['lang']);
    $u['updated'] = date('c'); escribir(fusuario($u['email']), $u);
    out(['ok' => true, 'cuenta' => publico($u)]);
}
if ($accion === 'salir') { @unlink(ftoken($s['tok'])); out(['ok' => true]); }
out(['ok' => false, 'error' => 'accion'], 400);
