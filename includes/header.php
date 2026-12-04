<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
$user = current_user();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#102746">
<meta name="description" content="AMU-ECSF academic learning material collection and sharing portal">
<link rel="manifest" href="<?= BASE_URL ?>/manifest.json">
<link rel="icon" href="<?= BASE_URL ?>/assets/icon-192.png">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
<title><?= e($pageTitle) ?></title>
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= BASE_URL ?>/index.php">
    <span class="brand-mark">E</span>
    <span>AMU-ECSF <small>ACADEMICS DEPARTMENT</small></span>
  </a>
  <nav>
    <?php if (is_logged_in()): ?>
      <a href="<?= BASE_URL ?>/dashboard.php">Dashboard</a>
      <a href="<?= BASE_URL ?>/materials.php">Materials</a>
      <?php if (($user['role'] ?? '') === 'admin'): ?><a href="<?= BASE_URL ?>/admin/review.php">Review uploads</a><?php endif; ?>
      <a href="<?= BASE_URL ?>/logout.php">Logout</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/login.php">Login</a>
      <a class="nav-cta" href="<?= BASE_URL ?>/register.php">Create account</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
