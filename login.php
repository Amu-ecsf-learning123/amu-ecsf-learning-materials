<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email=? AND is_active=1 LIMIT 1');
    $stmt->execute([$email]); $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>(int)$user['id'],'name'=>$user['full_name'],'email'=>$user['email'],'role'=>$user['role'],'year_level'=>$user['year_level']];
        redirect('dashboard.php');
    }
    $error = 'Incorrect email or password, or your account is inactive.';
}
$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<h1>Welcome back</h1><p class="muted">Sign in to the AMU-ECSF learning materials portal.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="card" style="max-width:480px">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Email address</label><input type="email" name="email" required autocomplete="username">
<label>Password</label><input type="password" name="password" required autocomplete="current-password">
<br><br><button class="btn" type="submit">Sign in</button>
<p class="help">New student? <a href="<?= BASE_URL ?>/register.php">Create an account</a></p>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
