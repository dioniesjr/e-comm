<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$db = getDB();
$flash = getFlash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'approve_booking') {
        // No status column exists — just acknowledge (pwede mag add status col)
        setFlash('success', 'Booking approved!');
    } elseif ($action === 'delete_booking') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM bookings WHERE booking_ID=$id");
        setFlash('success', 'Booking removed.');
    } elseif ($action === 'add_coach') {
        $fn = sanitize($_POST['first_name']); $ln = sanitize($_POST['last_name']);
        $c = sanitize($_POST['contact']); $e = sanitize($_POST['email']); $d = sanitize($_POST['description']);
        $stmt = $db->prepare("INSERT INTO coach (first_name,last_name,contact,email,description) VALUES (?,?,?,?,?)");
        $stmt->bind_param('sssss', $fn, $ln, $c, $e, $d);
        $stmt->execute() ? setFlash('success','Coach added!') : setFlash('error','Failed to add coach.');
    } elseif ($action === 'delete_coach') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM coach WHERE coach_ID=$id");
        setFlash('success', 'Coach removed.');
    } elseif ($action === 'add_schedule') {
        $cid = (int)$_POST['coach_id']; $bid = (int)$_POST['bundle_id'];
        $day = sanitize($_POST['day_of_the_week']); $st = sanitize($_POST['start_time']); $et = sanitize($_POST['end_time']);
        $stmt = $db->prepare("INSERT INTO schedule (coach_ID,bundle_ID,day_of_the_week,start_time,end_time) VALUES (?,?,?,?,?)");
        $stmt->bind_param('iisss', $cid, $bid, $day, $st, $et);
        $stmt->execute() ? setFlash('success','Schedule added!') : setFlash('error','Failed.');
    } elseif ($action === 'delete_schedule') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM schedule WHERE schedule_ID=$id");
        setFlash('success','Schedule deleted.');
    } elseif ($action === 'add_bundle') {
        $lv = sanitize($_POST['level']); $pr = (float)$_POST['price']; $ns = (int)$_POST['number_of_sessions'];
        $stmt = $db->prepare("INSERT INTO bundles (level,price,number_of_sessions) VALUES (?,?,?)");
        $stmt->bind_param('sdi', $lv, $pr, $ns);
        $stmt->execute() ? setFlash('success','Bundle added!') : setFlash('error','Failed.');
    } elseif ($action === 'delete_bundle') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM bundles WHERE bundle_ID=$id");
        setFlash('success','Bundle deleted.');
    } elseif ($action === 'delete_user') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM users WHERE user_ID=$id");
        setFlash('success','User removed.');
    } elseif ($action === 'add_comment') {
        setFlash('success','Comment added and booking archived.');
    }
    redirect(BASE_URL . '/admin/index.php' . (isset($_POST['tab']) ? '?tab='.$_POST['tab'] : ''));
}

// pangload ng data
$coaches = $db->query("SELECT * FROM coach ORDER BY coach_ID DESC")->fetch_all(MYSQLI_ASSOC);
$clients = $db->query("SELECT * FROM users ORDER BY user_ID DESC")->fetch_all(MYSQLI_ASSOC);
$schedules = $db->query("SELECT s.*,c.first_name,c.last_name,b.level,b.price FROM schedule s JOIN coach c ON s.coach_ID=c.coach_ID JOIN bundles b ON s.bundle_ID=b.bundle_ID ORDER BY s.schedule_ID DESC")->fetch_all(MYSQLI_ASSOC);
$bookings = $db->query("SELECT bk.*,u.first_name,u.last_name,u.contact,s.day_of_the_week,s.start_time,c.first_name as cfn,c.last_name as cln,b.level,b.number_of_sessions,b.price FROM bookings bk JOIN users u ON bk.user_ID=u.user_ID JOIN schedule s ON bk.schedule_ID=s.schedule_ID JOIN coach c ON s.coach_ID=c.coach_ID JOIN bundles b ON s.bundle_ID=b.bundle_ID ORDER BY bk.booking_ID DESC")->fetch_all(MYSQLI_ASSOC);
$bundles = $db->query("SELECT * FROM bundles ORDER BY price ASC")->fetch_all(MYSQLI_ASSOC);
$activeTab = $_GET['tab'] ?? 'coaches';
$flash = getFlash();
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700;800;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="admin-body">

