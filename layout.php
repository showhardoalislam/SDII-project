<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$title = "Admin Dashboard"; 
function renderLayout($title, $content) {
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?=htmlspecialchars($title)?></title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

  <!-- ✅ Sidebar -->
  <div class="sidebar">
    <h3><?=htmlspecialchars($_SESSION['user_name'] ?? 'User')?></h3>
    <p>Role: <?=htmlspecialchars($_SESSION['role'] ?? '')?></p>
    <nav>
      <?php if ($_SESSION['role']==='student'): ?>
        <a href="student_dashboard.php">📈Dashboard</a>
        <a href="student_queries.php">📃My Queries</a>
        <a href="submit_query.php">📨Submit Query</a>
        <a href="request_meeting.php">🤝Request Meeting</a>
        <a href="student_requests.php">🧭My Meeting</a>
        <a href="faq_list.php">📜FAQ List</a>
        <a href="profile.php">👥Profile Management</a>

      <?php elseif ($_SESSION['role']==='counselor'): ?>
        <a href="counselor_dashboard.php">📈Dashboard</a> 
        <a href="counselor_queries.php">📃Queries</a>
        <a href="counselor_meetings.php">🧭Meetings</a>
        <a href="faq_list.php">📜FAQ List</a>
        <a href="student_list.php">🤵Students</a>
        <a href="profile.php">👥Profile Management</a>

      <?php elseif ($_SESSION['role']==='admin'): ?>
        <a href="admin_dashboard.php">📈Dashboard</a>
        <a href="queries_list.php">📃Queries</a>
        <a href="meetings_list.php">🧭Meetings</a>
        <a href="faq_list.php">📜FAQ List</a>
        <a href="manage_students.php">🤵Students</a>
        <a href="manage_counselors.php">👨‍🏫Counselors</a>
        <a href="profile.php">👥Profile Management</a>
      <?php endif; ?>
      <a href="logout.php">📤Logout</a>
    </nav>
  </div>

  <!-- ✅ Topbar -->
  <header class="topbar">
    <h2><?=htmlspecialchars($title)?></h2>
    <div>
      <button class="btn ghost" onclick="toggleTheme()">🌙 Theme</button>
      <a href="logout.php" class="btn primary">Logout</a>
    </div>
  </header>

  <!-- ✅ Main Content -->
  <main class="content">
    <?=$content?>
  </main>

  <!-- ✅ Footer -->
  <footer style="
    background:#0b1a4a;
    color:#fff;
    padding:100px;
    text-align:center;
    border-top:5px solid #0078d7;
    margin-top:40px;
    width:100%;
  ">
    <h1 style="margin:8px 0;font-size:25px;font-weight:600;">
      Developed by SHOWHARDO AL ISLAM | STUDENT: CSE | ID: 41230201153
    </h1>
    <h1 style="margin:8px 0;font-size:25px;font-weight:600;">
      Developed by SHIMANTO | STUDENT: CSE | ID: 41230201257
        </h1>
    <h1 style="margin:8px 0;font-size:25px;font-weight:600;">
      Developed by KHALED HASSIN | STUDENT: CSE | ID: 412302012
    </h1>
    <p style="margin:6px 0;font-size:14px;">
      <a href="https://www.facebook.com/showhardo123" target="_blank" style="color:#00e0b5;text-decoration:none;margin:0 6px;">Facebook</a> |
      <a href="https://youtube.com" target="_blank" style="color:#00e0b5;text-decoration:none;margin:0 6px;">YouTube</a> |
      <a href="https://nub.ac.bd" target="_blank" style="color:#00e0b5;text-decoration:none;margin:0 6px;">Website</a>
    </p>
    <p style="margin:6px 0;font-size:14px;">Helpline: +8801888579066</p>
  </footer>

  <!-- ✅ Theme Toggle Script -->
  <script>
    function toggleTheme(){
      document.body.classList.toggle('dark');
      if(document.body.classList.contains('dark')){
        localStorage.setItem('theme','dark');
      } else {
        localStorage.setItem('theme','light');
      }
    }
    window.onload = function(){
      if(localStorage.getItem('theme')==='dark'){
        document.body.classList.add('dark');
      }
    };
  </script>
</body>
</html>
<?php } ?>
