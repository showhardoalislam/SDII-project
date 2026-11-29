<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('student');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $student_user_id = $_SESSION['user_id'];

    if (!$title || !$message) {
        $_SESSION['error'] = "Title and message required.";
        header('Location: submit_query.php');
        exit;
    }

    // ✅ Step 1: FAQ check
    $stmt = $pdo->prepare("SELECT * FROM faqs WHERE question LIKE :q LIMIT 1");
    $stmt->execute(['q' => '%'.$message.'%']);
    $faq = $stmt->fetch();

    if ($faq) {
        // যদি FAQ মিলে যায় → student কে সরাসরি উত্তর দেখাও
        $_SESSION['success'] = "Matched FAQ Answer: ".$faq['answer'];
        header('Location: student_dashboard.php');
        exit;
    } else {
        // ✅ Step 2: Query insert (FAQ না মিললে)
        $stmt = $pdo->prepare("
            INSERT INTO queries (student_id, title, message, status, created_at) 
            VALUES (:sid, :title, :message, 'pending', NOW())
        ");
        $stmt->execute([
            'sid' => $student_user_id,
            'title' => $title,
            'message' => $message
        ]);

        $_SESSION['success'] = "Query submitted successfully.";
        header('Location: student_dashboard.php');
        exit;
    }
}
ob_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Submit Query</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="centered">
  <form method="post" class="card form-card">
    <h2>Submit a Query</h2>
    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert error">
        <?=htmlspecialchars($_SESSION['error']); unset($_SESSION['error']);?>
      </div>
    <?php endif; ?>
    <label>Title
      <input type="text" name="title" required>
    </label>
    <label>Message
      <textarea name="message" rows="6" required></textarea>
    </label>
    <button class="btn primary" type="submit">Submit</button>
    <a class="btn ghost" href="student_dashboard.php">Back</a>
  </form>
</body>
</html>

<?php
$content = ob_get_clean();

// ✅ Render Layout (sidebar + topbar + footer আসবে)
renderLayout("Submit Queries", $content);