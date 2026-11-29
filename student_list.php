<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('counselor');

$search = trim($_GET['search'] ?? '');
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE role='student' AND (name LIKE :s OR student_id LIKE :s OR department LIKE :s)");
    $stmt->execute(['s' => "%$search%"]);
    $students = $stmt->fetchAll();
} else {
    $students = $pdo->query("SELECT * FROM users WHERE role='student' ORDER BY created_at DESC")->fetchAll();
}

// ✅ Content তৈরি করো
ob_start();
?>
  <h1>Student List</h1>
  <form method="get">
    <input type="text" name="search" placeholder="Search by name, ID, department" value="<?=htmlspecialchars($search)?>">
    <button class="btn small">Search</button>
  </form>
  <table class="table">
    <tr><th>ID</th><th>Name</th><th>Department</th><th>Email</th></tr>
    <?php foreach ($students as $s): ?>
      <tr>
        <td><?=htmlspecialchars($s['student_id'])?></td>
        <td><?=htmlspecialchars($s['name'])?></td>
        <td><?=htmlspecialchars($s['department'])?></td>
        <td><?=htmlspecialchars($s['email'])?></td>
      </tr>
    <?php endforeach; ?>
  </table>

  <!-- ✅ Back to Dashboard link -->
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
renderLayout("Student List", $content);
