<?php require 'config.php';
if (isset($_GET['article'])) {
  $a = q('SELECT * FROM articles WHERE id=?', [(int)$_GET['article']])->fetch();
  if (!$a) go('index.php');
  top($a['title']); ?>
  <article><h1><?= e($a['title']) ?></h1><p><?= nl2br(e($a['body'])) ?></p><p><a class="btn" href="book.php">Book a session</a></p><a href="index.php#articles">Back to articles</a></article>
<?php bottom(); exit; }
top(SITE); ?>
<section class="hero">
  <div><h1>The child you were still deserves to be heard.</h1>
  <p>Therapy for emotional healing, self-discovery and growth, at a pace that feels safe.</p>
  <a class="btn" href="book.php?type=call">Book a free 15-minute call</a></div>
  <?php if (is_file(__DIR__.'/photo.jpg')): ?>
  <img class="arch" src="photo.jpg" alt="<?= e(THERAPIST) ?>">
  <?php else: ?><div class="arch empty">Photo of <?= e(THERAPIST) ?></div><?php endif ?>
</section>
<section><h2>About <?= e(THERAPIST) ?></h2>
  <p>I am a psychologist and therapist with a Master's degree in Psychology, specialising in inner child healing.</p>
  <p>Old hurts can quietly shape how we love, work and see ourselves. Together we make room for that younger part of you, understand what it needed, and help you release what you no longer have to carry.</p>
  <p>Languages: English and Swahili.<?php if (LICENCE) echo ' Licence: '.e(LICENCE); ?></p>
</section>
<section><h2>Is this you?</h2><ul>
<li>You people-please, then feel invisible.</li><li>You feel like a child in adult relationships.</li>
<li>You overreact, then feel ashamed.</li><li>You find it hard to say no or ask for help.</li></ul>
<a href="#quiz">Take the 2-minute inner child quiz</a></section>
<section><h2>What happens first</h2><ol><li>Book a time.</li><li>Have a free 15-minute call.</li><li>Come to your first session.</li><li>Agree a healing plan together.</li></ol></section>
<!--<section class="box"><h2>Fees</h2><p>50 minutes: Ksh <?= number_format(FEE_KSH) ?>. Online or in person. Discovery call: free.</p></section> -->
<section id="quiz"><h2>Is your inner child asking for attention?</h2><p>A short reflection, not a diagnosis. Your answers are not saved.</p>
<form id="quizform"><?php foreach (['I worry people will leave me.','I say yes when I mean no.','Small criticism feels very big.','I find it hard to rest without guilt.','I hide what I feel to keep the peace.'] as $i => $text): ?>
<label><?= $text ?><select name="q<?= $i ?>" required><option value="">Choose</option><option value="0">Rarely</option><option value="1">Sometimes</option><option value="2">Often</option></select></label>
<?php endforeach ?><button>See my result</button></form>
<div id="result" class="box" hidden><p></p><a class="btn" href="book.php?type=call">Book a free call</a></div></section>
<section id="articles"><h2>Learn and reflect</h2>
<div class="filters"><input id="search" type="search" placeholder="Search articles" aria-label="Search articles">
<select id="category" aria-label="Category"><option value="">All topics</option><?php foreach (CATEGORIES as $c) echo '<option>'.e($c).'</option>'; ?></select></div>
<div id="carousel">
<?php foreach (q('SELECT * FROM articles ORDER BY created_at DESC, id DESC') as $a): ?>
<a class="item" data-cat="<?= e($a['category']) ?>" data-text="<?= e($a['title'].' '.$a['body']) ?>" href="index.php?article=<?= $a['id'] ?>"><small><?= e($a['category']) ?></small><h3><?= e($a['title']) ?></h3><p><?= e(mb_strimwidth($a['body'],0,120,'…')) ?></p></a>
<?php endforeach ?></div>
<button type="button" data-slide="-1">Previous</button> <button type="button" data-slide="1">Next</button></section>
<?php $reviews = q('SELECT * FROM testimonials ORDER BY id DESC')->fetchAll(); if ($reviews): ?>
<section><h2>Client words</h2><?php foreach ($reviews as $t) echo '<blockquote>'.str_repeat('★',(int)$t['stars']).'<p>'.e($t['quote']).'</p><cite>'.e($t['label']).'</cite></blockquote>'; ?></section><?php endif ?>
<section><h2>Questions you may be shy to ask</h2>
<?php foreach (['Is it confidential?'=>'Yes, what you share is private. The exceptions are serious risk of harm to you or someone else, or when the law requires it.','Can I cry?'=>'Of course. Tears are welcome here.','What if I don’t know what to say?'=>'That is fine. We start wherever you are, and I will guide you.','Can I cancel?'=>'Yes. Cancel or reschedule from My bookings up to 24 hours before.'] as $question => $answer) echo "<details><summary>$question</summary><p>$answer</p></details>"; ?></section>
<?php bottom();
