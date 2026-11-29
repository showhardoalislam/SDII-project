<?php
require 'auth_check.php';
require 'db.php';
require_role('admin');

$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("UPDATE users SET status='approved' WHERE id=:id");
    $stmt->execute(['id'=>$id]);
    $_SESSION['success'] = "User approved successfully.";
}
header("Location: manage_counselors.php");
exit;
