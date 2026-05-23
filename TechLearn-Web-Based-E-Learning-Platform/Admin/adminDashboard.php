<?php
session_start();
include('../dbConnection.php');

if(!isset($_SESSION['is_admin_login'])){
  header('Location: ../index.php');
  exit();
}

$admin_email = $_SESSION['adminLogEmail'];

// Stats
$total_students = $conn->query("SELECT COUNT(*) as cnt FROM student")->fetch_assoc()['cnt'];
$premium_students = $conn->query("SELECT COUNT(*) as cnt FROM student WHERE is_premium=1")->fetch_assoc()['cnt'];
$total_courses = $conn->query("SELECT COUNT(*) as cnt FROM course")->fetch_assoc()['cnt'];
$total_enrollments = $conn->query("SELECT COUNT(*) as cnt FROM courseorder")->fetch_assoc()['cnt'];

// Students with premium days
$students = $conn->query("SELECT stu_id, stu_name, stu_email, stu_occ, is_premium, premium_expiry FROM student ORDER BY stu_id DESC");

// All courses
$courses = $conn->query("SELECT * FROM course ORDER BY course_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TechLearn — Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #f4f2ee; --card: #ffffff; --text: #1a1a1a; --muted: #7a7a7a;
      --accent: #1a3a5c; --accent-light: #dbeafe; --border: #e2e0db; --sidebar-w: 240px;
      --danger: #c0392b; --danger-light: #fff0f0;
    }
    body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }
    /* Sidebar */
    .sidebar { width: var(--sidebar-w); background: var(--accent); padding: 24px 16px; position: fixed; top:0;left:0;bottom:0; display:flex; flex-direction:column; }
    .sidebar-brand { display:flex; align-items:center; gap:10px; margin-bottom:32px; padding:0 8px; }
    .brand-icon { width:36px;height:36px; background:rgba(255,255,255,0.15); border-radius:10px; display:flex; align-items:center; justify-content:center; }
    .brand-icon svg { width:20px;height:20px;fill:white; }
    .brand-name { font-family:'Playfair Display',serif; font-size:18px; color:white; }
    .brand-sub { font-size:10px; color:rgba(255,255,255,0.5); display:block; }
    .nav-label { font-size:11px; font-weight:600; color:rgba(255,255,255,0.4); text-transform:uppercase; letter-spacing:1px; padding:0 8px; margin-bottom:6px; margin-top:16px; }
    .nav-item { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; font-size:14px; font-weight:500; color:rgba(255,255,255,0.7); cursor:pointer; margin-bottom:2px; text-decoration:none; transition:all 0.15s; }
    .nav-item:hover { background:rgba(255,255,255,0.1); color:white; }
    .nav-item.active { background:rgba(255,255,255,0.15); color:white; }
    .nav-item svg { width:18px;height:18px;flex-shrink:0; }
    .sidebar-bottom { margin-top:auto; }
    .admin-card { display:flex; align-items:center; gap:10px; padding:12px; background:rgba(255,255,255,0.1); border-radius:10px; }
    .avatar { width:36px;height:36px; background:rgba(255,255,255,0.2); border-radius:50%; display:flex; align-items:center; justify-content:center; color:white; font-size:14px; font-weight:600; }
    .admin-info p { font-size:13px; font-weight:500; color:white; }
    .admin-info span { font-size:11px; color:rgba(255,255,255,0.5); }
    .logout-btn { display:block; width:100%; margin-top:8px; padding:8px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2); border-radius:8px; font-family:'DM Sans',sans-serif; font-size:13px; color:rgba(255,255,255,0.7); cursor:pointer; transition:all 0.15s; }
    .logout-btn:hover { background:rgba(255,0,0,0.2); color:white; }
    /* Main */
    .main { margin-left:var(--sidebar-w); flex:1; padding:32px; }
    .page-header { margin-bottom:28px; }
    .page-header h1 { font-size:22px; font-weight:600; }
    .page-header p { font-size:14px; color:var(--muted); margin-top:4px; }
    /* Stats */
    .stats { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:32px; }
    .stat-card { background:var(--card); border-radius:14px; padding:20px; border:1px solid var(--border); }
    .stat-icon { width:40px;height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:12px; font-size:20px; }
    .stat-label { font-size:12px; color:var(--muted); font-weight:500; margin-bottom:4px; }
    .stat-value { font-size:28px; font-weight:600; }
    /* Section */
    .section-title { font-size:16px; font-weight:600; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; }
    /* Table */
    .table-wrap { background:var(--card); border-radius:14px; border:1px solid var(--border); overflow:hidden; margin-bottom:28px; }
    table { width:100%; border-collapse:collapse; }
    th { padding:12px 16px; font-size:12px; font-weight:600; color:var(--muted); text-align:left; background:var(--bg); border-bottom:1px solid var(--border); text-transform:uppercase; letter-spacing:0.5px; }
    td { padding:12px 16px; font-size:13px; border-bottom:1px solid var(--border); }
    tr:last-child td { border-bottom:none; }
    tr:hover td { background:#fafaf8; }
    /* Badges */
    .badge { font-size:11px; padding:3px 8px; border-radius:20px; font-weight:500; }
    .badge-green { background:#d8ede1; color:#2c6e49; }
    .badge-blue { background:#dbeafe; color:#1a3a5c; }
    .badge-gray { background:#f0f0f0; color:#666; }
    .badge-gold { background:#fff8e1; color:#f57c00; }
    .badge-red { background:#fff0f0; color:#c0392b; }
    /* Buttons */
    .btn-sm { padding:5px 12px; border-radius:6px; font-size:12px; font-weight:500; cursor:pointer; border:none; font-family:'DM Sans',sans-serif; transition:all 0.15s; }
    .btn-danger { background:#fff0f0; color:#c0392b; }
    .btn-danger:hover { background:#c0392b; color:white; }
    .btn-edit { background:#dbeafe; color:#1a3a5c; }
    .btn-edit:hover { background:#1a3a5c; color:white; }
    .btn-primary { background:var(--accent); color:white; padding:10px 18px; border-radius:10px; font-size:13px; font-weight:500; cursor:pointer; border:none; font-family:'DM Sans',sans-serif; }
    .btn-primary:hover { opacity:0.9; }
    /* Page sections */
    .page-section { display:none; }
    .page-section.active { display:block; }
    /* Modal */
    .modal-overlay { display:none; position:fixed; top:0;left:0;right:0;bottom:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center; }
    .modal-overlay.show { display:flex; }
    .modal { background:white; border-radius:20px; padding:32px; max-width:480px; width:90%; max-height:90vh; overflow-y:auto; }
    .modal h2 { font-size:18px; font-weight:600; margin-bottom:20px; }
    .form-group { margin-bottom:14px; }
    .form-group label { display:block; font-size:13px; font-weight:500; margin-bottom:5px; }
    .form-group input, .form-group textarea, .form-group select { width:100%; padding:10px 14px; border:1.5px solid var(--border); border-radius:10px; font-family:'DM Sans',sans-serif; font-size:14px; outline:none; }
    .form-group input:focus, .form-group textarea:focus { border-color:var(--accent); }
    .form-group textarea { height:80px; resize:vertical; }
    .modal-btns { display:flex; gap:10px; margin-top:20px; }
    .btn-cancel-modal { flex:1; padding:10px; border:1px solid var(--border); border-radius:10px; background:white; font-family:'DM Sans',sans-serif; font-size:14px; cursor:pointer; }
    .btn-save { flex:2; padding:10px; background:var(--accent); color:white; border:none; border-radius:10px; font-family:'DM Sans',sans-serif; font-size:14px; font-weight:500; cursor:pointer; }
    .search-input { padding:8px 14px; border:1.5px solid var(--border); border-radius:8px; font-family:'DM Sans',sans-serif; font-size:13px; outline:none; width:220px; }
    .search-input:focus { border-color:var(--accent); }
  </style>
</head>
<body>
<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg></div>
    <div>
      <span class="brand-name">TechLearn</span>
      <span class="brand-sub">Admin Panel</span>
    </div>
  </div>
  <div class="nav-label">Main</div>
  <a class="nav-item active" id="nav-dashboard" onclick="showPage('dashboard',this)">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
    Dashboard
  </a>
  <a class="nav-item" id="nav-students" onclick="showPage('students',this)">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
    Students
  </a>
  <a class="nav-item" id="nav-courses" onclick="showPage('courses',this)">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
    Courses
  </a>
  <a class="nav-item" id="nav-premium" onclick="showPage('premium',this)">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
    Premium Members
  </a>
  <div class="sidebar-bottom">
    <div class="admin-card">
      <div class="avatar">A</div>
      <div class="admin-info"><p>Admin</p><span><?php echo htmlspecialchars($admin_email); ?></span></div>
    </div>
    <form action="adminLogout.php" method="post"><button type="submit" class="logout-btn">Sign Out</button></form>
  </div>
</div>

<!-- Main -->
<div class="main">

  <!-- Dashboard -->
  <div class="page-section active" id="page-dashboard">
    <div class="page-header">
      <h1>Admin Dashboard</h1>
      <p>Overview of TechLearn platform.</p>
    </div>
    <div class="stats">
      <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe;">👥</div>
        <div class="stat-label">Total Students</div>
        <div class="stat-value"><?php echo $total_students; ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:#fff8e1;">⭐</div>
        <div class="stat-label">Premium Members</div>
        <div class="stat-value"><?php echo $premium_students; ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:#d8ede1;">📚</div>
        <div class="stat-label">Total Courses</div>
        <div class="stat-value"><?php echo $total_courses; ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:#f3e8ff;">🎓</div>
        <div class="stat-label">Total Enrollments</div>
        <div class="stat-value"><?php echo $total_enrollments; ?></div>
      </div>
    </div>

    <!-- Recent Students -->
    <div class="section-title">Recent Students</div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Name</th><th>Email</th><th>Occupation</th><th>Premium</th><th>Enrolled</th></tr></thead>
        <tbody>
        <?php
        $recent = $conn->query("SELECT s.*, COUNT(co.course_id) as enrolled_count FROM student s LEFT JOIN courseorder co ON s.stu_email=co.stu_email GROUP BY s.stu_id ORDER BY s.stu_id DESC LIMIT 5");
        while($s = $recent->fetch_assoc()):
          $days = 0;
          if($s['is_premium'] && $s['premium_expiry']) {
            $diff = (new DateTime())->diff(new DateTime($s['premium_expiry']));
            $days = $diff->invert ? 0 : $diff->days;
          }
        ?>
        <tr>
          <td><?php echo htmlspecialchars($s['stu_name']); ?></td>
          <td><?php echo htmlspecialchars($s['stu_email']); ?></td>
          <td><?php echo htmlspecialchars($s['stu_occ']); ?></td>
          <td><?php if($s['is_premium']): ?><span class="badge badge-gold">⭐ <?php echo $days; ?> days</span><?php else: ?><span class="badge badge-gray">Free</span><?php endif; ?></td>
          <td><span class="badge badge-blue"><?php echo $s['enrolled_count']; ?> courses</span></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Students -->
  <div class="page-section" id="page-students">
    <div class="page-header">
      <h1>Students</h1>
      <p>Manage all student accounts.</p>
    </div>
    <div class="section-title">
      All Students (<?php echo $total_students; ?>)
      <input type="text" class="search-input" placeholder="Search by name or email..." oninput="filterTable(this,'students-table')"/>
    </div>
    <div class="table-wrap">
      <table id="students-table">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Occupation</th><th>Premium</th><th>Enrolled Courses</th><th>Action</th></tr></thead>
        <tbody>
        <?php
        $all_students = $conn->query("SELECT s.*, COUNT(co.course_id) as enrolled_count FROM student s LEFT JOIN courseorder co ON s.stu_email=co.stu_email GROUP BY s.stu_id ORDER BY s.stu_id DESC");
        while($s = $all_students->fetch_assoc()):
          $days = 0;
          if($s['is_premium'] && $s['premium_expiry']) {
            $diff = (new DateTime())->diff(new DateTime($s['premium_expiry']));
            $days = $diff->invert ? 0 : $diff->days;
          }
        ?>
        <tr>
          <td><?php echo $s['stu_id']; ?></td>
          <td><?php echo htmlspecialchars($s['stu_name']); ?></td>
          <td><?php echo htmlspecialchars($s['stu_email']); ?></td>
          <td><?php echo htmlspecialchars($s['stu_occ']); ?></td>
          <td><?php if($s['is_premium']): ?><span class="badge badge-gold">⭐ <?php echo $days; ?> days left</span><?php else: ?><span class="badge badge-gray">Free</span><?php endif; ?></td>
          <td><span class="badge badge-blue"><?php echo $s['enrolled_count']; ?> courses</span></td>
          <td>
            <button class="btn-sm btn-danger" onclick="deleteStudent(<?php echo $s['stu_id']; ?>, '<?php echo htmlspecialchars($s['stu_name']); ?>', this)">Delete</button>
          </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Courses -->
  <div class="page-section" id="page-courses">
    <div class="page-header">
      <h1>Courses</h1>
      <p>Add, edit or delete courses.</p>
    </div>
    <div class="section-title">
      All Courses (<?php echo $total_courses; ?>)
      <button class="btn-primary" onclick="openAddCourse()">+ Add Course</button>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>ID</th><th>Course Name</th><th>Author</th><th>Duration</th><th>Enrollments</th><th>Actions</th></tr></thead>
        <tbody id="courses-table-body">
        <?php
        $all_courses = $conn->query("SELECT c.*, COUNT(co.course_id) as enroll_count FROM course c LEFT JOIN courseorder co ON c.course_id=co.course_id GROUP BY c.course_id ORDER BY c.course_id DESC");
        while($c = $all_courses->fetch_assoc()):
        ?>
        <tr id="course-row-<?php echo $c['course_id']; ?>">
          <td><?php echo $c['course_id']; ?></td>
          <td><?php echo htmlspecialchars($c['course_name']); ?></td>
          <td><?php echo htmlspecialchars($c['course_author']); ?></td>
          <td><span class="badge badge-green"><?php echo $c['course_duration']; ?></span></td>
          <td><span class="badge badge-blue"><?php echo $c['enroll_count']; ?> students</span></td>
          <td style="display:flex;gap:6px;">
            <button class="btn-sm btn-edit" onclick="openEditCourse(<?php echo $c['course_id']; ?>,'<?php echo addslashes($c['course_name']); ?>','<?php echo addslashes($c['course_author']); ?>','<?php echo addslashes($c['course_duration']); ?>','<?php echo addslashes($c['course_desc']); ?>')">Edit</button>
            <button class="btn-sm btn-danger" onclick="deleteCourse(<?php echo $c['course_id']; ?>,'<?php echo addslashes($c['course_name']); ?>', this)">Delete</button>
          </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Premium Members -->
  <div class="page-section" id="page-premium">
    <div class="page-header">
      <h1>Premium Members</h1>
      <p>Students with active premium subscriptions.</p>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Name</th><th>Email</th><th>Expiry Date</th><th>Days Remaining</th><th>Status</th></tr></thead>
        <tbody>
        <?php
        $premium_list = $conn->query("SELECT * FROM student WHERE is_premium=1 ORDER BY premium_expiry ASC");
        while($s = $premium_list->fetch_assoc()):
          $days = 0;
          $status = 'Active';
          if($s['premium_expiry']) {
            $diff = (new DateTime())->diff(new DateTime($s['premium_expiry']));
            $days = $diff->invert ? 0 : $diff->days;
            if($days <= 3) $status = 'Expiring Soon';
          }
        ?>
        <tr>
          <td><?php echo htmlspecialchars($s['stu_name']); ?></td>
          <td><?php echo htmlspecialchars($s['stu_email']); ?></td>
          <td><?php echo $s['premium_expiry'] ? date('d M Y', strtotime($s['premium_expiry'])) : 'N/A'; ?></td>
          <td><strong><?php echo $days; ?></strong> days</td>
          <td><span class="badge <?php echo $status=='Expiring Soon' ? 'badge-red' : 'badge-gold'; ?>"><?php echo $status=='Expiring Soon' ? '⚠️ '.$status : '⭐ '.$status; ?></span></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Add/Edit Course Modal -->
<div class="modal-overlay" id="course-modal">
  <div class="modal" style="max-width:580px;">
    <h2 id="modal-title">Add New Course</h2>
    <input type="hidden" id="edit-course-id"/>
    
    <div style="background:#f4f2ee;border-radius:10px;padding:16px;margin-bottom:16px;">
      <div style="font-size:13px;font-weight:600;color:#1a3a5c;margin-bottom:12px;">📚 Course Details</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div class="form-group"><label>Course Name *</label><input type="text" id="course-name" placeholder="e.g. Complete PHP"/></div>
        <div class="form-group"><label>Author *</label><input type="text" id="course-author" placeholder="e.g. Traversy Media"/></div>
        <div class="form-group"><label>Duration *</label><input type="text" id="course-duration" placeholder="e.g. 3 Months"/></div>
        <div class="form-group"><label>Image Path</label><input type="text" id="course-img" placeholder="../image/courseimg/php.jpg"/></div>
      </div>
      <div class="form-group"><label>Description</label><textarea id="course-desc" placeholder="Course description..."></textarea></div>
    </div>

    <div style="background:#f4f2ee;border-radius:10px;padding:16px;margin-bottom:16px;" id="lessons-section">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
        <div style="font-size:13px;font-weight:600;color:#1a3a5c;">🎬 Lessons</div>
        <button type="button" onclick="addLessonRow()" style="padding:5px 12px;background:#1a3a5c;color:white;border:none;border-radius:6px;font-size:12px;cursor:pointer;">+ Add Lesson</button>
      </div>
      <div id="lessons-container">
        <!-- lesson rows added by JS -->
      </div>
    </div>

    <div id="modal-error" style="color:#c0392b;font-size:13px;display:none;margin-bottom:10px;"></div>
    <div class="modal-btns">
      <button class="btn-cancel-modal" onclick="closeModal()">Cancel</button>
      <button class="btn-save" id="save-btn" onclick="saveCourse()">Save Course</button>
    </div>
  </div>
</div>

<script>
function showPage(name, el) {
  document.querySelectorAll('.page-section').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  document.getElementById('page-' + name).classList.add('active');
  if(el) el.classList.add('active');
}

function filterTable(input, tableId) {
  const q = input.value.toLowerCase();
  document.querySelectorAll('#' + tableId + ' tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

function deleteStudent(id, name, btn) {
  if(!confirm('Delete student "' + name + '"? This cannot be undone!')) return;
  btn.disabled = true;
  fetch('adminDeleteStudent.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'stu_id=' + id
  })
  .then(r => r.json())
  .then(data => {
    if(data.status == 1) {
      btn.closest('tr').remove();
    } else {
      btn.disabled = false;
      alert('Error deleting student!');
    }
  });
}

function deleteCourse(id, name, btn) {
  if(!confirm('Delete course "' + name + '"? This cannot be undone!')) return;
  btn.disabled = true;
  fetch('adminDeleteCourse.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'course_id=' + id
  })
  .then(r => r.json())
  .then(data => {
    if(data.status == 1) {
      document.getElementById('course-row-' + id).remove();
    } else {
      btn.disabled = false;
      alert('Error deleting course!');
    }
  });
}

let lessonCount = 0;

function addLessonRow(name='', desc='', link='') {
  lessonCount++;
  const c = document.getElementById('lessons-container');
  const div = document.createElement('div');
  div.id = 'lesson-row-' + lessonCount;
  div.style.cssText = 'background:white;border-radius:8px;padding:12px;margin-bottom:8px;border:1px solid #e2e0db;';
  div.innerHTML = `
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
      <span style="font-size:12px;font-weight:600;color:#1a3a5c;">Lesson ${lessonCount}</span>
      <button type="button" onclick="document.getElementById('lesson-row-${lessonCount}').remove()" style="background:none;border:none;color:#c0392b;cursor:pointer;font-size:16px;">✕</button>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px;">
      <input type="text" placeholder="Lesson name *" value="${name}" class="lesson-name" style="padding:8px 12px;border:1.5px solid #e2e0db;border-radius:8px;font-size:13px;font-family:DM Sans,sans-serif;outline:none;"/>
      <input type="text" placeholder="Lesson description" value="${desc}" class="lesson-desc" style="padding:8px 12px;border:1.5px solid #e2e0db;border-radius:8px;font-size:13px;font-family:DM Sans,sans-serif;outline:none;"/>
    </div>
    <input type="text" placeholder="YouTube link * (e.g. https://www.youtube.com/watch?v=...)" value="${link}" class="lesson-link" style="width:100%;padding:8px 12px;border:1.5px solid #e2e0db;border-radius:8px;font-size:13px;font-family:DM Sans,sans-serif;outline:none;"/>
  `;
  c.appendChild(div);
}

function openAddCourse() {
  document.getElementById('modal-title').textContent = 'Add New Course';
  document.getElementById('edit-course-id').value = '';
  document.getElementById('course-name').value = '';
  document.getElementById('course-author').value = '';
  document.getElementById('course-duration').value = '';
  document.getElementById('course-desc').value = '';
  document.getElementById('course-img').value = '';
  document.getElementById('modal-error').style.display = 'none';
  document.getElementById('lessons-container').innerHTML = '';
  document.getElementById('lessons-section').style.display = 'block';
  lessonCount = 0;
  addLessonRow();
  addLessonRow();
  document.getElementById('course-modal').classList.add('show');
}

function openEditCourse(id, name, author, duration, desc) {
  document.getElementById('modal-title').textContent = 'Edit Course';
  document.getElementById('edit-course-id').value = id;
  document.getElementById('course-name').value = name;
  document.getElementById('course-author').value = author;
  document.getElementById('course-duration').value = duration;
  document.getElementById('course-desc').value = desc;
  document.getElementById('modal-error').style.display = 'none';
  document.getElementById('lessons-section').style.display = 'none';
  document.getElementById('course-modal').classList.add('show');
}

function closeModal() {
  document.getElementById('course-modal').classList.remove('show');
}

function saveCourse() {
  const id = document.getElementById('edit-course-id').value;
  const name = document.getElementById('course-name').value.trim();
  const author = document.getElementById('course-author').value.trim();
  const duration = document.getElementById('course-duration').value.trim();
  const desc = document.getElementById('course-desc').value.trim();
  const img = document.getElementById('course-img').value.trim();
  const errEl = document.getElementById('modal-error');
  errEl.style.display = 'none';
  if(!name || !author || !duration) { errEl.textContent = 'Please fill all required fields!'; errEl.style.display = 'block'; return; }

  // Collect lessons if adding new course
  let lessons = [];
  if(!id) {
    const rows = document.getElementById('lessons-container').children;
    for(let row of rows) {
      const lname = row.querySelector('.lesson-name').value.trim();
      const ldesc = row.querySelector('.lesson-desc').value.trim();
      const llink = row.querySelector('.lesson-link').value.trim();
      if(lname && llink) lessons.push({name: lname, desc: ldesc, link: llink});
    }
    if(lessons.length === 0) { errEl.textContent = 'Please add at least one lesson with name and YouTube link!'; errEl.style.display = 'block'; return; }
  }

  const btn = document.getElementById('save-btn');
  btn.textContent = 'Saving...'; btn.disabled = true;

  const url = id ? 'adminEditCourse.php' : 'adminAddCourse.php';
  fetch(url, {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `course_id=${id}&course_name=${encodeURIComponent(name)}&course_author=${encodeURIComponent(author)}&course_duration=${encodeURIComponent(duration)}&course_desc=${encodeURIComponent(desc)}&course_img=${encodeURIComponent(img)}&lessons=${encodeURIComponent(JSON.stringify(lessons))}`
  })
  .then(r => r.json())
  .then(data => {
    btn.textContent = 'Save Course'; btn.disabled = false;
    if(data.status == 1) { closeModal(); window.location.reload(); }
    else { errEl.textContent = 'Error saving course!'; errEl.style.display = 'block'; }
  });
}
</script>
</body>
</html>