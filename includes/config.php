<?php

/**
 * =====================================================
 * PETTECH ONLINE SERVICES CONFIGURATION
 * =====================================================
 */

/*
|----------------------------------------------------------------------
| SESSION START
|----------------------------------------------------------------------
*/
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|----------------------------------------------------------------------
| ERROR REPORTING (DEV MODE)
|----------------------------------------------------------------------
*/
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

/*
|----------------------------------------------------------------------
| TIMEZONE
|----------------------------------------------------------------------
*/
date_default_timezone_set('Africa/Nairobi');

/*
|----------------------------------------------------------------------
| APPLICATION CONSTANTS
|----------------------------------------------------------------------
*/
define('APP_NAME', 'PETTECH ONLINE SERVICES');
define('APP_VERSION', '1.0.0');

define('BASE_URL', 'http://localhost/pettechonlineservices/');

define('CURRENCY', 'KES');

define('ADMIN_EMAIL', 'pettechonlineservices@gmail.com');

define('UPLOAD_PATH', __DIR__ . '/../uploads/');

define('MAX_FILE_SIZE', 5 * 1024 * 1024);

/*
|----------------------------------------------------------------------
| DATABASE CONFIGURATION
|----------------------------------------------------------------------
*/
define('DB_HOST', 'localhost');
define('DB_NAME', 'pettechonlineservices');
define('DB_USER', 'root');
define('DB_PASS', '');

/*
|----------------------------------------------------------------------
| DATABASE CONNECTION
|----------------------------------------------------------------------
*/
$conn = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME
);

if ($conn->connect_error) {
    die("
        <h2>Database Connection Failed</h2>
        <p>" . $conn->connect_error . "</p>
    ");
}

$conn->set_charset("utf8mb4");

/*
|----------------------------------------------------------------------
| HELPER FUNCTIONS
|----------------------------------------------------------------------
*/

/**
 * Use ONLY for database/input safety (NOT HTML encoding)
 */
function clean($data)
{
    return trim($data);
}

/**
 * Safe output for HTML display
 */
function escape($data)
{
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect helper
 */
function redirect($url)
{
    header("Location: $url");
    exit;
}

/**
 * Debug helper
 */
function dd($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
    die();
}
?>