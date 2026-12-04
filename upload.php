<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$errors=[];
$allowed = [
 'pdf'=>['application/pdf'],
 'doc'=>['application/msword'],
 'docx'=>['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
 'ppt'=>['application/vnd.ms-powerpoint'],
 'pptx'=>['application/vnd.openxmlformats-officedocument.presentationml.presentation'],
 'xls'=>['application/vnd.ms-excel'],
 'xlsx'=>['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
 'txt'=>['text/plain'],
 'zip'=>['application/zip','application/x-zip-compressed'],
 'mp4'=>['video/mp4'],
 'mov'=>['video/quicktime']
];
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $title=trim($_POST['title']??'');$description=trim($_POST['description']??'');
 $type=$_POST['material_type']??'';$dept=trim($_POST['department']??'');
 $year=$_POST['year_level']??'';$courseCode=trim($_POST['course_code']??'');
 $courseName=trim($_POST['course_name']??'');$semester=$_POST['semester']??'Both / Not Specified';
 if($title===''||!in_array($type,material_types(),true)||$dept===''||!in_array($year,year_levels(),true)||!in_array($semester,['Semester 1','Semester 2','Both / Not Specified'],true)) $errors[]='Please complete all required fields.';
 if(empty($_FILES['material'])||$_FILES['material']['error']!==UPLOAD_ERR_OK) $errors[]='Choose a file to upload.';
 if(!$errors){
   $f=$_FILES['material'];$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
   $max=100*1024*1024;
   $finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($f['tmp_name']);
   if(!isset($allowed[$ext])||!in_array($mime,$allowed[$ext],true)) $errors[]='Unsupported file type. Allowed: PDF, Office files, TXT, ZIP, MP4 and MOV.';
   if($f['size']>$max) $errors[]='Maximum file size is 100 MB.';
   if(!is_dir(UPLOAD_DIR)&&!mkdir(UPLOAD_DIR,0750,true)) $errors[]='Could not create upload storage.';
   if(!is_writable(UPLOAD_DIR)) $errors[]='Upload storage is not writable.';
   if(!$errors){
     $stored=bin2hex(random_bytes(24)).'.'.$ext;
     if(move_uploaded_file($f['tmp_name'],UPLOAD_DIR.'/'.$stored)){
       $stmt=$pdo->prepare('INSERT INTO materials(title,description,material_type,department,year_level,course_code,course_name,semester,original_name,stored_name,mime_type,file_size,uploaded_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)');
       $stmt->execute([$title,$description,$type,$dept,$year,$courseCode,$courseName,$semester,basename($f['name']),$stored,$mime,$f['size'],current_user()['id']]);
       flash('Upload received. It will appear in the public library after admin approval.');
       redirect('dashboard.php');
     } else $errors[]='File upload failed.';
   }
 }
}
$pageTitle='Upload material';require __DIR__.'/includes/header.php';
?>
<h1>Contribute learning material</h1><p class="muted">Uploads are private until reviewed and approved by the Academics Admin.</p>
<?php foreach($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data" class="card">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Material title *</label><input name="title" required maxlength="200" value="<?= e($_POST['title']??'') ?>">
<label>Material type *</label><select name="material_type" required><option value="">Select type</option><?php foreach(material_types() as $t): ?><option <?= (($_POST['material_type']??'')===$t?'selected':'') ?>><?= e($t) ?></option><?php endforeach; ?></select>
<div class="form-grid"><div><label>Department / Program *</label><input name="department" required value="<?= e($_POST['department']??current_user()['department']??'') ?>"></div><div><label>Target academic year *</label><select name="year_level" required><option value="">Select year</option><?php foreach(year_levels() as $y): ?><option <?= (($_POST['year_level']??'')===$y?'selected':'') ?>><?= e($y) ?></option><?php endforeach; ?></select></div></div>
<div class="form-grid"><div><label>Course code</label><input name="course_code"></div><div><label>Course name</label><input name="course_name"></div></div>
<label>Semester</label><select name="semester"><option>Both / Not Specified</option><option>Semester 1</option><option>Semester 2</option></select>
<label>Description</label><textarea name="description"><?= e($_POST['description']??'') ?></textarea>
<label>Choose file *</label><input type="file" name="material" required accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.zip,.mp4,.mov">
<p class="help">Maximum 100 MB. Accepted: PDF, DOC/DOCX, PPT/PPTX, XLS/XLSX, TXT, ZIP, MP4 and MOV. Only upload material you have permission to share.</p>
<button class="btn" type="submit">Submit for review</button>
</form>
<?php require __DIR__.'/includes/footer.php'; ?>
