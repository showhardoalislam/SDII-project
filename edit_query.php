<?php
require 'auth_check.php';
require 'db.php';
require_role('student');

$id = intval($_GET['id'] ?? 0);
if (!$id) { echo "Invalid id"; exit; }

// ✅ শুধু নিজের pending query edit করতে পারবে
$stmt = $pdo->prepare("
  SELECT * FROM queries 
  WHERE id = :id AND student_user_id = :sid AND status = 'pending'
");
$stmt->execute(['id'=>$id, 'sid'=>$_SESSION['user_id']]);
$q = $stmt->fetch();

if (!$q) { 
    echo "Query not found or not editable."; 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$title || !$message) {
        $_SESSION['error'] = "Title and message required.";
        header("Location: edit_query.php?id=$id");
        exit;
    }

    $update = $pdo->prepare("
      UPDATE queries 
      SET title = :title, message = :msg, updated_at = NOW() 
      WHERE id = :id
    ");
    $update->execute([
        'title'=>$title,
        'msg'=>$message,
        'id'=>$id
    ]);

    $_SESSION['success'] = "Query updated successfully.";
    header("Location: view_queries.php?id=$id");
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Query</title>
<link rel="stylesheet" href="../css/styles.css"></head>
<body class="centered">
  <form method="post" class="card form-card">
    <h2>Edit Query</h2>
    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert error">
        <?=htmlspecialchars($_SESSION['error']); unset($_SESSION['error']);?>
      </div>
    <?php endif; ?>
    <label>Title
      <input type="text" name="title" value="<?=htmlspecialchars($q['title'])?>" required>
    </label>
    <label>Message
      <textarea name="message" rows="6" required><?=htmlspecialchars($q['message'])?></textarea>
    </label>
    <button class="btn primary" type="submit">Update</button>
    <a class="btn ghost" href="view_queries.php?id=<?=$q['id']?>">Cancel</a>
  </form>
</body>
</html>
