
<?php
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1'
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'name' => $user['full_name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'year_level' => $user['year_level']
        ];

        redirect('dashboard.php');
    }

    $error = 'Incorrect email or password, or your account is inactive.';
}

$pageTitle = 'Login | AMU-ECSF';
require __DIR__ . '/includes/header.php';
?>

<style>
.login-wrapper {
    min-height: 78vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 35px 15px;
}

.login-card {
    width: 100%;
    max-width: 460px;
    background: #ffffff;
    padding: 38px;
    border-radius: 22px;
    box-shadow: 0 15px 45px rgba(16,39,70,.12);
    border: 1px solid #e8edf4;
}

.login-logo {
    width: 72px;
    height: 72px;
    border-radius: 20px;
    background: linear-gradient(135deg,#102746,#2467a8);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    font-weight: 800;
    margin: 0 auto 18px;
    box-shadow: 0 8px 20px rgba(16,39,70,.2);
}

.login-heading {
    text-align: center;
    color: #102746;
    font-size: 28px;
    margin: 0 0 8px;
}

.login-subtitle {
    text-align: center;
    color: #718096;
    font-size: 14px;
    margin-bottom: 28px;
}

.login-card label {
    display: block;
    color: #243b53;
    font-weight: 600;
    margin: 17px 0 8px;
    font-size: 14px;
}

.login-card input[type="email"],
.login-card input[type="password"],
.login-card input[type="text"] {
    width: 100%;
    padding: 14px 15px;
    border: 1px solid #d8e0eb;
    border-radius: 11px;
    background: #f8fafc;
    font-size: 15px;
    outline: none;
    transition: .2s;
    box-sizing: border-box;
}

.login-card input:focus {
    border-color: #2467a8;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(36,103,168,.12);
}

.password-box {
    position: relative;
}

.password-box input {
    padding-right: 75px !important;
}

.show-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #2467a8;
    font-weight: 600;
    cursor: pointer;
    font-size: 12px;
}

.login-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 17px 0 22px;
    font-size: 13px;
    color: #526477;
}

.remember-option {
    display: flex;
    align-items: center;
    gap: 7px;
}

.login-submit {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 11px;
    color: white;
    background: linear-gradient(135deg,#102746,#2467a8);
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.login-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(16,39,70,.2);
}

.login-register {
    text-align: center;
    color: #718096;
    font-size: 14px;
    margin-top: 25px;
}

.login-register a {
    color: #2467a8;
    font-weight: 700;
    text-decoration: none;
}

.login-register a:hover {
    text-decoration: underline;
}

.login-divider {
    height: 1px;
    background: #edf1f5;
    margin: 25px 0 18px;
}

.login-university {
    text-align: center;
    font-size: 11px;
    color: #94a3b8;
    letter-spacing: 1px;
}

.login-error {
    padding: 13px;
    border-radius: 10px;
    background: #fff1f1;
    border: 1px solid #ffd0d0;
    color: #b42318;
    font-size: 13px;
    margin-bottom: 18px;
}

@media(max-width:500px) {
    .login-card {
        padding: 27px 20px;
    }
    .login-heading {
        font-size: 24px;
    }
}
</style>

<div class="login-wrapper">
    <div class="login-card">

        <div class="login-logo">E</div>

        <h1 class="login-heading">Welcome Back!</h1>

        <p class="login-subtitle">
            AMU-ECSF Academic Learning Materials Portal
            <br>
            ወደ የትምህርት ማቴሪያል መድረካችን እንኳን በደህና መጡ
        </p>

        <?php if ($error): ?>
            <div class="login-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <input type="hidden" name="csrf"
                   value="<?= e(csrf_token()) ?>">

            <label for="email">Email Address / ኢሜይል</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email address"
                required
                autocomplete="username"
                value="<?= e($_POST['email'] ?? '') ?>"
            >

            <label for="password">Password / የይለፍ ቃል</label>

            <div class="password-box">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >

                <button
                    type="button"
                    class="show-password"
                    onclick="togglePassword()"
                    id="toggleText"
                >SHOW</button>
            </div>

            <div class="login-options">
                <label class="remember-option">
                    <input type="checkbox" name="remember" value="1">
                    Remember Me
                </label>
            </div>

            <button type="submit" class="login-submit">
                Sign In / ግባ
            </button>
        </form>

        <div class="login-register">
            New student? / አዲስ ተማሪ ነህ?
            <br>
            <a href="<?= BASE_URL ?>/register.php">
                Create an Account / መለያ ፍጠር
            </a>
        </div>

        <div class="login-divider"></div>

        <div class="login-university">
            AMU-ECSF · ACADEMICS DEPARTMENT
        </div>

    </div>
</div>

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const text = document.getElementById('toggleText');

    if (password.type === 'password') {
        password.type = 'text';
        text.textContent = 'HIDE';
    } else {
        password.type = 'password';
        text.textContent = 'SHOW';
    }
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
