<?php
// Edit these settings
const DB_HOST = 'localhost', DB_NAME = 'therapy', DB_USER = 'root', DB_PASS = '';
const NOTIFY_EMAIL = 'bryanpeter611@gmail.com';   // change to her official email later
const SITE = 'Jiamini Reinvention Hub';
const THERAPIST = 'Mary Murugi';
const FEE_KSH = 3500;            // confirm her real fee
const LICENCE = '';               // licence/registration no. (hidden if empty)
const CATEGORIES = ['Inner Child','Anxiety','Relationships','Trauma','Self-Love'];
const SETUP_KEY = 'change-this-secret';
date_default_timezone_set('Africa/Nairobi');

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$db = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS,
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }
function go($url) { header("Location: $url"); exit; }
function flash($m) { $_SESSION['flash'] = $m; }
function token() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf() { return '<input type="hidden" name="csrf" value="'.token().'">'; }
function check_csrf() { if (!hash_equals(token(), $_POST['csrf'] ?? '')) exit('Session expired. Go back and reload.'); }
function user() { return $_SESSION['user'] ?? null; }
function when($d) { return date('D j M Y, g:i a', strtotime($d)); }

function top($title) { $u = user(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title === SITE ? SITE : $title.' | '.SITE) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500&family=Nunito+Sans:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head><body>
<header><a class="brand" href="index.php"><?= e(SITE) ?></a><nav>
<a href="index.php#articles">Articles</a><a href="book.php">Book</a>
<?php if ($u && $u['role'] === 'admin') echo '<a href="admin.php">Admin</a>'; ?>
<?php if ($u): ?><form method="post" action="auth.php"><?= csrf() ?><button class="link" name="logout">Sign out</button></form>
<?php else: ?><a href="auth.php">Sign in</a><?php endif ?></nav></header><main>
<?php if (!empty($_SESSION['flash'])) { echo '<p class="flash">'.e($_SESSION['flash']).'</p>'; unset($_SESSION['flash']); }
}
function bottom() { echo '</main><footer>A calm, confidential space to heal.<br><strong>This is not an emergency service.</strong> In immediate danger, call 999 or 112. Kenya Red Cross support line: <a href="tel:1199">1199</a> (toll-free).</footer><script src="app.js"></script></body></html>'; }
