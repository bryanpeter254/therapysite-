<?php require 'config.php';
// Creates the single admin account. Delete this file afterwards.
if (q("SELECT 1 FROM users WHERE role='admin'")->fetch()) exit('Admin already exists. Delete setup.php.');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf();
  if (SETUP_KEY === 'change-this-secret') exit('First change SETUP_KEY in config.php.');
  if (!hash_equals(SETUP_KEY, $_POST['key']) || strlen($_POST['password']) < 8) exit('Wrong key or password too short.');
  q("INSERT INTO users (name,email,password,role) VALUES (?,?,?,'admin')", [THERAPIST, strtolower(trim($_POST['email'])), password_hash($_POST['password'], PASSWORD_DEFAULT)]);
  flash('Admin created. Now delete setup.php.'); go('auth.php');
}
top('Setup'); ?>
<form method="post" class="box"><h2>Create admin</h2><?= csrf() ?>
<label>Setup key<input type="password" name="key" required></label>
<label>Email<input type="email" name="email" required></label>
<label>Password<input type="password" name="password" minlength="8" required></label>
<button>Create admin</button></form>
<?php bottom();
