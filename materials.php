<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$q=trim($_GET['q']??'');$type=$_GET['type']??'';$year=$_GET['year']??'';
$sql="SELECT m.*,u.full_name AS uploader FROM materials m JOIN users u ON u.id=m.uploaded_by WHERE m.status='approved'";
$args=[];
if($q!==''){$sql.=" AND (m.title LIKE ? OR m.course_name LIKE ? OR m.course_code LIKE ? OR m.description LIKE ?)";$like='%'.$q.'%';array_push($args,$like,$like,$like,$like);}
if(in_array($type,material_types(),true)){$sql.=" AND m.material_type=?";$args[]=$type;}
if(in_array($year,year_levels(),true)){$sql.=" AND m.year_level=?";$args[]=$year;}
$sql.=" ORDER BY m.created_at DESC LIMIT 150";
$stmt=$pdo->prepare($sql);$stmt->execute($args);$rows=$stmt->fetchAll();
$pageTitle='Learning Material Library';require __DIR__.'/includes/header.php';
?>
<h1>Learning Material Library</h1><p class="muted">Approved resources shared by the AMU-ECSF student community.</p>
<form class="searchbar" method="get"><input name="q" placeholder="Search title, course or keyword..." value="<?= e($q) ?>">
<select name="type"><option value="">All material types</option><?php foreach(material_types() as $t): ?><option value="<?= e($t) ?>" <?= $type===$t?'selected':'' ?>><?= e($t) ?></option><?php endforeach; ?></select>
<select name="year"><option value="">All years</option><?php foreach(year_levels() as $y): ?><option <?= $year===$y?'selected':'' ?>><?= e($y) ?></option><?php endforeach; ?></select><button class="btn">Search</button></form>
<div class="table-wrap"><table><thead><tr><th>Material</th><th>Type</th><th>Target year</th><th>Course</th><th>Uploaded by</th><th>File</th></tr></thead><tbody>
<?php if(!$rows): ?><tr><td colspan="6">No approved materials found.</td></tr><?php endif; ?>
<?php foreach($rows as $m): ?><tr><td><div class="material-title"><?= e($m['title']) ?></div><span class="muted"><?= e($m['department']) ?> · <?= e($m['semester']) ?></span></td><td><?= e($m['material_type']) ?></td><td><?= e($m['year_level']) ?></td><td><?= e(trim(($m['course_code']??'').' '.($m['course_name']??'')) ?: '—') ?></td><td><?= e($m['uploader']) ?></td><td><a class="btn small" href="<?= BASE_URL ?>/download.php?id=<?= (int)$m['id'] ?>">Download</a><br><span class="help"><?= e(format_bytes((int)$m['file_size'])) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__.'/includes/footer.php'; ?>
