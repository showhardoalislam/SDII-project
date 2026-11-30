<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('counselor');

$counselor_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
  SELECT q.*, s.name AS student_name
  FROM queries q
  JOIN users s ON q.student_id = s.id
  WHERE q.assigned_counselor_user_id = :cid
  ORDER BY q.created_at DESC
");
$stmt->execute(['cid'=>$counselor_id]);
$queries = $stmt->fetchAll();
ob_start();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>My Queries</title>
<link rel="stylesheet" href="../css/styles.css"></head>
<body>
  <main class="container">
    <h1>My Assigned Queries</h1>
    <table class="table">
      <tr><th>ID</th><th>Student</th><th>Title</th><th>Message</th><th>Status</th><th>Date</th><th>Actions</th></tr>
      <?php foreach ($queries as $q): ?>
        <tr>
          <td><?=$q['id']?></td>
          <td><?=htmlspecialchars($q['student_name'])?></td>
          <td><?=htmlspecialchars($q['title'])?></td>
          <td><?=htmlspecialchars(substr($q['message'],0,100))?>...</td>
          <td><?=$q['status']?></td>
          <td><?=$q['created_at']?></td>
          <td><a href="view_query.php?id=<?=$q['id']?>" class="btn small">Open</a></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </main>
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
renderLayout("Counsilor Queries", $content);