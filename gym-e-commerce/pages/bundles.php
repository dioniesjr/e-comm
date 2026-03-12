<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
$isLoggedIn = isLoggedIn(); $currentPage = 'bundles'; $flash = getFlash();
$db = getDB();
$bundles = $db->query("SELECT * FROM bundles ORDER BY price ASC")->fetch_all(MYSQLI_ASSOC);

$discounts = [5, 10, 15, 25];
$tags = ['Starter Session Bundle', 'Progression Session Bundle', 'Performance Bundle', 'Annual Elite Bundle'];
$featured = [false, true, false, false];
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – Bundles</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700;800;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head><body>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="section-header">
  <h1 class="section-title">BUNDLE DEALS <span class="accent">FOR YOU!</span></h1>
  <p class="section-desc">Train smarter, save bigger. Lock in your PEAKFORM bundle while it's on sale.</p>
</div>

<?php if (empty($bundles)): ?>
  <div class="empty-state"><h3>Bundles Coming Soon</h3><p>Check back shortly for our coaching bundles.</p></div>
<?php else: ?>

<!-- Show first 3 as cards -->
<div class="bundles-grid">
<?php
$featFlags = [false, true, false];
$discArr = [5, 10, 15];
$nameArr = ['Starter Session Bundle','Progression Session Bundle','Performance Bundle'];
$featArr = [
  ['1 Initial Consultation','Basic assessment','Starter guide PDF','Light accountability'],
  ['Consultation + Program Outline','Monthly progress check','Priority scheduling','Starter guide PDF','Light accountability','Refinement sessions'],
  ['Consultation + Program Outline','Bi-weekly progress check','Priority scheduling','Starter guide PDF','Light accountability','Refinement sessions','Form analysis videos','Training roadmap'],
];
$displayBundles = array_slice($bundles, 0, 3);
foreach ($displayBundles as $i => $b):
  $disc = $discArr[$i] ?? 5;
  $isFeat = $featFlags[$i] ?? false;
  $bname = $nameArr[$i] ?? $b['level'];
  $bfeats = $featArr[$i] ?? [];
?>
<div class="bundle-card <?= $isFeat?'featured':'' ?>">
  <?php if ($isFeat): ?><span class="bundle-tag">MOST POPULAR</span><?php endif; ?>
  <div class="bundle-off"><span class="bundle-off-pct"><?= $disc ?>%</span><br>OFF</div>
  <div class="bundle-price">₱ <?= number_format($b['price'],0) ?></div>
  <div class="bundle-sessions"><?= $b['number_of_sessions'] ?> Sessions</div>
  <div class="bundle-name"><?= htmlspecialchars($bname) ?></div>
  <ul class="bundle-features">
    <?php foreach ($bfeats as $feat): ?><li><?= $feat ?></li><?php endforeach; ?>
  </ul>
  <?php if ($isLoggedIn): ?>
    <a href="<?= BASE_URL ?>/pages/booking.php?bundle_id=<?= $b['bundle_ID'] ?>" class="btn <?= $isFeat?'btn-primary':'btn-dark' ?> btn-block">Book Now</a>
  <?php else: ?>
    <a href="<?= BASE_URL ?>/pages/login.php" class="btn <?= $isFeat?'btn-primary':'btn-dark' ?> btn-block">Get Started</a>
  <?php endif; ?>
</div>
<?php endforeach; ?>
</div>

<!-- Elite bundle (last one or 4th) -->
<?php $elite = count($bundles) >= 4 ? $bundles[3] : ($bundles[count($bundles)-1] ?? null); if ($elite): ?>
<div class="elite-wrap">
  <div class="elite-card">
    <div class="elite-off">25%<br>OFF</div>
    <div class="elite-info">
      <h2>ANNUAL ELITE BUNDLE</h2>
      <div class="elite-sessions"><?= $elite['number_of_sessions'] ?> SESSIONS</div>
      <div class="elite-price">₱ <?= number_format($elite['price'],0) ?></div>
      <ul class="elite-features">
        <li>Consultation + Program Outline</li><li>Starter guide PDF</li><li>Facility Booking</li>
        <li>Bi-weekly progress check</li><li>On-call Assistance</li><li>Form analysis videos</li>
        <li>Light accountability</li><li>Refinement sessions</li><li>Nutrition guidance</li>
        <li>Quarterly Performance Evaluations</li><li>Training roadmap</li><li>Priority scheduling</li>
      </ul>
      <?php if ($isLoggedIn): ?>
        <a href="<?= BASE_URL ?>/pages/booking.php?bundle_id=<?= $elite['bundle_ID'] ?>" class="btn btn-dark btn-lg" style="margin-top:20px;">Book Elite Bundle</a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/pages/login.php" class="btn btn-dark btn-lg" style="margin-top:20px;">Get Elite Access</a>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php endif; ?>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
