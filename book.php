<?php require 'config.php';
$u = user(); if (!$u) { flash('Sign in to book a session.'); go('auth.php'); }
$now = date('Y-m-d H:i:s'); $limit = date('Y-m-d H:i:s', time() + 86400);
function mine($id) { global $limit; return q('SELECT b.* FROM bookings b JOIN slots s ON s.id=b.slot_id WHERE b.id=? AND b.user_id=? AND s.starts_at>?', [(int)$id, user()['id'], $limit])->fetch(); }
function notify($subject, $text) { if (!@mail(NOTIFY_EMAIL, $subject, $text, 'Content-Type: text/plain; charset=UTF-8')) error_log("Email failed: $subject"); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf(); $db->beginTransaction();
  if (isset($_POST['cancel'])) {
    if ($old = mine($_POST['cancel'])) { q('DELETE FROM bookings WHERE id=?', [$old['id']]); $db->commit(); notify('Booking cancelled', "{$u['name']} ({$u['email']}) cancelled a booking."); flash('Booking cancelled.'); }
    else { $db->rollBack(); flash('That booking can no longer be changed online.'); }
    go('book.php');
  }
  $old = mine($_POST['move'] ?? 0);
  $kind = $old ? $old['kind'] : (($_POST['kind'] ?? '') === 'call' ? 'call' : 'session');
  $s = q('SELECT * FROM slots WHERE id=? AND is_open=1 AND starts_at>? FOR UPDATE', [(int)($_POST['slot'] ?? 0), $now])->fetch();
  $error = '';
  if (!empty($_POST['move']) && !$old) $error = 'That booking can no longer be changed online.';
  elseif (!$s || q('SELECT 1 FROM bookings WHERE slot_id=?', [$s['id']])->fetch()) $error = 'That time is no longer available.';
  elseif (!$old && $kind === 'call' && q("SELECT 1 FROM bookings WHERE user_id=? AND kind='call'", [$u['id']])->fetch()) $error = 'You have already booked your free call.';
  if ($error) { $db->rollBack(); flash($error); go('book.php'); }
  if ($old) q('DELETE FROM bookings WHERE id=?', [$old['id']]);
  q('INSERT INTO bookings (slot_id,user_id,kind,fee) VALUES (?,?,?,?)', [$s['id'], $u['id'], $kind, $old ? $old['fee'] : ($kind === 'call' ? 0 : FEE_KSH)]);
  $db->commit();
  notify($old ? 'Booking rescheduled' : 'New therapy booking', "{$u['name']} ({$u['email']}) requested a $kind on ".when($s['starts_at']));
  flash('Requested for '.when($s['starts_at']).'. It will show as approved once confirmed.'); go('book.php');
}
$days = [];
foreach (q('SELECT s.* FROM slots s LEFT JOIN bookings b ON b.slot_id=s.id WHERE b.id IS NULL AND s.is_open=1 AND s.starts_at>? ORDER BY s.starts_at', [date('Y-m-d H:i:s')]) as $s)
  $days[substr($s['starts_at'], 0, 10)][] = $s;
top('Book a session'); ?>
<h1><?= isset($_GET['move']) ? 'Choose a new time' : 'Choose a time' ?></h1><p>Times are East Africa Time.</p>
<?php if (!$days) echo '<p>No open times right now. Please check again soon.</p>'; ?>
<form method="post" data-confirm="Request this time?"><?= csrf() ?><input type="hidden" name="move" value="<?= (int)($_GET['move'] ?? 0) ?>">
<?php if (!isset($_GET['move'])): ?><label>Booking type<select name="kind"><option value="session">50-minute session, Ksh <?= number_format(FEE_KSH) ?></option><option value="call" <?= ($_GET['type'] ?? '') === 'call' ? 'selected' : '' ?>>Free 15-minute call</option></select></label><?php endif ?>
<?php foreach ($days as $day => $slots): ?><h3><?= date('l, j F', strtotime($day)) ?></h3><div class="times">
<?php foreach ($slots as $s): ?><label class="chip"><input type="radio" name="slot" value="<?= $s['id'] ?>" required><span><?= date('g:i a', strtotime($s['starts_at'])) ?></span></label>
<?php endforeach ?></div><?php endforeach ?>
<?php if ($days) echo '<button>Request booking</button>'; ?></form>
<h2>My bookings</h2><ul>
<?php foreach (q('SELECT b.*, s.starts_at FROM bookings b JOIN slots s ON s.id=b.slot_id WHERE b.user_id=? ORDER BY s.starts_at', [$u['id']]) as $b): ?>
<li><?= e(when($b['starts_at']).': '.$b['kind'].', '.$b['status']) ?>
<?php if ($b['starts_at'] > $limit): ?> <a href="book.php?move=<?= $b['id'] ?>">Reschedule</a>
<form method="post" class="inline" data-confirm="Cancel this booking?"><?= csrf() ?><button class="link" name="cancel" value="<?= $b['id'] ?>">Cancel</button></form><?php endif ?></li>
<?php endforeach ?></ul>
<?php bottom();
