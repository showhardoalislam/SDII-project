<?php
require 'auth_check.php';
require 'db.php';


$id = intval($_GET['id'] ?? 0);
if (!$id) { echo "Invalid id"; exit; }

$stmt = $pdo->prepare("
  SELECT q.*, st.name as student_name, c.name as counselor_name
  FROM queries q
  JOIN users st ON q.student_id = st.id
  LEFT JOIN users c ON q.assigned_counselor_user_id = c.id
  WHERE q.id = :id LIMIT 1
");
$stmt->execute(['id'=>$id]);
$q = $stmt->fetch();
if (!$q) { echo "Not found"; exit; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>View Query</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <main class="container">
    <a href="javascript:history.back()" class="btn ghost">Back</a>

    <!-- ✅ Success message -->
    <?php if (!empty($_SESSION['success'])): ?>
      <div class="alert success">
        <?=htmlspecialchars($_SESSION['success']); unset($_SESSION['success']);?>
      </div>
    <?php endif; ?>

    <h1><?=htmlspecialchars($q['title'])?> 
      <span class="tag"><?=htmlspecialchars($q['status'])?></span>
    </h1>
    <p><?=nl2br(htmlspecialchars($q['message']))?></p>
    <p><strong>Student:</strong> <?=htmlspecialchars($q['student_name'])?> 
       | <strong>Submitted:</strong> <?=$q['created_at']?></p>

    <section>
      <h2>Response</h2>
      <?php if (empty($q['response_message'])): ?>
        <p class="muted">No response yet.</p>
      <?php else: ?>
        <div class="response">
          <div class="meta"><?=htmlspecialchars($q['counselor_name'] ?? 'Counselor')?> — <?=$q['updated_at']?></div>
          <p><?=nl2br(htmlspecialchars($q['response_message']))?></p>
        </div>
      <?php endif; ?>
    </section>

    <!-- ✅ Counselor/Admin respond option -->
    <?php if (in_array($_SESSION['role'], ['counselor','admin'])): ?>
      <a href="respond_query.php?id=<?=$q['id']?>" class="btn primary">Respond</a>
    <?php endif; ?>

    <!-- ✅ Student edit option (pending হলে) -->
    <?php if ($_SESSION['role'] === 'student' && $q['status'] === 'pending'): ?>
      <a href="edit_query.php?id=<?=$q['id']?>" class="btn">Edit</a>
    <?php endif; ?>
  </main>
</body>
</html>
