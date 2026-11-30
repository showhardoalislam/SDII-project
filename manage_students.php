<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('admin');

$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM users WHERE role='student'";
$params = [];

if ($search) {
    $sql .= " AND name LIKE :search";
    $params['search'] = "%$search%";
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

ob_start();
?>
<!doctype html>
<html>
<head><meta charset="utf-8">
<title>Manage Students</title>
<link rel="stylesheet" href="css/styles.css"></head>
<body>
  <main class="container">
    <h1>Manage Students</h1>

    <!-- ✅ Search Form -->
    <form method="get" class="search-form">
      <input type="text" name="search" placeholder="Search by ID or Name" value="<?=htmlspecialchars($search)?>">
      <button type="submit" class="btn">Search</button>
    </form>

    <table class="table">
      <tr><th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($students as $s): ?>
        <tr>
          <td><?=htmlspecialchars($s['student_id'] ?? '-')?></td>
          <td><?=htmlspecialchars($s['name'])?></td>
          <td><?=htmlspecialchars($s['email'])?></td>
          <td><?=htmlspecialchars($s['status'] ?? 'pending')?></td>
          <td>
            <?php if (($s['status'] ?? 'pending') !== 'approved'): ?>
              <a href="approve_user.php?id=<?=$s['id']?>" class="btn small">Approve</a>
            <?php endif; ?>
            <a href="delete_user.php?id=<?=$s['id']?>" class="btn small danger"
               onclick="return confirm('Delete this student?');">Delete</a>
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
  </main>
</body>
</html>
<?php
$content = ob_get_clean();

// ✅ Render Layout (sidebar + topbar + footer আসবে)
renderLayout("Manage Students", $content);