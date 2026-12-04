<?php
declare(strict_types=1);

date_default_timezone_set('Africa/Addis_Ababa');

define('DB_HOST', 'localhost');
define('DB_NAME', 'amu_ecsf_learning');
define('DB_USER', 'root');
define('DB_PASS', ''); // Set your MySQL password here.

define('APP_NAME', 'AMU-ECSF Learning Materials');
define('BASE_URL', '/amu_ecsf_learning_materials'); // Change if your folder name differs.
define('UPLOAD_DIR', dirname(__DIR__) . '/storage/uploads');

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $secure,
        'samesite' => 'Lax'
    ]);
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check config/config.php and import database.sql.');
}
