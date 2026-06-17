<?php

/**
 * =====================================================
 * PETTECH ONLINE SERVICES SYSTEM CONFIGURATION
 * =====================================================
 */

/*
|--------------------------------------------------------------------------
| SESSION START
|--------------------------------------------------------------------------
*/
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| ERROR REPORTING
|--------------------------------------------------------------------------
| Development Mode
| Change display_errors to 0 on live server
|--------------------------------------------------------------------------
*/

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

/*
|--------------------------------------------------------------------------
| TIMEZONE
|--------------------------------------------------------------------------
*/

date_default_timezone_set('Africa/Nairobi');

/*
|--------------------------------------------------------------------------
| APPLICATION CONSTANTS
|--------------------------------------------------------------------------
*/

define('APP_NAME', 'PETTECH ONLINE');
define('APP_VERSION', '1.0.0');

define('BASE_URL', 'http://localhost/pettechonlineservices/');

define('CURRENCY', 'KES');

define('ADMIN_EMAIL', 'pettechonlineservices@gmail.com');

define('UPLOAD_PATH', dirname(__DIR__) . '/uploads/');

define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

/*
|--------------------------------------------------------------------------
| DATABASE CONFIGURATION
|--------------------------------------------------------------------------
*/

define('DB_HOST', 'localhost');
define('DB_NAME', 'pettech_online');
define('DB_USER', 'root');
define('DB_PASS', '');

/*
|--------------------------------------------------------------------------
| DATABASE CONNECTION
|--------------------------------------------------------------------------
*/

try {

    $conn = new mysqli(
        DB_HOST,
        DB_USER,
        DB_PASS,
        DB_NAME
    );

    if ($conn->connect_error) {
        throw new Exception($conn->connect_error);
    }

    $conn->set_charset('utf8mb4');

} catch (Exception $e) {

    die("
        <h2>Database Connection Failed</h2>
        <p>{$e->getMessage()}</p>
    ");
}

/*
|--------------------------------------------------------------------------
| HELPER FUNCTIONS
|--------------------------------------------------------------------------
*/

function clean($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    header("Location: $url");
    exit;
}

function dd($data)
{
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    die();
}
?>