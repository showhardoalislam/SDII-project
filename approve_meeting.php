<?php
require 'auth_check.php';
require 'db.php';
require_role('counselor');

$meeting_id = intval($_GET['id'] ?? 0);
if (!$meeting_id) { echo "Invalid meeting id"; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        UPDATE meetings 
        SET counselor_id = :cid, status = :status
        WHERE id = :mid
    ");

    // ✅ এখানে execute বসবে
    $stmt->execute([
        'cid'    => $_SESSION['user_id'],   // logged in counselor এর id
        'status' => 'approved',             // অথবা 'rejected' যদি reject করতে চাও
        'mid'    => $meeting_id
    ]);

    $_SESSION['success'] = "Meeting approved successfully.";
    header("Location: counselor_dashboard.php");
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Approve Meeting</title>
<link rel="stylesheet" href="../css/styles.css"></head>
<body class="centered">
  <form method="post" class="card form-card">
    <h2>Approve Meeting</h2>
    <p>Are you sure you want to approve this meeting?</p>
    <button class="btn primary" type="submit">Approve</button>
    <a class="btn ghost" href="counselor_dashboard.php">Cancel</a>
  </form>
</body>
</html>
