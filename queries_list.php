<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';   // ✅ layout.php include করতে হবে
require_role('admin');

// ✅ সব unanswered queries (status = pending)
$stmt = $pdo->query("
  SELECT q.*, s.name AS student_name
  FROM queries q
  JOIN users s ON q.student_id = s.id
  WHERE q.status = 'pending'
  ORDER BY q.created_at DESC
");
$queries = $stmt->fetchAll();

// ✅ Content তৈরি করো
ob_start();
?>
  <h1>All Unanswered Student Queries</h1>
  <table class="table">
    <tr>
      <th>ID</th><th>Student</th><th>Title</th><th>Message</th>
      <th>Date</th><th>Status</th><th>Actions</th>
    </tr>
    <?php foreach ($queries as $q): ?>
      <tr>
        <td><?=$q['id']?></td>
        <td><?=htmlspecialchars($q['student_name'])?></td>
        <td><?=htmlspecialchars($q['title'])?></td>
        <td><?=htmlspecialchars(substr($q['message'],0,100))?>...</td>
        <td><?=$q['created_at']?></td>
        <td><?=$q['status']?></td>
        <td>
          <a href="view_query.php?id=<?=$q['id']?>" class="btn small">View</a>
          <a href="assign_counselor.php?id=<?=$q['id']?>" class="btn small">Assign</a>
        </td>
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
<?php
$content = ob_get_clean();

// ✅ Render Layout (sidebar + topbar + footer আসবে)
renderLayout("Query list", $content);
