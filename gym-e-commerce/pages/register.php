<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
if (isLoggedIn()) redirect(BASE_URL . '/pages/profile.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = sanitize($_POST['first_name']);
    $last = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $contact = sanitize($_POST['contact']);
    $gender = sanitize($_POST['gender']);
    $height = (float)$_POST['height'];
    $bmi = (float)$_POST['bmi'];
    $health = sanitize($_POST['health_complication'] ?? '');
    $pass = $_POST['password'];
    $pass2 = $_POST['password2'];

    if ($pass !== $pass2) { $error = 'Passwords do not match.'; }
    elseif (strlen($pass) < 6) { $error = 'Password must be at least 6 characters.'; }
    else {
        $db = getDB();
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (first_name,last_name,gender,contact,height,bmi,health_complication,email,credit_number) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('ssssddsss', $first, $last, $gender, $contact, $height, $bmi, $health, $email, $hashed);
        if ($stmt->execute()) {
            setFlash('success', 'Account created! Please log in.');
            redirect(BASE_URL . '/pages/login.php');
        } else { $error = 'Email or contact already registered.'; }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – Create Account</title>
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
      <h2 class="auth-title">Create your Account</h2>
      <?php if ($error): ?><p style="color:#e03b3b;background:rgba(224,59,59,0.1);padding:10px 16px;border-radius:6px;font-size:13px;margin-bottom:16px;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <form method="POST">
        <div class="form-row">
          <div class="form-group"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" required placeholder="Juan"></div>
          <div class="form-group"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" required placeholder="Dela Cruz"></div>
        </div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required placeholder="juan@email.com"></div>
        <div class="form-group"><label class="form-label">Contact Number</label><input type="text" name="contact" class="form-control" required placeholder="+639XXXXXXXXX"></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Gender</label><select name="gender" class="form-control" required><option value="">Select</option><option>Male</option><option>Female</option><option>Other</option></select></div>
          <div class="form-group"><label class="form-label">Height (cm)</label><input type="number" name="height" class="form-control" step="0.1" required placeholder="170.0"></div>
        </div>
        <div class="form-group"><label class="form-label">BMI</label><input type="number" name="bmi" class="form-control" step="0.1" required placeholder="22.5"></div>
        <div class="form-group"><label class="form-label">Health Complications</label><input type="text" name="health_complication" class="form-control" placeholder="None"></div>
        <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required placeholder="••••••••••"></div>
        <div class="form-group"><label class="form-label">Re-Enter Password</label><input type="password" name="password2" class="form-control" required placeholder="••••••••••"></div>
        <button type="submit" class="btn btn-primary btn-block">Confirm</button>
        <p class="disclaimer">*subject to change</p>
        <p class="form-hint">Already have an account? <a href="<?= BASE_URL ?>/pages/login.php">Sign In</a></p>
      </form>
    </div>
  </div>
</div>
</body></html>
