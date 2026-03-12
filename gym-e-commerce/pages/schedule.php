<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$isLoggedIn = true; $currentPage = 'schedule'; $flash = getFlash();
$db = getDB();
$schedules = $db->query("
  SELECT s.*, c.first_name, c.last_name, b.level, b.price, b.number_of_sessions
  FROM schedule s
  JOIN coach c ON s.coach_ID = c.coach_ID
  JOIN bundles b ON s.bundle_ID = b.bundle_ID
  ORDER BY FIELD(s.day_of_the_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), s.start_time
")->fetch_all(MYSQLI_ASSOC);
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – Schedule</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700;800;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head><body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="schedule-page">
  <div class="section-header" style="padding-top:20px;">
    <span class="section-label">Available Slots</span>
    <h1 class="section-title">SCHEDULES</h1>
  </div>
  <div class="filter-row">
    <button class="filter-btn active" data-filter="all">All Days</button>
    <?php foreach ($days as $d): ?>
    <button class="filter-btn" data-filter="<?= $d ?>"><?= $d ?></button>
    <?php endforeach; ?>
  </div>
  <div class="schedule-grid">
    <?php if (empty($schedules)): ?>
      <div class="empty-state" style="grid-column:1/-1;"><h3>No Schedules Yet</h3><p>Check back soon for available slots.</p></div>
    <?php else: ?>
    <?php foreach ($schedules as $s): ?>
    <div class="sched-card" data-day="<?= $s['day_of_the_week'] ?>">
      <div class="sched-day"><?= $s['day_of_the_week'] ?></div>
      <div class="sched-level"><?= htmlspecialchars($s['level']) ?></div>
      <div class="sched-time">⏰ <?= date('g:i A', strtotime($s['start_time'])) ?> – <?= date('g:i A', strtotime($s['end_time'])) ?></div>
      <div class="sched-coach">👤 Coach <?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?></div>
      <div style="display:flex;justify-content:space-between;align-items:flex-end;">
        <div><div class="sched-price">₱<?= number_format($s['price'],0) ?></div><div class="sched-sessions"><?= $s['number_of_sessions'] ?> sessions</div></div>
        <a href="<?= BASE_URL ?>/pages/booking.php?schedule_id=<?= $s['schedule_ID'] ?>" class="btn btn-primary btn-sm">Book</a>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
