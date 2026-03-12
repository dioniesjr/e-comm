<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$isLoggedIn = true; $currentPage = 'booking'; $flash = getFlash();
$db = getDB();

$schedules = $db->query("SELECT s.*,c.first_name,c.last_name,b.level,b.price,b.number_of_sessions FROM schedule s JOIN coach c ON s.coach_ID=c.coach_ID JOIN bundles b ON s.bundle_ID=b.bundle_ID ORDER BY s.day_of_the_week,s.start_time")->fetch_all(MYSQLI_ASSOC);
$preSchedule = isset($_GET['schedule_id']) ? (int)$_GET['schedule_id'] : 0;
$preBundle = isset($_GET['bundle_id']) ? (int)$_GET['bundle_id'] : 0;

$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $schedule_id = (int)$_POST['schedule_id'];
    $booking_date = sanitize($_POST['booking_date']);
    $user_id = $_SESSION['user_id'];
    if (!$schedule_id || !$booking_date) { $error = 'Please select a schedule and date.'; }
    else {
        $stmt = $db->prepare("INSERT INTO bookings (user_ID,schedule_ID,booking_date) VALUES (?,?,?)");
        $stmt->bind_param('iis', $user_id, $schedule_id, $booking_date);
        if ($stmt->execute()) {
            setFlash('success', 'Booking confirmed! Check your profile for details.');
            redirect(BASE_URL . '/pages/profile.php');
        } else { $error = 'Could not complete booking. Please try again.'; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – Book Session</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700;800;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head><body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="booking-page">
  <div class="section-header" style="padding-top:20px;">
    <span class="section-label">Reserve Your Slot</span>
    <h1 class="section-title">BOOK A <span class="accent">SESSION</span></h1>
  </div>
  <?php if ($error): ?><p style="color:#e03b3b;background:rgba(224,59,59,0.1);padding:12px 18px;border-radius:6px;margin-bottom:16px;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="POST" id="bookForm">
    <div class="booking-step">
      <h3>1. Select a Schedule</h3>
      <div class="form-group">
        <label class="form-label">Available Schedule</label>
        <select name="schedule_id" class="form-control" id="schedSelect" onchange="updateSummary()" required>
          <option value="">Choose a slot...</option>
          <?php foreach ($schedules as $s): ?>
          <option value="<?= $s['schedule_ID'] ?>"
            data-level="<?= htmlspecialchars($s['level']) ?>"
            data-coach="<?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?>"
            data-day="<?= $s['day_of_the_week'] ?>"
            data-time="<?= date('g:i A', strtotime($s['start_time'])) ?>–<?= date('g:i A', strtotime($s['end_time'])) ?>"
            data-price="<?= $s['price'] ?>"
            data-sessions="<?= $s['number_of_sessions'] ?>"
            <?= ($preSchedule && $preSchedule == $s['schedule_ID']) ? 'selected' : '' ?>>
            <?= $s['day_of_the_week'] ?> | <?= htmlspecialchars($s['level']) ?> | <?= date('g:i A', strtotime($s['start_time'])) ?> | Coach <?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?> | ₱<?= number_format($s['price'],0) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="booking-step">
      <h3>2. Select Date</h3>
      <div class="form-group">
        <label class="form-label">Booking Date</label>
        <input type="date" name="booking_date" class="form-control" min="<?= date('Y-m-d') ?>" required onchange="updateSummary()">
      </div>
    </div>
    <div class="booking-step">
      <h3>3. Order Summary</h3>
      <div id="summaryBox" style="color:var(--gray);text-align:center;padding:16px;">Select a schedule to see summary.</div>
    </div>
    <div class="booking-step">
      <h3>4. Payment</h3>
      <div class="form-group">
        <label class="form-label">Payment Method</label>
        <select name="payment_method" class="form-control" required>
          <option value="cash">Cash on Delivery / In-Person</option>
          <option value="gcash">GCash (e-wallet)</option>
          <option value="maya">Maya (e-wallet)</option>
          <option value="card">Credit / Debit Card (Simulated)</option>
        </select>
      </div>
      <p style="color:var(--gray);font-size:12px;margin-top:8px;">* Payment confirmation will be processed by admin. You will receive a notification once confirmed.</p>
    </div>
    <button type="submit" class="btn btn-primary btn-lg btn-block">Confirm Booking</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script>
function updateSummary() {
  const sel = document.getElementById('schedSelect');
  const opt = sel.options[sel.selectedIndex];
  const date = document.querySelector('[name=booking_date]').value;
  if (!sel.value) { document.getElementById('summaryBox').innerHTML = '<p style="color:var(--gray);text-align:center;">Select a schedule to see summary.</p>'; return; }
  document.getElementById('summaryBox').innerHTML = `
    <div class="summary-row"><span>Bundle / Level</span><span>${opt.dataset.level}</span></div>
    <div class="summary-row"><span>Coach</span><span>Coach ${opt.dataset.coach}</span></div>
    <div class="summary-row"><span>Day</span><span>${opt.dataset.day}</span></div>
    <div class="summary-row"><span>Time</span><span>${opt.dataset.time}</span></div>
    <div class="summary-row"><span>Sessions</span><span>${opt.dataset.sessions}</span></div>
    ${date ? `<div class="summary-row"><span>Booking Date</span><span>${date}</span></div>` : ''}
    <div class="summary-row"><span>Total</span><span class="summary-total-val">₱${parseFloat(opt.dataset.price).toLocaleString()}</span></div>
  `;
}
document.addEventListener('DOMContentLoaded', () => { if (document.getElementById('schedSelect').value) updateSummary(); });
</script>
</body></html>
