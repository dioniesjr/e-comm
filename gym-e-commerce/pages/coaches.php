<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
$isLoggedIn = isLoggedIn(); $currentPage = 'coaches'; $flash = getFlash();
$db = getDB();
$coaches = $db->query("SELECT * FROM coach ORDER BY first_name")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – Coaches</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700;800;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head><body>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div style="background:linear-gradient(180deg,var(--black) 0%,rgba(26,107,204,0.15) 100%);position:relative;overflow:hidden;padding:80px 24px 60px;text-align:center;">
  <div style="position:absolute;top:0;left:0;right:0;bottom:0;background:url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1400&q=80') center/cover no-repeat;filter:brightness(0.15);"></div>
  <div style="position:relative;z-index:1;">
    <h1 style="font-family:var(--font-display);font-size:clamp(60px,10vw,110px);font-weight:900;text-transform:uppercase;letter-spacing:-3px;line-height:0.9;margin-bottom:16px;">MEET OUR <span class="text-blue">ROSTER</span></h1>
    <p style="color:var(--gray);max-width:560px;margin:0 auto;font-size:15px;line-height:1.7;">Our specialist coaches are certified experts in their respective fields. Each coach applies their focused knowledge to create personalized, results-driven programs tailored to every client's unique goals.</p>
    <p style="color:var(--gray);font-size:13px;margin-top:12px;">Coaches to join? Apply <a href="mailto:peakform99@gmail.com" style="color:var(--blue);">here</a> or send CV to peakform99@gmail.com</p>
  </div>
</div>

<div class="coaches-wrap">
  <div class="search-bar">
    <input type="text" id="coachSearch" placeholder="Search coaches..." oninput="filterCoaches(this.value)">
    <button onclick="filterCoaches(document.getElementById('coachSearch').value)">🔍</button>
  </div>
  <?php if (empty($coaches)): ?>
    <div class="empty-state"><h3>No Coaches Yet</h3><p>Our coaching roster is being assembled. Check back soon!</p></div>
  <?php else: ?>
    <?php foreach ($coaches as $coach): ?>
    <div class="coach-card" data-name="<?= htmlspecialchars($coach['first_name'].' '.$coach['last_name']) ?>">
      <div class="coach-avatar"><?= strtoupper(substr($coach['first_name'],0,1)) ?></div>
      <div class="coach-info">
        <div class="coach-name"><?= htmlspecialchars($coach['first_name'].' '.$coach['last_name']) ?></div>
        <div class="coach-meta">📞 <?= htmlspecialchars($coach['contact']) ?> &nbsp;|&nbsp; ✉️ <?= htmlspecialchars($coach['email']) ?></div>
        <div class="coach-desc"><?= htmlspecialchars($coach['description']) ?></div>
      </div>
      <div class="coach-right">
        <div class="rating">★★★★☆</div>
        <div style="font-size:11px;color:var(--gray);margin-top:4px;">Scheduling</div>
        <?php if ($isLoggedIn): ?>
        <a href="<?= BASE_URL ?>/pages/booking.php?coach_id=<?= $coach['coach_ID'] ?>" class="btn btn-primary btn-sm" style="margin-top:10px;">Book</a>
        <?php endif; ?>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
