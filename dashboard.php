<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$user = current_user();
if ($user['role'] === 'admin') {
    $total = (int)$pdo->query('SELECT COUNT(*) FROM materials')->fetchColumn();
    $pending = (int)$pdo->query("SELECT COUNT(*) FROM materials WHERE status='pending'")->fetchColumn();
    $approved = (int)$pdo->query("SELECT COUNT(*) FROM materials WHERE status='approved'")->fetchColumn();
    $users = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
} else {
    $stmt=$pdo->prepare('SELECT COUNT(*) FROM materials WHERE uploaded_by=?');$stmt->execute([$user['id']]);$total=(int)$stmt->fetchColumn();
    $stmt=$pdo->prepare("SELECT COUNT(*) FROM materials WHERE uploaded_by=? AND status='pending'");$stmt->execute([$user['id']]);$pending=(int)$stmt->fetchColumn();
    $stmt=$pdo->prepare("SELECT COUNT(*) FROM materials WHERE uploaded_by=? AND status='approved'");$stmt->execute([$user['id']]);$approved=(int)$stmt->fetchColumn();
}
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<h1>Hello, <?= e($user['name']) ?> 👋</h1>
<p class="muted"><?= e($user['role']==='admin'?'Academics Administrator':'Student') ?> · <?= e($user['year_level'] ?? 'Administration') ?></p>
<div class="grid">
 <div class="card"><div class="muted">Your / Total uploads</div><div class="stat"><?= $total ?></div></div>
 <div class="card"><div class="muted">Pending review</div><div class="stat"><?= $pending ?></div></div>
 <div class="card"><div class="muted">Approved materials</div><div class="stat"><?= $approved ?></div></div>
 <?php if($user['role']==='admin'): ?><div class="card"><div class="muted">Registered students</div><div class="stat"><?= $users ?></div></div><?php endif; ?>
</div>
<div class="section-head"><h2>Quick actions</h2></div>
<div class="grid">
 <div class="card"><div class="icon">⬆</div><h3>Contribute material</h3><p class="muted">Upload useful academic resources for other students.</p><a class="btn" href="<?= BASE_URL ?>/upload.php">Upload file</a></div>
 <div class="card"><div class="icon">▤</div><h3>Browse library</h3><p class="muted">Search approved materials shared by students.</p><a class="btn light" href="<?= BASE_URL ?>/materials.php">Open library</a></div>
 <?php if($user['role']==='admin'): ?><div class="card"><div class="icon">✓</div><h3>Review submissions</h3><p class="muted">Approve or reject pending contributions.</p><a class="btn" href="<?= BASE_URL ?>/admin/review.php">Review files</a></div><?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
