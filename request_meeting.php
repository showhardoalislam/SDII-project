<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('student');

$student_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $requested_date = trim($_POST['requested_date'] ?? '');

    if ($subject === '' || $requested_date === '') {
        $_SESSION['error'] = "Subject and date required.";
        header("Location: request_meeting.php");
        exit;
    }

    try {
        // ✅ INSERT query (subject column থাকতে হবে meetings টেবিলে)
        $stmt = $pdo->prepare("
            INSERT INTO meetings (student_id, subject, requested_date, status, created_at)
            VALUES (:sid, :subject, :date, 'pending', NOW())
        ");

        $stmt->execute([
            'sid'     => $student_id,
            'subject' => $subject,
            'date'    => $requested_date
        ]);

        $_SESSION['success'] = "Meeting request submitted successfully.";
        header("Location: student_dashboard.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header("Location: request_meeting.php");
        exit;
    }
}

ob_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Request Meeting</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="centered">
  <form method="post" class="card form-card">
    <h2>Request Meeting</h2>

    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert error"><?=htmlspecialchars($_SESSION['error']); unset($_SESSION['error']);?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['success'])): ?>
      <div class="alert success"><?=htmlspecialchars($_SESSION['success']); unset($_SESSION['success']);?></div>
    <?php endif; ?>

    <label>Subject 
      <input type="text" name="subject" required>
    </label>
    <label>Date & Time 
      <input type="datetime-local" name="requested_date" required>
    </label>

    <button class="btn primary" type="submit">Request</button>
    <a class="btn ghost" href="student_dashboard.php">Cancel</a>
  </form>
</body>
</html>
<?php
$content = ob_get_clean();
renderLayout("My Requests", $content);
