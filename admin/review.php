<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$id=(int)($_POST['id']??0);$action=$_POST['action']??'';$note=trim($_POST['admin_note']??'');
 if(in_array($action,['approved','rejected'],true)){
  $stmt=$pdo->prepare("UPDATE materials SET status=?,admin_note=?,reviewed_by=?,reviewed_at=NOW() WHERE id=? AND status='pending'");
  $stmt->execute([$action,$note,current_user()['id'],$id]);
  flash('Submission review updated.');
 }
 redirect('admin/review.php');
}
$stmt=$pdo->query("SELECT m.*,u.full_name AS uploader,u.student_id FROM materials m JOIN users u ON u.id=m.uploaded_by WHERE m.status='pending' ORDER BY m.created_at ASC");
$rows=$stmt->fetchAll();$pageTitle='Review submissions';require __DIR__.'/../includes/header.php';
?>
<h1>Pending material submissions</h1><p class="muted">Review content and confirm it is appropriate to share before publishing.</p>
<?php if(!$rows): ?><div class="card">There are no pending submissions.</div><?php endif; ?>
<?php foreach($rows as $m): ?><div class="card" style="margin-bottom:15px">
 <div class="section-head"><div><h3><?= e($m['title']) ?></h3><span class="pill pending">Pending</span></div><span class="muted"><?= e($m['material_type']) ?></span></div>
 <p><?= nl2br(e($m['description'])) ?></p>
 <p class="help">Uploader: <?= e($m['uploader']) ?> (<?= e($m['student_id']??'') ?>) · <?= e($m['year_level']) ?> · <?= e($m['department']) ?> · <?= e(format_bytes((int)$m['file_size'])) ?></p>
 <p><strong>Course:</strong> <?= e($m['course_code']??'') ?> <?= e($m['course_name']??'') ?> · <strong>Semester:</strong> <?= e($m['semester']) ?></p>
 <form method="post" style="max-width:100%;padding:0;border:0;box-shadow:none">
 <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
 <label>Admin note (optional)</label><input name="admin_note" maxlength="500">
 <div style="display:flex;gap:8px;margin-top:12px"><button class="btn" name="action" value="approved">Approve & publish</button><button class="btn danger" name="action" value="rejected" data-confirm="Reject this material?">Reject</button></div>
 </form>
</div><?php endforeach; ?>
<?php require __DIR__.'/../includes/footer.php'; ?>
