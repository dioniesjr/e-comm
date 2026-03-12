<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
if (isLoggedIn()) redirect(BASE_URL . '/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $pass = $_POST['password'];
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($pass, $user['credit_number'])) {
        $_SESSION['user_id'] = $user['user_ID'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['is_admin'] = false;
        setFlash('success', 'Welcome back, ' . $user['first_name'] . '!');
        redirect(BASE_URL . '/index.php');
    } else { $error = 'Invalid email or password.'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – Sign In</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-left">
    <div class="auth-brand">
  <img src="<?= BASE_URL ?>/assets/img/PeakFormLogo.png" alt="PEAK FORM" class="auth-logo-img">
</div>
  </div>
  <div class="auth-right">
    <div class="auth-box">
      <h2 class="auth-title">Login to your Account</h2>
      <?php if ($error): ?><p style="color:#e03b3b;background:rgba(224,59,59,0.1);padding:10px 16px;border-radius:6px;font-size:13px;margin-bottom:16px;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <form method="POST">
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required placeholder="juan@email.com"></div>
        <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required placeholder="••••••••••"></div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
        <p class="form-hint">No account? <a href="<?= BASE_URL ?>/pages/register.php">Sign up</a></p>
      </form>
    </div>
  </div>
</div>
</body></html>
