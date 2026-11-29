<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('student');

$student_id = $_SESSION['user_id'];

// ✅ শুধু ওই student এর queries আনবে
$stmt = $pdo->prepare("
  SELECT q.*, c.name AS counselor_name
  FROM queries q
  LEFT JOIN users c ON q.assigned_counselor_user_id = c.id
  WHERE q.student_id = :sid
  ORDER BY q.created_at DESC
");
$stmt->execute(['sid' => $student_id]);
$queries = $stmt->fetchAll();
ob_start();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>My Queries</title>
<link rel="stylesheet" href="css/styles.css">
<body>
  <main class="container">
    <h1>My Queries</h1>
    <table class="table">
      <tr><th>ID</th><th>Title</th><th>Message</th><th>Status</th><th>Counselor</th><th>Date</th></tr>
      <?php foreach ($queries as $q): ?>
        <tr>
          <td><?=$q['id']?></td>
          <td><?=htmlspecialchars($q['title'])?></td>
          <td><?=htmlspecialchars(substr($q['message'],0,100))?>...</td>
          <td><?=$q['status']?></td>
          <td><?=htmlspecialchars($q['counselor_name'] ?? 'Not Assigned')?></td>
          <td><?=$q['created_at']?></td>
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
renderLayout("Student Queries", $content);