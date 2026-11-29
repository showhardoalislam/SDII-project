<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('counselor');

$counselor_id = $_SESSION['user_id'];

// ✅ Counselor এর meetings লিস্ট
$stmt = $pdo->prepare("
  SELECT m.*, s.name AS student_name
  FROM meetings m
  JOIN users s ON m.student_id = s.id
  WHERE m.counselor_id = :cid
  ORDER BY m.requested_date DESC
");
$stmt->execute(['cid'=>$counselor_id]);
$meetings = $stmt->fetchAll();
ob_start();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>My Meetings</title>
<link rel="stylesheet" href="../css/styles.css"></head>
<body>
  <main class="container">
    <h1>My Meetings</h1>
    <table class="table">
      <tr><th>ID</th><th>Student</th><th>Subject</th><th>Date</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($meetings as $m): ?>
        <tr>
          <td><?=$m['id']?></td>
          <td><?=htmlspecialchars($m['student_name'])?></td>
          <td><?=htmlspecialchars($m['subject'])?></td>
          <td><?=$m['requested_date']?></td>
          <td><?=$m['status']?></td>
          <td>
            <?php if ($m['status']==='pending'): ?>
              <a href="approve_meeting.php?id=<?=$m['id']?>" class="btn small">Approve</a>
              <a href="reject_meeting.php?id=<?=$m['id']?>" class="btn small danger">Reject</a>
            <?php else: ?>
              <span class="badge"><?=$m['status']?></span>
            <?php endif; ?>
          </td>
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
renderLayout("Councilor Meeting", $content);