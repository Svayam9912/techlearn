<?php
session_start();
include('../dbConnection.php');

if(!isset($_SESSION['is_student_login'])){
  header('Location: ../index.php');
  exit();
}

$stu_name = $_SESSION['stu_name'];
$stu_id = $_SESSION['stu_id']; $stuLogEmail = $_SESSION['stuLogEmail'];

// Get premium status
$prem_result = $conn->query("SELECT is_premium, premium_expiry FROM student WHERE stu_email='$stuLogEmail'");
$prem_data = $prem_result->fetch_assoc();
$is_premium = $prem_data['is_premium'] ?? 0;
$premium_expiry = $prem_data['premium_expiry'] ?? null;
$days_left = 0;
if($is_premium && $premium_expiry) {
  $today = new DateTime();
  $expiry = new DateTime($premium_expiry);
  $diff = $today->diff($expiry);
  $days_left = $diff->invert ? 0 : $diff->days;
  if($days_left == 0) {
    $conn->query("UPDATE student SET is_premium=0, premium_expiry=NULL WHERE stu_email='$stuLogEmail'");
    $is_premium = 0;
  }
}
$_SESSION['is_premium'] = $is_premium;

// Get all courses
$courses_sql = "SELECT * FROM course";
$courses_result = $conn->query($courses_sql);

// Get enrolled courses with status
$enrolled_sql = "SELECT co.*, cord.status as enroll_status FROM course co 
                 INNER JOIN courseorder cord ON co.course_id = cord.course_id 
                 WHERE cord.stu_email = '$stuLogEmail' AND (cord.status IS NULL OR cord.status != 'completed')";
$enrolled_result = $conn->query($enrolled_sql);
$enrolled_count = $enrolled_result->num_rows;

// Get completed courses
$completed_sql = "SELECT co.* FROM course co 
                  INNER JOIN courseorder cord ON co.course_id = cord.course_id 
                  WHERE cord.stu_email = '$stuLogEmail' AND cord.status = 'completed'";

