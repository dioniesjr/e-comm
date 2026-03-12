<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
if (isAdmin()) redirect(BASE_URL . '/admin/index.php');

// hardcoded admin credentials (pwede mamove sa db)
define('ADMIN_USER', 'Admin_01');
define('ADMIN_PASS', 'peakform2026');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['username'] === ADMIN_USER && $_POST['password'] === ADMIN_PASS) {
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_user'] = ADMIN_USER;
        redirect(BASE_URL . '/admin/index.php');
    } else { $error = 'Invalid credentials.'; }
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – Admin Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head><body>
<div class="admin-login-page">
  <div class="admin-login-left">
    <div style="text-align:center;">
      <div style="font-family:var(--font-display);font-size:52px;font-weight:900;"><span class="logo-peak">PEAK</span><span class="logo-form"> FORM</span></div>
      <p style="color:var(--gray);font-size:12px;margin-top:8px;letter-spacing:2px;">push further, get stronger, reach your peak.</p>
    </div>
  </div>
  <div class="admin-login-right">
    <div class="admin-login-box">
      <h1>Admin Portal</h1>
      <?php if ($error): ?><p style="color:var(--danger);font-size:13px;text-align:center;margin-bottom:14px;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <form method="POST">
        <div class="admin-form-group"><label class="admin-form-label">Username</label><input type="text" name="username" class="admin-form-control" required autocomplete="username"></div>
        <div class="admin-form-group"><label class="admin-form-label">Password</label><input type="password" name="password" class="admin-form-control" required></div>
        <button type="submit" class="btn btn-primary btn-block" style="width:100%;padding:12px;font-size:15px;border-radius:5px;margin-top:6px;">Login</button>
      </form>
    </div>
  </div>
</div>
</body></html>
