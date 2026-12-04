<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Home | ' . APP_NAME;
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
 <div><div class="eyebrow">AMU-ECSF · ACADEMICS DEPARTMENT</div>
 <h1>Collect. Preserve.<br>Share Knowledge.</h1>
 <p>A shared academic resource library connecting Freshman students with learning materials contributed by senior and graduating-class students.</p>
 <a class="btn gold" href="<?= BASE_URL ?>/materials.php">Explore materials</a>
 <a class="btn light" href="<?= BASE_URL ?>/register.php">Join the platform</a></div>
 <div class="hero-symbol">▤</div>
</section>
<div class="section-head"><div><h2>One library for every year</h2><p class="muted">Find academic resources by year, course and material type.</p></div></div>
<div class="grid">
<?php foreach (['Lecture Notes','PDF Books','Assignments','Past Exams','PowerPoint','Lab Manuals','Reference Materials','Tutorial Videos','Research Papers','Other Documents'] as $type): ?>
 <div class="card"><div class="icon">▣</div><h3><?= e($type) ?></h3><p class="muted">Browse approved <?= e(strtolower($type)) ?>.</p></div>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