// Get enrolled course IDs
$enrolled_ids = [];
$enrolled_result2 = $conn->query($enrolled_sql);
while($row = $enrolled_result2->fetch_assoc()){
  $enrolled_ids[] = $row['course_id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TechLearn — Student Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #f4f2ee;
      --card: #ffffff;
      --text: #1a1a1a;
      --muted: #7a7a7a;
      --accent: #2c6e49;
      --accent-light: #d8ede1;
      --border: #e2e0db;
      --sidebar-w: 240px;
    }
    body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-w);
      background: var(--card);
      border-right: 1px solid var(--border);
      padding: 24px 16px;
      position: fixed;
      top: 0; left: 0; bottom: 0;
      display: flex;
      flex-direction: column;
    }
    .sidebar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 32px;
      padding: 0 8px;
    }
    .brand-icon {
      width: 36px; height: 36px;
      background: var(--accent);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
    }
    .brand-icon svg { width: 20px; height: 20px; fill: white; }
    .brand-name { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--text); }

    .nav-label { font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; padding: 0 8px; margin-bottom: 6px; }
    .nav-item {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
      color: var(--muted);
      cursor: pointer;
      margin-bottom: 2px;
      text-decoration: none;
      transition: all 0.15s;
    }
    .nav-item:hover { background: var(--bg); color: var(--text); }
    .nav-item.active { background: var(--accent-light); color: var(--accent); }
    .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }

    .sidebar-bottom { margin-top: auto; }
    .user-card {
      display: flex; align-items: center; gap: 10px;
      padding: 12px;
      background: var(--bg);
      border-radius: 10px;
    }
    .avatar {
      width: 36px; height: 36px;
      background: var(--accent);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: white; font-size: 14px; font-weight: 600;
    }
    .user-info p { font-size: 13px; font-weight: 500; color: var(--text); }
    .user-info span { font-size: 11px; color: var(--muted); }
    .logout-btn {
      display: block; width: 100%; margin-top: 8px;
      padding: 8px; background: none; border: 1px solid var(--border);
      border-radius: 8px; font-family: 'DM Sans', sans-serif;
      font-size: 13px; color: var(--muted); cursor: pointer;
      transition: all 0.15s;
    }
    .logout-btn:hover { background: #fff0f0; color: #c0392b; border-color: #f5c2c2; }

    /* Main */
    .main { margin-left: var(--sidebar-w); flex: 1; padding: 32px; }
    .page-header { margin-bottom: 28px; }
    .page-header h1 { font-size: 22px; font-weight: 600; color: var(--text); }
    .page-header p { font-size: 14px; color: var(--muted); margin-top: 4px; }

    /* Stats */
    .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 32px; }
    .stat-card {
      background: var(--card);
      border-radius: 14px;
      padding: 20px;
      border: 1px solid var(--border);
    }
    .stat-label { font-size: 12px; color: var(--muted); font-weight: 500; margin-bottom: 8px; }
    .stat-value { font-size: 28px; font-weight: 600; color: var(--text); }
    .stat-value span { font-size: 13px; font-weight: 400; color: var(--muted); }

    /* Section */
    .section-title {
      font-size: 16px; font-weight: 600; color: var(--text);
      margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between;
    }
    .section-title a { font-size: 13px; font-weight: 400; color: var(--accent); text-decoration: none; }

    /* Course grid */
    .courses-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; margin-bottom: 32px; }
    .course-card {
      background: var(--card);
      border-radius: 14px;
      border: 1px solid var(--border);
      overflow: hidden;
      transition: transform 0.15s, box-shadow 0.15s;
    }
    .course-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
    .course-img {
      width: 100%; height: 140px;
      background: var(--accent-light);
      display: flex; align-items: center; justify-content: center;
      overflow: hidden;
    }
    .course-img img { width: 100%; height: 100%; object-fit: cover; }
    .course-img-placeholder { font-size: 36px; }
    .course-body { padding: 16px; }
    .course-name { font-size: 15px; font-weight: 600; color: var(--text); margin-bottom: 4px; }
    .course-author { font-size: 12px; color: var(--muted); margin-bottom: 8px; }
    .course-meta { display: flex; gap: 8px; margin-bottom: 12px; flex-wrap: wrap; }
    .badge {
      font-size: 11px; padding: 3px 8px;
      border-radius: 20px; font-weight: 500;
    }
    .badge-green { background: var(--accent-light); color: var(--accent); }
    .badge-gray { background: var(--bg); color: var(--muted); }
    .btn-enroll {
      width: 100%; padding: 9px;
      background: var(--accent); color: white;
      border: none; border-radius: 8px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px; font-weight: 500;
      cursor: pointer; transition: background 0.15s;
    }
    .btn-enroll:hover { background: #235a3a; }
    .btn-enrolled {
      width: 100%; padding: 9px;
      background: var(--accent-light); color: var(--accent);
      border: 1px solid #a8d5bb; border-radius: 8px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px; font-weight: 500;
      cursor: pointer;
    }
    .btn-view {
      width: 100%; padding: 9px;
      background: var(--text); color: white;
      border: none; border-radius: 8px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px; font-weight: 500;
      cursor: pointer; transition: background 0.15s;
      text-decoration: none; display: block; text-align: center;
    }

    /* Page sections */
    .page-section { display: none; }
    .page-section.active { display: block; }

    /* Lessons list */
    .lesson-item {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 14px 16px;
      margin-bottom: 8px;
      display: flex; align-items: center; gap: 12px;
    }
    .lesson-num {
      width: 28px; height: 28px;
      background: var(--accent-light);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 12px; font-weight: 600; color: var(--accent);
      flex-shrink: 0;
    }
    .lesson-info { flex: 1; }
    .lesson-name { font-size: 14px; font-weight: 500; color: var(--text); }
    .lesson-desc { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .btn-watch {
      padding: 6px 14px;
      background: var(--accent); color: white;
      border: none; border-radius: 6px;
      font-size: 12px; font-weight: 500;
      cursor: pointer; text-decoration: none;
    }

    .btn-cancel {
      width: 100%; padding: 9px;
      background: #fff0f0; color: #c0392b;
      border: 1px solid #f5c2c2; border-radius: 8px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px; font-weight: 500;
      cursor: pointer; margin-top: 6px;
      transition: background 0.15s;
    }
    .btn-cancel:hover { background: #ffe0e0; }
    .btn-complete {
      width: 100%; padding: 9px;
      background: #f0f7ff; color: #2980b9;
      border: 1px solid #b8d9f5; border-radius: 8px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px; font-weight: 500;
      cursor: pointer; margin-top: 6px;
      transition: background 0.15s;
    }
    .btn-complete:hover { background: #daeeff; }
    .back-btn {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 8px 14px;
      background: var(--card); border: 1px solid var(--border);
      border-radius: 8px; font-size: 13px; color: var(--muted);
      cursor: pointer; margin-bottom: 20px; font-family: 'DM Sans', sans-serif;
    }
    .back-btn:hover { color: var(--text); }

    .btn-cancel {
      width: 100%; padding: 9px;
      background: #fff0f0; color: #c0392b;
      border: 1px solid #f5c2c2; border-radius: 8px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px; font-weight: 500;
      cursor: pointer; transition: background 0.15s;
      margin-top: 6px;
    }
    .btn-cancel:hover { background: #ffe0e0; }
    .btn-complete {
      width: 100%; padding: 9px;
      background: #1a1a1a; color: white;
      border: none; border-radius: 8px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px; font-weight: 500;
      cursor: pointer; margin-top: 6px;
      transition: background 0.15s;
    }
    .btn-complete:hover { background: #333; }
    .completed-badge {
      text-align: center; padding: 10px;
      background: var(--accent-light);
      border-radius: 8px; color: var(--accent);
      font-size: 13px; font-weight: 600;
      margin-top: 6px;
    }
    /* Congrats overlay */
    .congrats-overlay {
      display: none;
      position: fixed; inset: 0;
      background: rgba(0,0,0,0.5);
      z-index: 999;
      align-items: center;
      justify-content: center;
    }
    .congrats-overlay.show { display: flex; }
    .congrats-box {
      background: white; border-radius: 20px;
      padding: 40px; text-align: center;
      max-width: 380px; width: 90%;
      animation: popIn 0.3s ease;
    }
    @keyframes popIn {
      from { transform: scale(0.8); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
    .congrats-emoji { font-size: 56px; margin-bottom: 16px; }
    .congrats-box h2 { font-size: 22px; font-weight: 600; margin-bottom: 8px; color: var(--accent); }
    .congrats-box p { font-size: 14px; color: var(--muted); margin-bottom: 24px; }
    .btn-congrats-close {
      padding: 10px 28px;
      background: var(--accent); color: white;
      border: none; border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px; font-weight: 500;
      cursor: pointer;
    }

    /* Premium */
    .premium-badge { display:inline-flex; align-items:center; gap:5px; background:#fff8e1; color:#f57c00; border:1px solid #ffe082; border-radius:20px; padding:3px 10px; font-size:12px; font-weight:600; }
    .locked-lesson { opacity:0.6; }
    .btn-locked { padding:6px 14px; background:#f5f5f5; color:#999; border:1px solid #ddd; border-radius:6px; font-size:12px; cursor:pointer; }
    .btn-locked:hover { background:#fff3e0; color:#f57c00; border-color:#ffe082; }
    .premium-modal-overlay { display:none; position:fixed; top:0;left:0;right:0;bottom:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center; }
    .premium-modal-overlay.show { display:flex; }
    .premium-modal { background:#fff; border-radius:20px; padding:32px; max-width:420px; width:90%; }
    .premium-modal h2 { font-size:20px; font-weight:600; margin-bottom:6px; }
    .premium-modal p { font-size:14px; color:#7a7a7a; margin-bottom:20px; }
    .price-tag { font-size:32px; font-weight:700; color:#2c6e49; margin-bottom:20px; }
    .price-tag span { font-size:14px; font-weight:400; color:#7a7a7a; }
    .payment-options { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:16px; }
    .pay-btn { padding:12px; border:2px solid #e2e0db; border-radius:10px; background:#fff; cursor:pointer; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500; transition:all 0.15s; display:flex; flex-direction:column; align-items:center; gap:4px; }
    .pay-btn:hover { border-color:#2c6e49; background:#d8ede1; }
    .pay-btn.selected { border-color:#2c6e49; background:#d8ede1; color:#2c6e49; }
    .pay-icon { font-size:24px; }
    .upi-input { width:100%; padding:10px 14px; border:1.5px solid #e2e0db; border-radius:10px; font-family:'DM Sans',sans-serif; font-size:14px; margin-bottom:12px; outline:none; display:none; }
    .upi-input:focus { border-color:#2c6e49; }
    .btn-pay { width:100%; padding:13px; background:#2c6e49; color:#fff; border:none; border-radius:10px; font-family:'DM Sans',sans-serif; font-size:15px; font-weight:600; cursor:pointer; }
    .btn-pay:hover { background:#235a3a; }
    .btn-close-modal { background:none; border:none; font-size:20px; cursor:pointer; color:#999; float:right; }
    .pay-success { display:none; text-align:center; padding:20px 0; }
    .pay-success .checkmark { font-size:48px; }
  </style>
</head>
<body>


<!-- Premium Modal -->
<div class="premium-modal-overlay" id="premium-modal">
  <div class="premium-modal">
    <?php if($is_premium): ?>
    <div id="pay-form-section">
      <button class="btn-close-modal" onclick="closePremiumModal()">✕</button>
      <div style="font-size:32px; margin-bottom:8px;">⭐</div>
      <h2>Premium Active</h2>
      <p>You have full access to all lessons!</p>
      <div style="background:#d8ede1; border-radius:12px; padding:16px; margin-bottom:20px; text-align:center;">
        <div style="font-size:13px; color:#2c6e49; font-weight:500; margin-bottom:4px;">Days Remaining</div>
        <div style="font-size:40px; font-weight:700; color:#2c6e49;"><?php echo $days_left; ?></div>
        <div style="font-size:12px; color:#2c6e49;">days left</div>
        <?php if($premium_expiry): ?>
        <div style="font-size:12px; color:#7a7a7a; margin-top:6px;">Expires: <?php echo date('d M Y', strtotime($premium_expiry)); ?></div>
        <?php endif; ?>
      </div>
      <button class="btn-pay" style="background:#2c6e49; margin-bottom:10px;" onclick="window.location.href='studentDashboard.php'">Continue Learning ✓</button>
      <button class="btn-pay" style="background:#fff; color:#c0392b; border:1px solid #f5c2c2;" onclick="cancelPremium()">Cancel Premium</button>
    </div>
    <?php else: ?>
    <div id="pay-form-section">
      <button class="btn-close-modal" onclick="closePremiumModal()">✕</button>
      <div style="font-size:32px; margin-bottom:8px;">⭐</div>
      <h2>Go Premium</h2>
      <p>Unlock all lessons across every course!</p>
      <div class="price-tag">₹99 <span>/month</span></div>
      <div class="payment-options">
        <button class="pay-btn" onclick="selectPayment('gpay', this)"><span class="pay-icon">🔵</span>Google Pay</button>
        <button class="pay-btn" onclick="selectPayment('paytm', this)"><span class="pay-icon">🔷</span>Paytm</button>
        <button class="pay-btn" onclick="selectPayment('phonepe', this)"><span class="pay-icon">🟣</span>PhonePe</button>
        <button class="pay-btn" onclick="selectPayment('upi', this)"><span class="pay-icon">📲</span>UPI ID</button>
      </div>
      <input type="text" class="upi-input" id="upi-id-input" placeholder="Enter UPI ID (e.g. name@upi)"/>
      <div id="pay-error" style="color:#c0392b; font-size:13px; margin-bottom:10px; display:none;"></div>
      <button class="btn-pay" onclick="processPremiumPayment()">Pay ₹99 & Unlock All</button>
    </div>
    <?php endif; ?>
    <div class="pay-success" id="pay-success-section">
      <div class="checkmark">🎉</div>
      <h2 style="margin-top:12px;">Payment Successful!</h2>
      <p>You are now a Premium member! All lessons are unlocked.</p>
      <button class="btn-pay" onclick="window.location.reload()">Go to Dashboard</button>
    </div>
  </div>
</div>

<!-- Congrats Overlay -->
<div class="congrats-overlay" id="congrats-overlay">
  <div class="congrats-box">
    <div class="congrats-emoji">🎉</div>
    <h2>Congratulations!</h2>
    <p id="congrats-msg">You have successfully completed the course!</p>
    <button class="btn-congrats-close" onclick="closeCongratsAndReload()">Awesome!</button>
  </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">
      <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
    </div>
    <span class="brand-name">TechLearn</span>
  </div>

  <div class="nav-label">Menu</div>
  <a class="nav-item active" id="nav-dashboard" onclick="showPage('dashboard', this)">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
    Dashboard
  </a>
  <a class="nav-item" id="nav-courses" onclick="showPage('courses', this)">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
    All Courses
  </a>
  <a class="nav-item" id="nav-enrolled" onclick="showPage('enrolled', this)">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    My Courses
  </a>

  <a class="nav-item" id="nav-premium" onclick="openPremiumModal()">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
    <?php if($is_premium): ?>
    <span style="flex:1">Premium ⭐</span><span style="font-size:10px;background:#d8ede1;color:#2c6e49;padding:2px 6px;border-radius:10px;">Active</span>
    <?php else: ?>
    Get Premium
    <?php endif; ?>
  </a>
  <div class="sidebar-bottom">
    <div class="user-card">
      <div class="avatar"><?php echo strtoupper(substr($stu_name, 0, 1)); ?></div>
      <div class="user-info">
        <p><?php echo htmlspecialchars($stu_name); ?></p>
        <span>Student</span>
      </div>
    </div>
    <form action="studentLogout.php" method="post">
      <button type="submit" class="logout-btn">Sign Out</button>
    </form>
  </div>
</div>

<!-- Main Content -->
<div class="main">

  <!-- Dashboard Page -->
  <div class="page-section active" id="page-dashboard">
    <div class="page-header">
      <h1>Welcome back, <?php echo htmlspecialchars(explode(' ', $stu_name)[0]); ?>! 👋</h1>
      <p>Continue learning where you left off.</p>
    </div>

    <div class="stats">
      <div class="stat-card">
        <div class="stat-label">Available Courses</div>
        <div class="stat-value"><?php echo $courses_result->num_rows; ?> <span>courses</span></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Enrolled Courses</div>
        <div class="stat-value"><?php echo $enrolled_count; ?> <span>enrolled</span></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Status</div>
        <div class="stat-value" style="font-size:18px; color: var(--accent);">Active</div>
      </div>
    </div>

    <div class="section-title">
      My Enrolled Courses
      <a onclick="showPage('enrolled', document.getElementById('nav-enrolled'))">View all →</a>
    </div>
    <div class="courses-grid">
      <?php
      $enrolled_result3 = $conn->query($enrolled_sql);
      if($enrolled_result3->num_rows > 0):
        while($c = $enrolled_result3->fetch_assoc()):
      ?>
      <div class="course-card">
        <div class="course-img">
          <img src="<?php echo $c['course_img']; ?>" alt="" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'"/>
          <div class="course-img-placeholder" style="display:none">📚</div>
        </div>
        <div class="course-body">
          <div class="course-name"><?php echo htmlspecialchars($c['course_name']); ?></div>
          <div class="course-author">by <?php echo htmlspecialchars($c['course_author']); ?></div>
          <div class="course-meta">
            <span class="badge badge-green"><?php echo $c['course_duration']; ?></span>
          </div>
          <a class="btn-view" onclick="showLessons(<?php echo $c['course_id']; ?>, '<?php echo htmlspecialchars($c['course_name']); ?>')">View Lessons</a>
        </div>
      </div>
      <?php endwhile; else: ?>
      <div class="empty-state" style="grid-column: 1/-1;">
        <div style="font-size:36px;">📖</div>
        <p>You haven't enrolled in any courses yet.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- All Courses Page -->
  <div class="page-section" id="page-courses">
    <div class="page-header">
      <h1>All Courses</h1>
      <p>Browse and enroll in available courses.</p>
    </div>
    <div class="courses-grid">
      <?php
      $all_courses = $conn->query("SELECT * FROM course");
      while($c = $all_courses->fetch_assoc()):
        $is_enrolled = in_array($c['course_id'], $enrolled_ids);
      ?>
      <div class="course-card">
        <div class="course-img">
          <img src="<?php echo $c['course_img']; ?>" alt="" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'"/>
          <div class="course-img-placeholder" style="display:none">📚</div>
        </div>
        <div class="course-body">
          <div class="course-name"><?php echo htmlspecialchars($c['course_name']); ?></div>
          <div class="course-author">by <?php echo htmlspecialchars($c['course_author']); ?></div>
          <div class="course-meta">
            <span class="badge badge-green"><?php echo $c['course_duration']; ?></span>
          </div>
          <?php if($is_enrolled): ?>
          <button class="btn-enrolled" onclick="showLessons(<?php echo $c['course_id']; ?>, '<?php echo htmlspecialchars($c['course_name']); ?>')">✓ Enrolled — View Lessons</button>
          <?php else: ?>
          <button class="btn-enroll" onclick="enrollCourse(<?php echo $c['course_id']; ?>, this)">Enroll Now</button>
          <?php endif; ?>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- Enrolled Courses Page -->
  <div class="page-section" id="page-enrolled">
    <div class="page-header">
      <h1>My Courses</h1>
      <p>Courses you are enrolled in.</p>
    </div>
    <div class="courses-grid" id="enrolled-grid">
      <?php
      $enrolled_result4 = $conn->query($enrolled_sql);
      if($enrolled_result4->num_rows > 0):
        while($c = $enrolled_result4->fetch_assoc()):
      ?>
      <div class="course-card" id="card-<?php echo $c['course_id']; ?>">
        <div class="course-img">
          <img src="<?php echo $c['course_img']; ?>" alt="" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'"/>
          <div class="course-img-placeholder" style="display:none">📚</div>
        </div>
        <div class="course-body">
          <div class="course-name"><?php echo htmlspecialchars($c['course_name']); ?></div>
          <div class="course-author">by <?php echo htmlspecialchars($c['course_author']); ?></div>
          <div class="course-meta">
            <span class="badge badge-green"><?php echo $c['course_duration']; ?></span>
          </div>
          <a class="btn-view" onclick="showLessons(<?php echo $c['course_id']; ?>, '<?php echo htmlspecialchars($c['course_name']); ?>', true)">View Lessons</a>
          <button class="btn-complete" onclick="completeCourse(<?php echo $c['course_id']; ?>, '<?php echo htmlspecialchars($c['course_name']); ?>', this)">✓ Mark as Complete</button>
          <button class="btn-cancel" onclick="unenrollCourse(<?php echo $c['course_id']; ?>, 'card-<?php echo $c['course_id']; ?>')">✕ Cancel Enrollment</button>
        </div>
      </div>
      <?php endwhile; else: ?>
      <div class="empty-state" style="grid-column: 1/-1;">
        <div style="font-size:36px;">📖</div>
        <p>No enrolled courses yet. Go to All Courses to enroll!</p>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Lessons Page -->
  <div class="page-section" id="page-lessons">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <button class="back-btn" onclick="goBack()">← Back</button>
      <button class="btn-complete" id="btn-complete-lesson" style="width:auto; padding:9px 20px; margin-top:0; display:none;" onclick="completeCourseFromLesson()">✓ Mark as Complete</button>
    </div>
    <div class="page-header">
      <h1 id="lessons-title">Lessons</h1>
      <p>Watch the lessons for this course.</p>
    </div>
    <div id="lessons-list"></div>
  </div>

</div>

<script>
let lastPage = 'dashboard';
let currentCourseId = null;
let currentCourseName = null;
let showCompleteBtn = false;

function showPage(name, el) {
  document.querySelectorAll('.page-section').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  document.getElementById('page-' + name).classList.add('active');
  if(el) el.classList.add('active');
  lastPage = name;
}

function goBack() {
  showPage(lastPage === 'lessons' ? 'enrolled' : lastPage, document.getElementById('nav-' + (lastPage === 'lessons' ? 'enrolled' : lastPage)));
}

function enrollCourse(courseId, btn) {
  btn.disabled = true;
  btn.textContent = 'Enrolling...';
  fetch('enrollCourse.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `course_id=${courseId}`
  })
  .then(r => r.json())
  .then(data => {
    if(data == 1) {
      btn.textContent = '✓ Enrolled';
      btn.className = 'btn-enrolled';
      btn.disabled = false;
    }
  })
  .catch(() => { btn.textContent = 'Enroll Now'; btn.disabled = false; });
}

function unenrollCourse(courseId, cardId) {
  if(!confirm('Cancel enrollment in this course?')) return;
  fetch('unenrollCourse.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `course_id=${courseId}`
  })
  .then(r => r.json())
  .then(data => {
    if(data == 1) {
      const card = document.getElementById(cardId);
      if(card) card.remove();
    }
  });
}

function completeCourse(courseId, courseName, btn) {
  if(!confirm('Mark "' + courseName + '" as completed?')) return;
  btn.disabled = true;
  fetch('completeCourse.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `course_id=${courseId}`
  })
  .then(r => r.json())
  .then(data => {
    if(data == 1) {
      document.getElementById('congrats-msg').textContent = 'You completed "' + courseName + '"! Great job! 🚀';
      document.getElementById('congrats-overlay').classList.add('show');
    }
  });
}

function completeCourseFromLesson() {
  if(currentCourseId) completeCourse(currentCourseId, currentCourseName, document.getElementById('btn-complete-lesson'));
}

function closeCongratsAndReload() {
  window.location.reload();
}

function showLessons(courseId, courseName, showComplete) {
  document.querySelectorAll('.page-section').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  document.getElementById('page-lessons').classList.add('active');
  document.getElementById('lessons-title').textContent = courseName;
  document.getElementById('lessons-list').innerHTML = '<p style="color:var(--muted)">Loading...</p>';
  currentCourseId = courseId;
  currentCourseName = courseName;
  const completeBtn = document.getElementById('btn-complete-lesson');
  completeBtn.style.display = showComplete ? 'block' : 'none';

  fetch('getLessons.php?course_id=' + courseId)
  .then(r => r.json())
  .then(data => {
    const lessons = data.lessons || data;
    if(!lessons || lessons.length === 0) {
      document.getElementById('lessons-list').innerHTML = '<div class="empty-state"><div style="font-size:36px">🎬</div><p>No lessons available yet.</p></div>';
      return;
    }
    let html = '';
    lessons.forEach((l, i) => {
      if(l.locked) {
        html += `<div class="lesson-item locked-lesson">
          <div class="lesson-num">${i+1}</div>
          <div class="lesson-info">
            <div class="lesson-name">🔒 ${l.lesson_name}</div>
            <div class="lesson-desc">Premium lesson — unlock to watch</div>
          </div>
          <button class="btn-locked" onclick="openPremiumModal()">🔒 Unlock</button>
        </div>`;
      } else {
        html += `<div class="lesson-item">
          <div class="lesson-num">${i+1}</div>
          <div class="lesson-info">
            <div class="lesson-name">${l.lesson_name}</div>
            <div class="lesson-desc">${l.lesson_desc}</div>
          </div>
          <a href="${l.lesson_link}" target="_blank" class="btn-watch">Watch</a>
        </div>`;
      }
    });
    document.getElementById('lessons-list').innerHTML = html;
  });
}

let selectedPayment = '';

function openPremiumModal() {
  document.getElementById('premium-modal').classList.add('show');
}

function closePremiumModal() {
  document.getElementById('premium-modal').classList.remove('show');
}

function cancelPremium() {
  if(!confirm('Are you sure you want to cancel your Premium subscription?')) return;
  fetch('cancelPremium.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'cancel=1'
  })
  .then(r => r.json())
  .then(data => {
    if(data.status == 1) {
      alert('Premium cancelled successfully.');
      window.location.reload();
    }
  });
}

function selectPayment(method, btn) {
  selectedPayment = method;
  document.querySelectorAll('.pay-btn').forEach(b => b.classList.remove('selected'));
  btn.classList.add('selected');
  const upiInput = document.getElementById('upi-id-input');
  upiInput.style.display = method === 'upi' ? 'block' : 'none';
}

function processPremiumPayment() {
  const errEl = document.getElementById('pay-error');
  errEl.style.display = 'none';
  if(!selectedPayment) { errEl.textContent = 'Please select a payment method!'; errEl.style.display = 'block'; return; }
  if(selectedPayment === 'upi') {
    const upiId = document.getElementById('upi-id-input').value.trim();
    if(!upiId || !upiId.includes('@')) { errEl.textContent = 'Please enter a valid UPI ID!'; errEl.style.display = 'block'; return; }
  }
  const btn = document.querySelector('.btn-pay');
  btn.textContent = 'Processing...';
  btn.disabled = true;
  fetch('buyPremium.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `payment_method=${selectedPayment}&upi_id=${document.getElementById('upi-id-input').value}`
  })
  .then(r => r.json())
  .then(data => {
    if(data.status == 1) {
      document.getElementById('pay-form-section').style.display = 'none';
      document.getElementById('pay-success-section').style.display = 'block';
    } else {
      btn.textContent = 'Pay ₹99 & Unlock All';
      btn.disabled = false;
      errEl.textContent = data.msg;
      errEl.style.display = 'block';
    }
  });
}
</script>
</body>
</html>