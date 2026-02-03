<?php
// config/db.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', '/coursework_fullStack');

// simple error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// database details
$host = '127.0.0.1';
$dbName = 'student_management_system';
$username = 'root';
$password = ''; 
$port = '3307';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbName;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}

// --- Helper Functions ---

function clean_input($data) {
    $data = trim($data);
    $data = htmlspecialchars($data); // basic XSS protection
    return $data;
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    return false;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: " . BASE_URL . "/public/login.php");
        exit();
    }
}

function set_flash_message($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function display_flash_message() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo "<div class='alert alert-{$f['type']}'>{$f['msg']}</div>";
        unset($_SESSION['flash']);
    }
}
?>
