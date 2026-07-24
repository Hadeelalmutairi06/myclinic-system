<?php
/**
 * =====================================================================
 * Global Configuration
 * =====================================================================
 * Edit the constants below to match your environment.
 */

// ---- Database credentials ------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); 
define('DB_NAME', 'appointment_system'); // تم اعتماد القاعدة الصحيحة الشاملة هنا
define('DB_CHARSET', 'utf8mb4'); 

// ---- Application -----------------------------------------------------
define('APP_NAME', 'BluePeak Appointments');
define('BASE_URL', 'http://localhost/appointment-system/');
define('APP_URL', 'http://localhost/appointment-system/'); 
define('APP_TIMEZONE', 'UTC');

// ---- Security ----------------------------------------------------------
define('SESSION_NAME', 'appt_sess');
define('SESSION_LIFETIME', 60 * 60 * 4); // 4 hours

date_default_timezone_set(APP_TIMEZONE);

// ---- Secure session bootstrap ------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        // 'secure' => true, // enable this once serving over HTTPS
    ]);
    session_start();
}

// ---- Error reporting ----
error_reporting(E_ALL);
ini_set('display_errors', '1'); 
ini_set('log_errors', '1');

// ---- Autoload classes ----------------------------------------------------
spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../classes/' . $class . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';