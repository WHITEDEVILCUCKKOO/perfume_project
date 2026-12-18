<?php

// =====================================================
// 01. AUTOMATIC ENVIRONMENT DETECTION
// =====================================================

$abhServerName = strtolower($_SERVER['SERVER_NAME'] ?? '');

$abhIsLocal = in_array($abhServerName, [
    'localhost',
    '127.0.0.1',
    '::1'
], true);

// Windows XAMPP CLI support
if (PHP_SAPI === 'cli' && PHP_OS_FAMILY === 'Windows') {
    $abhIsLocal = true;
}

// =====================================================
// 02. DATABASE CONFIGURATION
// =====================================================

if ($abhIsLocal) {

    // LOCAL XAMPP DATABASE
    $abhDbHost = '127.0.0.1';
    $abhDbPort = '3306';
    $abhDbName = 'universal_ecommerce_db';
    $abhDbUser = 'root';
    $abhDbPass = '';

} else {

    // LIVE CPANEL DATABASE
    $abhDbHost = 'localhost';
    $abhDbPort = '3306';
    $abhDbName = 'qkvpgvpx_extra';
    $abhDbUser = 'qkvpgvpx_extra_user';
    $abhDbPass = 'Z{@3i(dKC=kt1SrA';

}

// =====================================================
// 03. ERROR REPORTING
// =====================================================

error_reporting(E_ALL);

ini_set('display_errors', $abhIsLocal ? '1' : '0');
ini_set('log_errors', '1');

// =====================================================
// 04. SECURE SESSION CONFIGURATION
// =====================================================

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

$abhIsHttps = (
    !empty($_SERVER['HTTPS']) &&
    strtolower($_SERVER['HTTPS']) !== 'off'
);

if (session_status() === PHP_SESSION_NONE) {

    session_name('universal_shop');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'secure'   => $abhIsHttps,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// =====================================================
// 05. DATABASE CONNECTION
// =====================================================

try {

    $abhPdo = new PDO(
        "mysql:host={$abhDbHost};port={$abhDbPort};dbname={$abhDbName};charset=utf8mb4",
        $abhDbUser,
        $abhDbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $exception) {

    error_log(
        'Database connection failed: ' .
        $exception->getMessage()
    );

    http_response_code(500);

    if ($abhIsLocal) {

        die(
            'Database connection failed: ' .
            htmlspecialchars(
                $exception->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            )
        );

    }

    die('Database connection failed. Please try again later.');
}

// =====================================================
// 06. HTML ESCAPE FUNCTION
// =====================================================

function abh_e($s)
{
    return htmlspecialchars(
        (string) $s,
        ENT_QUOTES,
        'UTF-8'
    );
}

// =====================================================
// 07. CSRF TOKEN GENERATION
// =====================================================

function abh_csrf()
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

// =====================================================
// 08. CSRF TOKEN VERIFICATION
// =====================================================

function abh_csrf_ok()
{
    return isset($_POST['csrf']) &&
        is_string($_POST['csrf']) &&
        hash_equals(abh_csrf(), $_POST['csrf']);
}

// =====================================================
// 09. DATABASE QUERY HELPER
// =====================================================

function q($sql, $args = [])
{
    global $abhPdo;

    $s = $abhPdo->prepare($sql);

    $s->execute($args);

    return $s;
}

// =====================================================
// 10. ESCAPE HELPER
// =====================================================

function e($s)
{
    return abh_e($s);
}

// =====================================================
// 11. CSRF INPUT HELPER
// =====================================================

function csrf()
{
    echo '<input type="hidden" name="csrf" value="' .
        abh_e(abh_csrf()) . '">';
}

// =====================================================
// 12. POST REQUEST SECURITY
// =====================================================

function post()
{
    if (!abh_csrf_ok()) {

        throw new RuntimeException('Invalid session');

    }
}

// =====================================================
// 13. REDIRECT HELPER
// =====================================================

function go($url)
{
    header('Location: ' . $url);
    exit;
}

// =====================================================
// 14. WEBSITE SETTINGS HELPER
// =====================================================

function setting($key, $default = '')
{
    $value = q(
        'SELECT value FROM settings WHERE name = ?',
        [$key]
    )->fetchColumn();

    return $value === false ? $default : $value;
}