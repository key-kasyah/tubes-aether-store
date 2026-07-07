<?php
// includes/auth.php
session_start();

// Flash Warning Messages
function set_warning($message) {
    $_SESSION['auth_warning'] = $message;
}

function get_warning() {
    if (isset($_SESSION['auth_warning'])) {
        $msg = $_SESSION['auth_warning'];
        unset($_SESSION['auth_warning']);
        return $msg;
    }
    return '';
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Auto-login via cookie
if (!is_logged_in() && isset($_COOKIE['aether_remember'])) {
    require_once __DIR__ . '/db.php';
    global $db;
    $token = $_COOKIE['aether_remember'];
    $decoded = base64_decode($token);
    if (strpos($decoded, ':') !== false) {
        list($uid, $hash) = explode(':', $decoded, 2);
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND password = ?");
        $stmt->execute([$uid, $hash]);
        $user = $stmt->fetch();
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
        } else {
            setcookie('aether_remember', '', time() - 3600, "/");
        }
    }
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        set_warning("Access Restricted: Please login to continue.");
        header("Location: login.php");
        exit;
    }
}

function require_admin() {
    if (!is_admin()) {
        set_warning("Access Restricted: Administrator privileges required.");
        header("Location: index.php");
        exit;
    }
}
?>
