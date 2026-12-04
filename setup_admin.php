<?php
require_once __DIR__ . '/includes/functions.php';
$count=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
if($count>0){exit('An administrator already exists. Delete setup_admin.php now.');}
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$password=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<10){$message='Enter a name, valid email and password of at least 10 characters.';}
 else{
  $stmt=$pdo->prepare("INSERT INTO users(full_name,email,password_hash,role,is_active) VALUES(?,?,?,'admin',1)");
  $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
  exit('Admin created successfully. Delete setup_admin.php immediately, then sign in.');
 }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Create first admin</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="container"><h1>Create first administrator</h1><p class="alert">Run this setup only once. Delete setup_admin.php after creating the admin.</p><?= e($message) ?><form method="post" class="card"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Full name</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Password (10+ characters)</label><input type="password" name="password" minlength="10" required><br><br><button class="btn">Create administrator</button></form></main></body></html>
