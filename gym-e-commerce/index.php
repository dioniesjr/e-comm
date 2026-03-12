<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
$isLoggedIn = isLoggedIn();
$currentPage = 'index';
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – Push Further, Get Stronger</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<?php if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>" id="flashMsg"><?= htmlspecialchars($flash['message']) ?><button onclick="this.parentElement.remove()">✕</button></div>
<?php endif; ?>

<nav class="navbar">
  <a href="<?= BASE_URL ?>/index.php" class="nav-logo">
    <span class="logo-text"><span class="logo-peak">PEAK</span><span class="logo-form"> FORM</span></span>
    <img src="<?= BASE_URL ?>/assets/img/peakformnotext.png" alt="" class="logo-icon">
  </a>
  <div class="nav-links">
    <a href="<?= BASE_URL ?>/index.php" class="active">Home</a>
    <a href="<?= BASE_URL ?>/pages/about.php">About</a>
    <a href="<?= BASE_URL ?>/pages/coaches.php">Coaches</a>
    <a href="<?= BASE_URL ?>/pages/services.php">Services</a>
    <a href="<?= BASE_URL ?>/pages/bundles.php">Bundles</a>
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

<!-- hero -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <h1 class="hero-title">REACH BEYOND<br><span class="accent">THE PEAK</span></h1>
    <p class="hero-subtitle">Build consistency, push past your limits, and rise beyond what you thought possible—only at PEAKFORM.</p>
    <?php if ($isLoggedIn): ?>
      <a href="<?= BASE_URL ?>/pages/schedule.php" class="btn btn-primary btn-lg">Check Schedule</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/pages/register.php" class="btn btn-primary btn-lg">Join Now</a>
    <?php endif; ?>
  </div>
</section>

<!-- mga features -->
<div class="section-header">
  <span class="section-label">Why PEAKFORM</span>
  <h2 class="section-title">TRAIN <span class="accent">SMARTER</span></h2>
  <p class="section-desc">Everything you need to reach your peak — structured, guided, and personalized to you.</p>
</div>
<div class="features-grid">
  <div class="feature-card">
    <div class="feature-icon">🏋️</div>
    <div class="feature-title">Personalized Coaching</div>
    <p class="feature-text">Everybody is different—and so is every plan. We tailor your workouts, progressions, and coaching to match your goals, schedule, and lifestyle.</p>
  </div>
  <div class="feature-card">
    <div class="feature-icon">📅</div>
    <div class="feature-title">Flexible Sessions</div>
    <p class="feature-text">Choose your own schedule—morning, evening, or weekend sessions designed to fit your life. Book and manage everything online.</p>
  </div>
  <div class="feature-card">
    <div class="feature-icon">📈</div>
    <div class="feature-title">Results-Driven</div>
    <p class="feature-text">Progress isn't just expected—it's engineered. Regular check-ins, assessments, and program adjustments keep you on track.</p>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
