<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';
$flash = getFlash();
$isLoggedIn = isLoggedIn();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – <?= ucfirst($currentPage) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>" id="flashMsg">
  <?= htmlspecialchars($flash['message']) ?>
  <button onclick="this.parentElement.remove()">✕</button>
</div>
<?php endif; ?>
<nav class="navbar">
  <a href="<?= BASE_URL ?>/index.php" class="nav-logo">
    <span class="logo-text"><span class="logo-peak">PEAK</span><span class="logo-form"> FORM</span></span>
    <img src="<?= BASE_URL ?>/assets/img/peakformnotext.png" alt="" class="logo-icon">
  </a>
  <div class="nav-links">
    <a href="<?= BASE_URL ?>/index.php" class="<?= $currentPage==='index'?'active':'' ?>">Home</a>
    <a href="<?= BASE_URL ?>/pages/about.php" class="<?= $currentPage==='about'?'active':'' ?>">About</a>
    <a href="<?= BASE_URL ?>/pages/coaches.php" class="<?= $currentPage==='coaches'?'active':'' ?>">Coaches</a>
    <a href="<?= BASE_URL ?>/pages/services.php" class="<?= $currentPage==='services'?'active':'' ?>">Services</a>
    <a href="<?= BASE_URL ?>/pages/bundles.php" class="<?= $currentPage==='bundles'?'active':'' ?>">Bundles</a>
  </div>
  <div class="nav-actions">
    <?php if ($isLoggedIn): ?>
      <a href="<?= BASE_URL ?>/pages/schedule.php" class="btn btn-outline">Schedule</a>
      <a href="<?= BASE_URL ?>/pages/booking.php" class="btn btn-primary">Book Now</a>
      <a href="<?= BASE_URL ?>/pages/profile.php" class="nav-user">
        <span class="user-name"><?= htmlspecialchars($_SESSION['first_name'] . ' ' . $_SESSION['last_name']) ?></span>
        <div class="user-avatar"><?= strtoupper(substr($_SESSION['first_name'],0,1)) ?></div>
      </a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/pages/login.php" class="btn btn-primary">Sign In</a>
    <?php endif; ?>
  </div>
</nav>