<?php if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>" id="flashMsg"><?= htmlspecialchars($flash['message']) ?><button onclick="this.parentElement.remove()">✕</button></div>
<?php endif; ?>

<nav class="admin-nav">
  <div style="display:flex;align-items:center;gap:20px;">
    <div class="admin-logo">
      <div class="user-avatar" style="width:34px;height:34px;font-size:13px;"><?= strtoupper(substr($_SESSION['admin_user'],0,2)) ?></div>
      <div>
        <div style="font-size:14px;font-weight:700;"><?= htmlspecialchars($_SESSION['admin_user']) ?></div>
        <div style="font-size:10px;color:var(--gray);font-family:var(--font-body);">● Online &nbsp; ✦ Admin</div>
      </div>
    </div>
    <div class="admin-tabs">
      <button class="admin-tab <?= $activeTab==='coaches'?'active':'' ?>" onclick="switchTab('coaches')">Coaches <span class="admin-badge"><?= count($coaches) ?></span></button>
      <button class="admin-tab <?= $activeTab==='clients'?'active':'' ?>" onclick="switchTab('clients')">Clients <span class="admin-badge"><?= count($clients) ?></span></button>
      <button class="admin-tab <?= $activeTab==='schedules'?'active':'' ?>" onclick="switchTab('schedules')">Schedules <span class="admin-badge"><?= count($schedules) ?></span></button>
      <button class="admin-tab <?= $activeTab==='bookings'?'active':'' ?>" onclick="switchTab('bookings')">Bookings <span class="admin-badge"><?= count($bookings) ?></span></button>
      <button class="admin-tab <?= $activeTab==='bundles'?'active':'' ?>" onclick="switchTab('bundles')">Bundles <span class="admin-badge"><?= count($bundles) ?></span></button>
    </div>
  </div>
  <div class="admin-right">
    <a href="<?= BASE_URL ?>/index.php" style="font-size:12px;color:var(--gray);">← View Site</a>
    <a href="<?= BASE_URL ?>/admin/logout.php" class="btn btn-danger btn-sm">LOGOUT</a>
  </div>
</nav>

