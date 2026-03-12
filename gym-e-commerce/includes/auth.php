<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn() { return isset($_SESSION['user_id']); }
function isAdmin() { return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true; }
function requireLogin() {
    if (!isLoggedIn()) { header('Location: ' . BASE_URL . '/pages/login.php'); exit; }
}
function requireAdmin() {
    if (!isAdmin()) { header('Location: ' . BASE_URL . '/admin/login.php'); exit; }
}
function redirect($url) { header("Location: $url"); exit; }
function sanitize($d) { return htmlspecialchars(strip_tags(trim($d))); }
function setFlash($type, $msg) { $_SESSION['flash'] = ['type'=>$type,'message'=>$msg]; }
function getFlash() {
    if (isset($_SESSION['flash'])) { $f=$_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}
?>
