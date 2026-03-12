<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
$isLoggedIn = isLoggedIn(); $currentPage = 'about'; $flash = getFlash();
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PEAK FORM – About</title>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;700;800;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head><body>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div style="background:var(--black);padding:60px 0 0;overflow:hidden;">
  <div style="background:linear-gradient(180deg,var(--dark) 0%,var(--blue) 50%,var(--dark) 100%);clip-path:polygon(20% 0%,80% 0%,100% 50%,80% 100%,20% 100%,0% 50%);padding:80px 120px;margin:0 auto;max-width:800px;text-align:center;">
    <h1 style="font-family:var(--font-display);font-size:80px;font-weight:900;text-transform:uppercase;letter-spacing:-3px;line-height:0.9;">ABOUT<br>US</h1>
  </div>
</div>

<div class="about-sections">
  <div class="about-block">
    <h2>ABOUT US</h2>
    <p>PEAKFORM is dedicated to helping you unlock your strongest, most disciplined self through personalized coaching and structured training programs. We focus on building long-term progress with expert guidance, flexible sessions, and a results-driven approach tailored to your goals. At PEAKFORM, every step is designed to push you forward, elevate your performance, and help you reach your peak.</p>
  </div>
  <div class="about-block">
    <h2>MISSION</h2>
    <p>To empower individuals through strength, movement, and mindful training—helping you build lasting confidence, discipline, and performance. At PEAKFORM, progress isn't just expected—it's engineered.</p>
  </div>
  <div class="about-block" style="border-bottom:none;">
    <h2>TEAM</h2>
    <p>Made up of dedicated coaches who bring together expertise in strength training, athletic performance, and personalized fitness programming. We're passionate about guiding clients through every stage of their journey with clear structure, real accountability, and results-driven support. Together, we're committed to helping you stay consistent, stay motivated, and reach your peak potential.</p>
  </div>
  <div style="text-align:center;padding-bottom:60px;">
    <div style="font-family:var(--font-display);font-size:52px;font-weight:900;"><span class="logo-peak">PEAK</span><span class="logo-form"> FORM</span></div>
    <p style="color:var(--gray);font-size:13px;letter-spacing:2px;margin-top:8px;">push further, get stronger, reach your peak.</p>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