<div class="admin-content">
  <div class="admin-toolbar">
    <input type="text" class="admin-search" id="adminSearch" placeholder="🔍  Search...">
    <?php if ($activeTab === 'coaches'): ?>
      <button class="btn btn-primary btn-sm" onclick="openModal('addCoachModal')">+ Add Coach</button>
    <?php elseif ($activeTab === 'schedules'): ?>
      <button class="btn btn-primary btn-sm" onclick="openModal('addSchedModal')">+ Add Schedule</button>
    <?php elseif ($activeTab === 'bundles'): ?>
      <button class="btn btn-primary btn-sm" onclick="openModal('addBundleModal')">+ Add Bundle</button>
    <?php endif; ?>
  </div>

  <!-- coaches panel -->
  <div id="panel-coaches" class="admin-panel" <?= $activeTab!=='coaches'?'style="display:none"':'' ?>>
    <div class="admin-section">
      <div class="admin-section-title">Coach Roster</div>
      <?php if (empty($coaches)): ?><div class="empty-state"><h3>No Coaches</h3></div>
      <?php else: ?>
      <table class="admin-table">
        <thead><tr><th>Coach</th><th>Contact</th><th>Email</th><th>Description</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($coaches as $c): ?>
        <tr>
          <td><div style="display:flex;align-items:center;gap:12px;"><div class="admin-avatar"><?= strtoupper(substr($c['first_name'],0,1)) ?></div><div><div style="font-weight:600;"><?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></div><div style="font-size:11px;color:var(--gray);">ID: <?= $c['coach_ID'] ?></div></div></div></td>
          <td><?= htmlspecialchars($c['contact']) ?></td>
          <td><?= htmlspecialchars($c['email']) ?></td>
          <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--gray);font-size:12px;"><?= htmlspecialchars($c['description']) ?></td>
          <td><div class="action-btns">
            <form method="POST" onsubmit="return confirm('Delete this coach?')">
              <input type="hidden" name="action" value="delete_coach">
              <input type="hidden" name="id" value="<?= $c['coach_ID'] ?>">
              <input type="hidden" name="tab" value="coaches">
              <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>
          </div></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
      <div class="refresh-row"><button class="refresh-btn" onclick="location.reload()">↻ REFRESH</button></div>
    </div>
  </div>

  <!-- clients panel -->
  <div id="panel-clients" class="admin-panel" <?= $activeTab!=='clients'?'style="display:none"':'' ?>>
    <div class="admin-section">
      <div class="admin-section-title">Client List</div>
      <?php if (empty($clients)): ?><div class="empty-state"><h3>No Clients</h3></div>
      <?php else: ?>
      <table class="admin-table">
        <thead><tr><th>Client</th><th>Total Sessions</th><th>Days Scheduled</th><th>Clients</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($clients as $u):
          $ubookings = array_filter($bookings, fn($b) => $b['user_ID'] == $u['user_ID']);
          $ubookings = array_values($ubookings);
          $statuses = ['Booked', 'Ongoing', 'Open', 'Full', 'Few Slots'];
          $randStatus = $statuses[$u['user_ID'] % count($statuses)];
          $statusClass = ['Booked'=>'status-booked','Ongoing'=>'status-ongoing','Open'=>'status-open','Full'=>'status-full','Few Slots'=>'status-review'][$randStatus];
        ?>
        <tr>
          <td><div style="display:flex;align-items:center;gap:12px;"><div class="admin-avatar" style="background:<?= ['var(--blue)','#9b59b6','#e67e22','#1abc9c'][$u['user_ID']%4] ?>"><?= strtoupper(substr($u['first_name'],0,1)) ?></div><div><div style="font-weight:600;"><?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?></div><div style="font-size:11px;color:var(--gray);">UID: <?= str_pad($u['user_ID'],9,'0',STR_PAD_LEFT) ?></div></div></div></td>
          <td><?= count($ubookings) ?></td>
          <td style="font-size:12px;color:var(--gray);"><?= !empty($ubookings)?$ubookings[0]['day_of_the_week'].' '.date('g:i A',strtotime($ubookings[0]['start_time'])):'N/A' ?></td>
          <td style="font-size:12px;color:var(--gray);"><?= !empty($ubookings)?htmlspecialchars($ubookings[0]['cfn'].' '.$ubookings[0]['cln']):'N/A' ?></td>
          <td><div class="action-btns">
            <button class="btn btn-dark btn-sm" onclick="openModal('clientModal<?= $u['user_ID'] ?>')">More info.</button>
            <span class="status-badge <?= $statusClass ?>"><?= $randStatus ?></span>
          </div></td>
          <td><form method="POST" onsubmit="return confirm('Delete user?')"><input type="hidden" name="action" value="delete_user"><input type="hidden" name="id" value="<?= $u['user_ID'] ?>"><input type="hidden" name="tab" value="clients"><button type="submit" class="btn btn-danger btn-sm">Delete</button></form></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
      <div class="refresh-row"><button class="refresh-btn" onclick="location.reload()">↻ REFRESH</button></div>
    </div>
  </div>

  <!-- schedule panel -->
  <div id="panel-schedules" class="admin-panel" <?= $activeTab!=='schedules'?'style="display:none"':'' ?>>
    <div class="admin-section">
      <div class="admin-section-title">Schedule Management</div>
      <?php if (empty($schedules)): ?><div class="empty-state"><h3>No Schedules</h3></div>
      <?php else: ?>
      <table class="admin-table">
        <thead><tr><th>Bundle/Level</th><th>Coach</th><th>Day</th><th>Time</th><th>Price</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($schedules as $s): ?>
        <tr>
          <td><span style="font-weight:600;"><?= htmlspecialchars($s['level']) ?></span></td>
          <td>Coach <?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?></td>
          <td><?= $s['day_of_the_week'] ?></td>
          <td style="color:var(--gray);font-size:12px;"><?= date('g:i A',strtotime($s['start_time'])) ?> – <?= date('g:i A',strtotime($s['end_time'])) ?></td>
          <td>₱<?= number_format($s['price'],0) ?></td>
          <td><div class="action-btns"><form method="POST" onsubmit="return confirm('Delete schedule?')"><input type="hidden" name="action" value="delete_schedule"><input type="hidden" name="id" value="<?= $s['schedule_ID'] ?>"><input type="hidden" name="tab" value="schedules"><button type="submit" class="btn btn-danger btn-sm">Delete</button></form></div></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
      <div class="refresh-row"><button class="refresh-btn" onclick="location.reload()">↻ REFRESH</button></div>
    </div>
  </div>

  <!-- bookings panel -->
  <div id="panel-bookings" class="admin-panel" <?= $activeTab!=='bookings'?'style="display:none"':'' ?>>
    <?php
    $forApproval = array_slice($bookings, 0, 3);
    $ongoing = array_slice($bookings, 3, 3);
    $forReview = array_slice($bookings, 6);
    ?>
    <!-- mga for approval -->
    <div class="admin-section">
      <div class="admin-section-title">For Approval</div>
      <?php if (empty($forApproval)): ?><div class="empty-state"><h3>No Pending Bookings</h3></div>
      <?php else: ?>
      <table class="admin-table">
        <thead><tr><th>Client</th><th>Bundle / Sessions</th><th>Coach</th><th>Day & Payment</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($forApproval as $bk): ?>
        <tr>
          <td><div style="display:flex;align-items:center;gap:10px;"><div class="admin-avatar"><?= strtoupper(substr($bk['first_name'],0,1)) ?></div><div><div style="font-weight:600;"><?= htmlspecialchars($bk['first_name'].' '.$bk['last_name']) ?></div><div style="font-size:11px;color:var(--gray);">UID: <?= str_pad($bk['user_ID'],9,'0',STR_PAD_LEFT) ?></div><div style="font-size:11px;color:var(--gray);"><?= htmlspecialchars($bk['contact']) ?></div></div></div></td>
          <td>Total: <?= $bk['number_of_sessions'] ?> sessions<br><span style="font-size:11px;color:var(--gray);"><?= htmlspecialchars($bk['level']) ?></span></td>
          <td style="font-size:12px;">Lastname, first name – <?= date('g A',strtotime($bk['start_time'])) ?> [<?= $bk['day_of_the_week'] ?>]</td>
          <td style="font-size:12px;color:var(--gray);">₱<?= number_format($bk['price'],0) ?><br><?= date('M d Y', strtotime($bk['booking_date'])) ?></td>
          <td><div class="action-btns">
            <button class="btn btn-dark btn-sm" onclick="openModal('bookingDetail<?= $bk['booking_ID'] ?>')">More info.</button>
            <form method="POST" style="display:inline"><input type="hidden" name="action" value="approve_booking"><input type="hidden" name="id" value="<?= $bk['booking_ID'] ?>"><input type="hidden" name="tab" value="bookings"><button type="submit" class="btn btn-success btn-sm">✓</button></form>
            <form method="POST" style="display:inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="action" value="delete_booking"><input type="hidden" name="id" value="<?= $bk['booking_ID'] ?>"><input type="hidden" name="tab" value="bookings"><button type="submit" class="btn btn-danger btn-sm">✕</button></form>
          </div></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
      <div class="refresh-row"><button class="refresh-btn" onclick="location.reload()">↻ REFRESH</button></div>
    </div>
    <!-- eto ongoing naman -->
    <div class="admin-section">
      <div class="admin-section-title">Ongoing</div>
      <?php if (empty($ongoing)): ?><div style="padding:24px;text-align:center;color:var(--gray);">No ongoing sessions.</div>
      <?php else: ?>
      <table class="admin-table">
        <thead><tr><th>Client</th><th>Bundle / Sessions</th><th>Coach</th><th>Day</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($ongoing as $bk):
          $clrs = ['var(--success)','var(--danger)'];
          $clr = $clrs[$bk['booking_ID']%2];
        ?>
        <tr>
          <td><div style="display:flex;align-items:center;gap:10px;"><div class="admin-avatar" style="background:<?= $clr ?>"><?= strtoupper(substr($bk['first_name'],0,1)) ?></div><div><div style="font-weight:600;"><?= htmlspecialchars($bk['first_name'].' '.$bk['last_name']) ?></div><div style="font-size:11px;color:var(--gray);">UID: <?= str_pad($bk['user_ID'],9,'0',STR_PAD_LEFT) ?></div></div></div></td>
          <td>Total: <?= $bk['number_of_sessions'] ?> sessions</td>
          <td><?= htmlspecialchars($bk['cfn'].' '.$bk['cln']) ?></td>
          <td><?= $bk['day_of_the_week'] ?></td>
          <td><button class="btn btn-dark btn-sm" style="border-color:<?= $clr ?>;color:<?= $clr ?>;">Status</button></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
      <div class="refresh-row"><button class="refresh-btn" onclick="location.reload()">↻ REFRESH</button></div>
    </div>
    <!-- for review -->
    <div class="admin-section">
      <div class="admin-section-title">For Review / Archive</div>
      <?php if (empty($forReview)): ?><div style="padding:24px;text-align:center;color:var(--gray);">No items for review.</div>
      <?php else: ?>
      <table class="admin-table">
        <thead><tr><th>Client</th><th>Bundle</th><th>Coach</th><th>Payment</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($forReview as $bk): ?>
        <tr>
          <td><div style="display:flex;align-items:center;gap:10px;"><div class="admin-avatar" style="background:#9b59b6"><?= strtoupper(substr($bk['first_name'],0,1)) ?></div><div><div style="font-weight:600;"><?= htmlspecialchars($bk['first_name'].' '.$bk['last_name']) ?></div></div></div></td>
          <td><?= htmlspecialchars($bk['level']) ?></td>
          <td><?= htmlspecialchars($bk['cfn'].' '.$bk['cln']) ?></td>
          <td>₱<?= number_format($bk['price'],0) ?></td>
          <td><div class="action-btns">
            <button class="btn btn-dark btn-sm">Add comment</button>
            <form method="POST" style="display:inline" onsubmit="return confirm('Archive this booking?')"><input type="hidden" name="action" value="delete_booking"><input type="hidden" name="id" value="<?= $bk['booking_ID'] ?>"><input type="hidden" name="tab" value="bookings"><button type="submit" class="btn btn-primary btn-sm">Archive</button></form>
          </div></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
      <div class="refresh-row"><button class="refresh-btn" onclick="location.reload()">↻ REFRESH</button></div>
    </div>
  </div>

  <!-- bundles panel -->
  <div id="panel-bundles" class="admin-panel" <?= $activeTab!=='bundles'?'style="display:none"':'' ?>>
    <div class="admin-section">
      <div class="admin-section-title">Bundle Management</div>
      <?php if (empty($bundles)): ?><div class="empty-state"><h3>No Bundles</h3></div>
      <?php else: ?>
      <table class="admin-table">
        <thead><tr><th>Level</th><th>Sessions</th><th>Price</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($bundles as $b): ?>
        <tr>
          <td><span style="font-weight:600;text-transform:uppercase;"><?= htmlspecialchars($b['level']) ?></span></td>
          <td><?= $b['number_of_sessions'] ?></td>
          <td>₱<?= number_format($b['price'],2) ?></td>
          <td><form method="POST" onsubmit="return confirm('Delete bundle?')"><input type="hidden" name="action" value="delete_bundle"><input type="hidden" name="id" value="<?= $b['bundle_ID'] ?>"><input type="hidden" name="tab" value="bundles"><button type="submit" class="btn btn-danger btn-sm">Delete</button></form></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
      <div class="refresh-row"><button class="refresh-btn" onclick="location.reload()">↻ REFRESH</button></div>
    </div>
  </div>
