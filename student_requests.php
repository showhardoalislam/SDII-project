<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('student');

$student_id = $_SESSION['user_id'];

// ✅ Student এর Queries
$stmtQ = $pdo->prepare("
  SELECT q.*, c.name AS counselor_name
  FROM queries q
  LEFT JOIN users c ON q.assigned_counselor_user_id = c.id
  WHERE q.student_id = :sid
  ORDER BY q.created_at DESC
");
$stmtQ->execute(['sid' => $student_id]);
$queries = $stmtQ->fetchAll();

// ✅ Student এর Meeting Requests
$stmtM = $pdo->prepare("
  SELECT m.*, c.name AS counselor_name
  FROM meetings m
  LEFT JOIN users c ON m.counselor_id = c.id
  WHERE m.student_id = :sid
  ORDER BY m.requested_date DESC
");
$stmtM->execute(['sid' => $student_id]);
$meetings = $stmtM->fetchAll();
ob_start();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>My Requests</title>
<link rel="stylesheet" href="css/styles.css"></head>
<body>
  <main class="container">
    

    <h1>My Meeting Requests</h1>
    <table class="table">
      <tr><th>ID</th><th>Subject</th><th>Date</th><th>Status</th><th>Counselor</th></tr>
      <?php foreach ($meetings as $m): ?>
        <tr>
          <td><?=$m['id']?></td>
          <td><?=htmlspecialchars($m['subject'])?></td>
          <td><?=$m['requested_date']?></td>
          <td><?=$m['status']?></td>
          <td><?=htmlspecialchars($m['counselor_name'] ?? 'Not Assigned')?></td>
        </tr>
      <?php endforeach; ?>
    </table>

    <a href="student_dashboard.php" class="btn">Back to Dashboard</a>
  </main>
</body>
</html>


<?php
$content = ob_get_clean();

// ✅ Render Layout (sidebar + topbar + footer আসবে)
renderLayout("Student Resquests", $content);