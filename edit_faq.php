<?php
require 'auth_check.php';
require 'db.php';
session_start();

if (!in_array($_SESSION['role'], ['admin','counselor'])) {
    die("Access denied");
}

$id = intval($_GET['id'] ?? 0);
if (!$id) die("Invalid FAQ ID");

$stmt = $pdo->prepare("SELECT * FROM faqs WHERE id = :id");
$stmt->execute(['id'=>$id]);
$faq = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question'] ?? '');
    $answer   = trim($_POST['answer'] ?? '');

    if ($question && $answer) {
        $update = $pdo->prepare("
            UPDATE faqs 
            SET question = :q, answer = :a, updated_at = NOW() 
            WHERE id = :id
        ");
        $update->execute(['q'=>$question, 'a'=>$answer, 'id'=>$id]);

        $_SESSION['success'] = "FAQ updated successfully.";
        header("Location: faq_list.php");
        exit;
    } else {
        $_SESSION['error'] = "Both fields required.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit FAQ</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="centered">
  <form method="post" class="card form-card">
    <h2>Edit FAQ</h2>

    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert error">
        <?=htmlspecialchars($_SESSION['error']); unset($_SESSION['error']);?>
      </div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['success'])): ?>
      <div class="alert success">
        <?=htmlspecialchars($_SESSION['success']); unset($_SESSION['success']);?>
      </div>
    <?php endif; ?>

    <label>Question
      <textarea name="question" rows="3" required><?=htmlspecialchars($faq['question'])?></textarea>
    </label>
    <label>Answer
      <textarea name="answer" rows="6" required><?=htmlspecialchars($faq['answer'])?></textarea>
    </label>

    <button type="submit" class="btn primary">Update FAQ</button>
    <a href="faq_list.php" class="btn ghost">Cancel</a>
  </form>
</body>
</html>