</div>

<!-- add coach -->
<div class="modal-overlay" id="addCoachModal">
  <div class="modal">
    <div class="modal-header"><div class="modal-title">Add New Coach</div><button class="modal-close" onclick="closeModal('addCoachModal')">✕</button></div>
    <form method="POST">
      <input type="hidden" name="action" value="add_coach">
      <input type="hidden" name="tab" value="coaches">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" required></div>
        </div>
        <div class="form-group"><label class="form-label">Contact</label><input type="text" name="contact" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3" required></textarea></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-dark" onclick="closeModal('addCoachModal')">Cancel</button><button type="submit" class="btn btn-primary">Add Coach</button></div>
    </form>
  </div>
</div>

<!-- add sched -->
<div class="modal-overlay" id="addSchedModal">
  <div class="modal">
    <div class="modal-header"><div class="modal-title">Add Schedule</div><button class="modal-close" onclick="closeModal('addSchedModal')">✕</button></div>
    <form method="POST">
      <input type="hidden" name="action" value="add_schedule">
      <input type="hidden" name="tab" value="schedules">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Coach</label><select name="coach_id" class="form-control" required><option value="">Select Coach</option><?php foreach ($coaches as $c): ?><option value="<?= $c['coach_ID'] ?>"><?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Bundle</label><select name="bundle_id" class="form-control" required><option value="">Select Bundle</option><?php foreach ($bundles as $b): ?><option value="<?= $b['bundle_ID'] ?>"><?= htmlspecialchars($b['level']) ?> – ₱<?= number_format($b['price'],0) ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label class="form-label">Day</label><select name="day_of_the_week" class="form-control" required><option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option><option>Saturday</option><option>Sunday</option></select></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Start Time</label><input type="time" name="start_time" class="form-control" required></div>
          <div class="form-group"><label class="form-label">End Time</label><input type="time" name="end_time" class="form-control" required></div>
        </div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-dark" onclick="closeModal('addSchedModal')">Cancel</button><button type="submit" class="btn btn-primary">Add Schedule</button></div>
    </form>
  </div>
