<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('admin');

$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM users WHERE role='counselor'";
$params = [];

if ($search) {
    $sql .= " AND name LIKE :search";
    $params['search'] = "%$search%";
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$counselors = $stmt->fetchAll();
ob_start();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Manage Counselors</title>
<link rel="stylesheet" href="css/styles.css"></head>
<body>
  <main class="container">
    <h1>Manage Counselors</h1>

    <!-- ✅ Search Form -->
    <form method="get" class="search-form">
      <input type="text" name="search" placeholder="Search by Name" value="<?=htmlspecialchars($search)?>">
      <button type="submit" class="btn">Search</button>
    </form>

    <table class="table">
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>Actions</th></tr>
  <?php foreach ($counselors as $c): ?>
    <tr>
      <!-- এখানে student_id এর জায়গায় counselor_id দিতে হবে -->
      <td><?=htmlspecialchars($c['counselor_id'] ?? '-')?></td>
      <td><?=htmlspecialchars($c['name'])?></td>
      <td><?=htmlspecialchars($c['email'])?></td>
      <td><?=htmlspecialchars($c['status'] ?? 'pending')?></td>
      <td>
        <?php if (($c['status'] ?? 'pending') !== 'approved'): ?>
          <a href="approve_user.php?id=<?=$c['id']?>" class="btn small">Approve</a>
        <?php endif; ?>
        <a href="delete_user.php?id=<?=$c['id']?>" class="btn small danger"
           onclick="return confirm('Delete this counselor?');">Delete</a>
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
</body>
</html>
<?php
$content = ob_get_clean();

// ✅ Render Layout (sidebar + topbar + footer আসবে)
renderLayout("Manage Counsilors", $content);