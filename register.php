<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $studentId = trim($_POST['student_id'] ?? '');
    $year = $_POST['year_level'] ?? '';
    $department = trim($_POST['department'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $studentId === '' ||
        !in_array($year, year_levels(), true) || $department === '' || strlen($password) < 8) {
        $errors[] = 'Complete all fields. Password must contain at least 8 characters.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (full_name,email,student_id,password_hash,role,year_level,department) VALUES (?,?,?,?, "student",?,?)');
            $stmt->execute([$name,$email,$studentId,password_hash($password,PASSWORD_DEFAULT),$year,$department]);
            flash('Account created. You can now sign in.');
            redirect('login.php');
        } catch (PDOException $e) { $errors[] = 'Email or Student ID is already registered.'; }
    }
}
$pageTitle = 'Create Account';
require __DIR__ . '/includes/header.php';
?>
<h1>Create student account</h1><p class="muted">Register to contribute and access the academic resource library.</p>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" class="card">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Full name</label><input name="full_name" required maxlength="150">
<div class="form-grid"><div><label>Email</label><input type="email" name="email" required></div><div><label>Student ID</label><input name="student_id" required></div></div>
<div class="form-grid"><div><label>Academic year</label><select name="year_level" required><option value="">Select year</option><?php foreach(year_levels() as $y): ?><option><?= e($y) ?></option><?php endforeach; ?></select></div><div><label>Department / Program</label><input name="department" required placeholder="Enter your department"></div></div>
<label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required>
<p class="help">Use your correct student details. Accounts can be disabled by the administrator.</p>
<button class="btn" type="submit">Create account</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