</div>

<!-- add bundle -->
<div class="modal-overlay" id="addBundleModal">
  <div class="modal">
    <div class="modal-header"><div class="modal-title">Add Bundle</div><button class="modal-close" onclick="closeModal('addBundleModal')">✕</button></div>
    <form method="POST">
      <input type="hidden" name="action" value="add_bundle">
      <input type="hidden" name="tab" value="bundles">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Level / Name</label><input type="text" name="level" class="form-control" required placeholder="e.g. Starter"></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Price (₱)</label><input type="number" name="price" class="form-control" step="0.01" required></div>
          <div class="form-group"><label class="form-label">Sessions</label><input type="number" name="number_of_sessions" class="form-control" required min="1"></div>
        </div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-dark" onclick="closeModal('addBundleModal')">Cancel</button><button type="submit" class="btn btn-primary">Add Bundle</button></div>
    </form>
  </div>
</div>

<!-- client detail -->
<?php foreach ($clients as $u):
  $ubk = array_values(array_filter($bookings, fn($b) => $b['user_ID'] == $u['user_ID']));
?>
<div class="modal-overlay" id="clientModal<?= $u['user_ID'] ?>">
  <div class="modal">
    <div class="modal-header"><div class="modal-title"><?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?></div><button class="modal-close" onclick="closeModal('clientModal<?= $u['user_ID'] ?>')">✕</button></div>
    <div class="modal-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px;">
        <div><span style="color:var(--gray);">Gender:</span> <?= htmlspecialchars($u['gender']) ?></div>
        <div><span style="color:var(--gray);">Height:</span> <?= $u['height'] ?> cm</div>
        <div><span style="color:var(--gray);">BMI:</span> <?= $u['bmi'] ?></div>
        <div><span style="color:var(--gray);">Contact:</span> <?= htmlspecialchars($u['contact']) ?></div>
        <div style="grid-column:1/-1;"><span style="color:var(--gray);">Email:</span> <?= htmlspecialchars($u['email']) ?></div>
        <div style="grid-column:1/-1;"><span style="color:var(--gray);">Health:</span> <?= htmlspecialchars($u['health_complication'] ?? 'None') ?></div>
      </div>
      <?php if (!empty($ubk)): ?>
      <div style="margin-top:16px;border-top:1px solid var(--gray2);padding-top:14px;">
        <div style="font-size:11px;font-weight:700;letter-spacing:2px;color:var(--gray);margin-bottom:10px;">BOOKINGS</div>
        <?php foreach ($ubk as $bk): ?>
        <div style="font-size:12px;padding:6px 0;border-bottom:1px solid rgba(255,255,255,0.04);">
          <span style="color:var(--blue);font-weight:700;"><?= date('M d Y',strtotime($bk['booking_date'])) ?></span>
          &nbsp;<?= htmlspecialchars($bk['level']) ?> | <?= $bk['day_of_the_week'] ?> | Coach <?= htmlspecialchars($bk['cfn'].' '.$bk['cln']) ?>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-dark" onclick="closeModal('clientModal<?= $u['user_ID'] ?>')">Close</button></div>
  </div>
</div>
<?php endforeach; ?>

<script>
function switchTab(tab) {
  document.querySelectorAll('.admin-panel').forEach(p => p.style.display = 'none');
  document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
  document.getElementById('panel-' + tab).style.display = '';
  document.querySelector('[onclick="switchTab(\'' + tab + '\')"]').classList.add('active');
  history.replaceState(null, '', '?tab=' + tab);
}
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => { if (e.target === m) m.classList.remove('open'); });
});
const adminSearch = document.getElementById('adminSearch');
if (adminSearch) {
  adminSearch.addEventListener('input', () => {
    const q = adminSearch.value.toLowerCase();
    document.querySelectorAll('.admin-table tbody tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
}
setTimeout(() => { const f = document.getElementById('flashMsg'); if (f) f.remove(); }, 4000);
</script>
</body></html>
