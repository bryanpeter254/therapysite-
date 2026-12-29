<?php require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf();
  if (isset($_POST['logout'])) { $_SESSION = []; session_destroy(); go('index.php'); }
  $email = strtolower(trim($_POST['email'] ?? '')); $pass = $_POST['password'] ?? '';
  if (isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) { flash('Enter your name, a valid email and a password of 8+ characters.'); go('auth.php'); }
    if (q('SELECT 1 FROM users WHERE email=?', [$email])->fetch()) { flash('That email already has an account. Sign in instead.'); go('auth.php'); }
    q('INSERT INTO users (name,email,password) VALUES (?,?,?)', [$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
  }
  $u = q('SELECT * FROM users WHERE email=?', [$email])->fetch();
  if (!$u || !password_verify($pass, $u['password'])) { flash('Email or password is incorrect.'); go('auth.php'); }
  session_regenerate_id(true);
  unset($u['password']); $_SESSION['user'] = $u;
  go($u['role'] === 'admin' ? 'admin.php' : 'book.php');
}
top('Sign in'); ?>
<div class="cols">
<form method="post" class="box"><h2>Sign in</h2><?= csrf() ?>
  <label>Email<input type="email" name="email" required></label>
  <label>Password<input type="password" name="password" required></label>
  <button>Sign in</button></form>
<form method="post" class="box"><h2>Create an account</h2><?= csrf() ?>
  <label>Name<input name="name" required></label>
  <label>Email<input type="email" name="email" required></label>
  <label>Password (8+ characters)<input type="password" name="password" minlength="8" required></label>
  <button name="register">Create account</button></form>
</div>
<?php bottom();
