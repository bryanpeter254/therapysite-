<?php require 'config.php';
if ((user()['role'] ?? '') !== 'admin') go('auth.php');
if (isset($_GET['export'])) {
  header('Content-Type: text/csv; charset=UTF-8'); header('Content-Disposition: attachment; filename="clients.csv"');
  $out = fopen('php://output', 'w'); fputcsv($out, ['Name','Email'], ',', '"', '');
  foreach (q("SELECT name,email FROM users WHERE role='client' ORDER BY name") as $c)
    fputcsv($out, array_map(fn($v) => preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v, array_values($c)), ',', '"', '');
  exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf(); $a = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
  if ($a === 'open') {
    foreach ($_POST['times'] ?? [] as $t) {
      $at = strtotime($_POST['date'].' '.$t);
      if ($at > time()) q('INSERT INTO slots (starts_at) VALUES (?) ON DUPLICATE KEY UPDATE is_open=1', [date('Y-m-d H:i:s', $at)]);
    }
  } elseif ($a === 'closeday') q('UPDATE slots SET is_open=0 WHERE DATE(starts_at) BETWEEN ? AND ?', [$_POST['date'], ($_POST['to'] ?? '') ?: $_POST['date']]);
  elseif ($a === 'approve') q("UPDATE bookings SET status='approved' WHERE id=?", [$id]);
  elseif ($a === 'review' && trim($_POST['quote'])) q('INSERT INTO testimonials (label,quote,stars) VALUES (?,?,?)', [trim($_POST['label']), trim($_POST['quote']), max(1, min(5, (int)$_POST['stars']))]);
  elseif ($a === 'unreview') q('DELETE FROM testimonials WHERE id=?', [$id]);
  elseif ($a === 'toggle') q('UPDATE slots SET is_open=1-is_open WHERE id=?', [$id]);
  elseif ($a === 'cancel') q('DELETE FROM bookings WHERE id=?', [$id]);
  elseif ($a === 'delete') q('DELETE FROM articles WHERE id=?', [$id]);
  elseif ($a === 'save' && trim($_POST['title']) && trim($_POST['body'])) {
    if ($id) q('UPDATE articles SET title=?, body=?, category=? WHERE id=?', [trim($_POST['title']), trim($_POST['body']), $_POST['category'], $id]);
    else q('INSERT INTO articles (title,body,category) VALUES (?,?,?)', [trim($_POST['title']), trim($_POST['body']), $_POST['category']]);
  }
  flash('Saved.'); go('admin.php');
}
function btn($action, $id, $label, $confirm = '') {
  echo '<form method="post" class="inline" data-confirm="'.e($confirm).'">'.csrf().'<input type="hidden" name="id" value="'.(int)$id.'"><button class="link" name="action" value="'.$action.'">'.$label.'</button></form>';
}
$edit = q('SELECT * FROM articles WHERE id=?', [(int)($_GET['edit'] ?? 0)])->fetch();
$now = date('Y-m-d H:i:s');
top('Admin'); ?>
<h1>Your practice</h1>
<p>Approved session fees this month: Ksh <?= number_format((int)q("SELECT SUM(b.fee) FROM bookings b JOIN slots s ON s.id=b.slot_id WHERE b.status='approved' AND DATE_FORMAT(s.starts_at,'%Y-%m')=?", [date('Y-m')])->fetchColumn()) ?>. <a href="admin.php?export=1">Export client list</a></p>
<?php foreach (['Today’s clients' => 'DATE(s.starts_at)=?', 'Later bookings' => 'DATE(s.starts_at)>?'] as $heading => $where) {
  echo "<h2>$heading</h2><ul>";
  foreach (q("SELECT b.*, s.starts_at, u.name, u.email FROM bookings b JOIN slots s ON s.id=b.slot_id JOIN users u ON u.id=b.user_id WHERE $where ORDER BY s.starts_at", [date('Y-m-d')]) as $b) {
    echo '<li>'.e(when($b['starts_at']).': '.$b['name'].', '.$b['email'].' ('.$b['kind'].', '.$b['status'].')');
    if ($b['status'] === 'pending') btn('approve', $b['id'], 'Approve');
    btn('cancel', $b['id'], 'Reject or cancel', 'Remove this booking? The client is not emailed.'); echo '</li>';
  }
  echo '</ul>';
} ?>
<h2>Availability</h2>
<form method="post" class="box"><?= csrf() ?>
  <label>Date<input type="date" name="date" min="<?= date('Y-m-d') ?>" required></label>
  <div class="times"><?php for ($h = 8; $h <= 18; $h++) echo '<label class="chip"><input type="checkbox" name="times[]" value="'.sprintf('%02d:00', $h).'"><span>'.date('g a', mktime($h, 0)).'</span></label>'; ?></div>
  <label>Holiday ends (optional, for closing)<input type="date" name="to"></label>
  <button name="action" value="open">Open selected times</button>
  <button name="action" value="closeday" class="alt">Close day or holiday</button></form>
<ul><?php foreach (q('SELECT s.*, b.id AS booked FROM slots s LEFT JOIN bookings b ON b.slot_id=s.id WHERE s.starts_at>? ORDER BY s.starts_at', [$now]) as $s) {
  echo '<li>'.e(when($s['starts_at'])).' ';
  if ($s['booked']) echo '(booked)'; else { echo $s['is_open'] ? '(open) ' : '(closed) '; btn('toggle', $s['id'], $s['is_open'] ? 'Close' : 'Open'); }
  echo '</li>'; } ?></ul>
<h2><?= $edit ? 'Edit article' : 'New article' ?></h2>
<form method="post" class="box"><?= csrf() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
  <label>Title<input name="title" maxlength="200" value="<?= e($edit['title'] ?? '') ?>" required></label>
  <label>Category<select name="category"><?php foreach (CATEGORIES as $c) echo '<option'.(($edit['category'] ?? '') === $c ? ' selected' : '').'>'.e($c).'</option>'; ?></select></label>
  <label>Article<textarea name="body" rows="10" required><?= e($edit['body'] ?? '') ?></textarea></label>
  <button name="action" value="save">Publish article</button></form>
<ul><?php foreach (q('SELECT id,title FROM articles ORDER BY id DESC') as $a) {
  echo '<li>'.e($a['title']).' <a href="admin.php?edit='.$a['id'].'">Edit</a> '; btn('delete', $a['id'], 'Delete', 'Delete this article?'); echo '</li>'; } ?></ul>
<h2>Testimonials</h2><p>Add only real client words, with their permission.</p>
<form method="post" class="box"><?= csrf() ?><label>Shown as<input name="label" placeholder="Woman, 28, Nairobi" maxlength="80" required></label>
<label>Their words<textarea name="quote" required></textarea></label><label>Stars<input type="number" name="stars" min="1" max="5" required></label>
<button name="action" value="review">Add testimonial</button></form>
<ul><?php foreach (q('SELECT * FROM testimonials') as $t) { echo '<li>'.e($t['label'].': '.$t['quote']); btn('unreview', $t['id'], 'Delete', 'Delete this testimonial?'); echo '</li>'; } ?></ul>
<?php bottom();
