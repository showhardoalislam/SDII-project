<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('admin');



$stmt = $pdo->query("
  SELECT m.*, s.name AS student_name, c.name AS counselor_name
  FROM meetings m
  JOIN users s ON m.student_id = s.id
  LEFT JOIN users c ON m.counselor_id = c.id
  ORDER BY m.requested_date DESC
");
$meetings = $stmt->fetchAll();
ob_start();
?>


<!doctype html>
<html>
<head><meta charset="utf-8"><title>Meetings List</title>
<link rel="stylesheet" href="css/styles.css"></head>
<body>
  <main class="container">
    <h1>All Meetings</h1>
    <table class="table">
      <tr>
        <th>ID</th><th>Student</th><th>Subject</th><th>Date</th><th>Status</th><th>Counselor</th>
      </tr>
      <?php foreach ($meetings as $m): ?>
        <tr>
          <td><?=$m['id']?></td>
          <td><?=htmlspecialchars($m['student_name'])?></td>
          <td><?=htmlspecialchars($m['subject'])?></td>
          <td><?=$m['requested_date']?></td>
          <td><?=$m['status']?></td>
          <td><?=htmlspecialchars($m['counselor_name'])?></td>
        </tr>
      <?php endforeach; ?>
    </table>
     <!-- ✅ Back to Dashboard link (role-based) -->
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="admin_dashboard.php" class="btn">Back to Dashboard</a>
    <?php elseif ($_SESSION['role'] === 'counselor'): ?>
      <a href="counselor_dashboard.php" class="btn">Back to Dashboard</a>
    <?php elseif ($_SESSION['role'] === 'student'): ?>
      <a href="student_dashboard.php" class="btn">Back to Dashboard</a>
    <?php endif; ?>
  </main>
</body>
</html>
<?php
$content = ob_get_clean();

// ✅ Render Layout (sidebar + topbar + footer আসবে)
renderLayout("Meaeting List", $content);