<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$isLoggedIn = true; $currentPage = 'profile'; $flash = getFlash();
$db = getDB();
$user_id = $_SESSION['user_id'];
$user = $db->query("SELECT * FROM users WHERE user_ID=$user_id")->fetch_assoc();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $h = (float)$_POST['height'];
    $bmi = (float)$_POST['bmi'];
    $health = sanitize($_POST['health_complication']);
    $contact = sanitize($_POST['contact']);
    $stmt = $db->prepare("UPDATE users SET height=?,bmi=?,health_complication=?,contact=? WHERE user_ID=?");
    $stmt->bind_param('ddssi', $h, $bmi, $health, $contact, $user_id);
    $stmt->execute();
    setFlash('success', 'Profile updated!');
    redirect(BASE_URL . '/pages/profile.php');
}

// Get bookings for calendar
$bookings = $db->query("SELECT b.*, s.day_of_the_week, s.start_time, s.end_time, c.first_name as coach_fn, c.last_name as coach_ln, bn.level FROM bookings b JOIN schedule s ON b.schedule_ID=s.schedule_ID JOIN coach c ON s.coach_ID=c.coach_ID JOIN bundles bn ON s.bundle_ID=bn.bundle_ID WHERE b.user_ID=$user_id ORDER BY b.booking_date DESC")->fetch_all(MYSQLI_ASSOC);

$bookedDays = array_map(fn($b) => (int)date('j', strtotime($b['booking_date'])), $bookings);
$month = date('F'); $year = date('Y');
$firstDay = date('N', mktime(0,0,0,date('m'),1,date('Y'))) % 7;
$daysInMonth = date('t');
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – Profile</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700;800;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head><body>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="profile-page">
  <p style="font-size:11px;color:var(--gray);font-style:italic;margin-bottom:20px;">*DISCLAIMER – all information on your profile card can only be seen by you and our registered coaches.</p>
  <div class="profile-card">
    <!-- Left: Info -->
    <div class="profile-left">
      <div class="profile-avatar-row">
        <div class="profile-avatar"><?= strtoupper(substr($user['first_name'],0,1)) ?></div>
        <div>
          <div class="profile-name"><?= htmlspecialchars(strtoupper($user['first_name'].' '.$user['last_name'])) ?></div>
          <div class="profile-uid">UID: <?= str_pad($user['user_ID'],9,'0',STR_PAD_LEFT) ?></div>
        </div>
      </div>
      <div class="profile-details">
        <div><div class="detail-label">SESSIONS</div><div class="detail-value"><?= count($bookings) ?></div></div>
        <div><div class="detail-label">STATUS</div><div class="detail-value"><?= count($bookings) > 0 ? 'Active' : 'No Bookings' ?></div></div>
        <div><div class="detail-label">GENDER</div><div class="detail-value"><?= htmlspecialchars($user['gender']) ?></div></div>
        <div><div class="detail-label">HEIGHT</div><div class="detail-value"><?= $user['height'] ?> cm</div></div>
        <div><div class="detail-label">BMI</div><div class="detail-value"><?= $user['bmi'] ?></div></div>
        <div><div class="detail-label">CONTACT</div><div class="detail-value"><?= htmlspecialchars($user['contact']) ?></div></div>
        <div style="grid-column:1/-1;"><div class="detail-label">HEALTH COMPLICATION</div><div class="detail-value"><?= $user['health_complication'] ? htmlspecialchars($user['health_complication']) : 'None' ?></div></div>
        <div style="grid-column:1/-1;"><div class="detail-label">E-MAIL</div><div class="detail-value"><?= htmlspecialchars($user['email']) ?></div></div>
      </div>
    </div>
    <!-- Right: Calendar -->
    <div class="profile-right">
      <div class="schedule-label">SCHEDULE</div>
      <div class="schedule-month-title"><?= strtoupper($month) ?></div>
      <div class="calendar">
        <?php foreach (['SUN','MON','TUES','WED','THURS','FRI','SAT'] as $d): ?>
        <div class="cal-head"><?= $d ?></div>
        <?php endforeach; ?>
        <?php for($i=0;$i<$firstDay;$i++): ?><div class="cal-day empty"></div><?php endfor; ?>
        <?php for($d=1;$d<=$daysInMonth;$d++): ?>
        <div class="cal-day <?= in_array($d,$bookedDays)?'booked':'' ?>"><?= $d ?></div>
        <?php endfor; ?>
      </div>
      <?php if (!empty($bookings)): ?>
      <div style="margin-top:24px;border-top:1px solid var(--gray2);padding-top:16px;">
        <div style="font-size:11px;font-weight:700;letter-spacing:2px;color:var(--gray);margin-bottom:10px;">MY BOOKINGS</div>
        <?php foreach (array_slice($bookings,0,3) as $bk): ?>
        <div style="font-size:12px;color:var(--gray);padding:6px 0;border-bottom:1px solid rgba(255,255,255,0.04);">
          <span style="color:var(--blue);font-weight:700;"><?= date('M d', strtotime($bk['booking_date'])) ?></span>
          &nbsp;<?= htmlspecialchars($bk['level']) ?> | Coach <?= htmlspecialchars($bk['coach_fn'].' '.$bk['coach_ln']) ?>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <!-- Action buttons -->
    <div class="profile-actions">
      <button class="icon-btn icon-btn-edit" onclick="openModal('editModal')" title="Edit Profile">✏️</button>
      <a href="<?= BASE_URL ?>/pages/logout.php" class="icon-btn icon-btn-logout" title="Logout">⏻</a>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Edit Profile</div>
      <button class="modal-close" onclick="closeModal('editModal')">✕</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="update">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Contact</label><input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($user['contact']) ?>"></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Height (cm)</label><input type="number" name="height" class="form-control" step="0.1" value="<?= $user['height'] ?>"></div>
          <div class="form-group"><label class="form-label">BMI</label><input type="number" name="bmi" class="form-control" step="0.1" value="<?= $user['bmi'] ?>"></div>
        </div>
        <div class="form-group"><label class="form-label">Health Complication</label><input type="text" name="health_complication" class="form-control" value="<?= htmlspecialchars($user['health_complication'] ?? '') ?>"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" onclick="closeModal('editModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
