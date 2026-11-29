<?php
require 'auth_check.php';
require 'db.php';

// শুধু admin বা counselor allow করো
if (!in_array($_SESSION['role'], ['admin','counselor'])) {
    die("Access denied");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question']);
    $answer   = trim($_POST['answer']);

    if ($question && $answer) {
        $stmt = $pdo->prepare("INSERT INTO faqs (question, answer, created_by) VALUES (:q, :a, :uid)");
        $stmt->execute(['q'=>$question, 'a'=>$answer, 'uid'=>$_SESSION['user_id']]);
        $_SESSION['success'] = "FAQ added successfully.";
        header("Location: faq_list.php");
        exit;
    } else {
        $_SESSION['error'] = "Both question and answer are required.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add FAQ</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="centered">
  <form method="post" class="card form-card">
    <h2>Add FAQ</h2>

    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert danger">
        <?=htmlspecialchars($_SESSION['error']); unset($_SESSION['error']);?>
      </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
      <div class="alert success">
        <?=htmlspecialchars($_SESSION['success']); unset($_SESSION['success']);?>
      </div>
    <?php endif; ?>

    <label>Question
      <textarea name="question" rows="4" required></textarea>
    </label>

    <label>Answer
      <textarea name="answer" rows="6" required></textarea>
    </label>

    <button type="submit" class="btn primary">Add FAQ</button>
    <a href="faq_list.php" class="btn ghost">Back to FAQ List</a>

    <!-- ✅ Back to Dashboard link -->
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="admin_dashboard.php" class="btn">Back to Dashboard</a>
    <?php elseif ($_SESSION['role'] === 'counselor'): ?>
      <a href="counselor_dashboard.php" class="btn">Back to Dashboard</a>
    <?php endif; ?>
  </form>
</body>
</html>
