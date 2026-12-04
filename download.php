<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare("SELECT * FROM materials WHERE id=? AND status='approved'");$stmt->execute([$id]);$m=$stmt->fetch();
if(!$m){http_response_code(404);exit('Material not found or not approved.');}
$path=UPLOAD_DIR.'/'.$m['stored_name'];
if(!is_file($path)){http_response_code(404);exit('Stored file is missing. Contact the administrator.');}
$pdo->prepare('UPDATE materials SET downloads=downloads+1 WHERE id=?')->execute([$id]);
$filename=preg_replace('/[^A-Za-z0-9._-]/','_',basename($m['original_name']));
header('X-Content-Type-Options: nosniff');
header('Content-Type: application/octet-stream');
header('Content-Length: '.filesize($path));
header('Content-Disposition: attachment; filename="'.$filename.'"');
readfile($path);exit;
