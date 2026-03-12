<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
unset($_SESSION['is_admin'], $_SESSION['admin_user']);
session_destroy();
header('Location: ' . BASE_URL . '/admin/login.php');
exit;
