<?php
require 'auth_check.php';
require 'db.php';
require_role('admin');
session_start();

$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=:id");
    $stmt->execute(['id'=>$id]);
    $_SESSION['success'] = "User deleted successfully.";
}
header("Location: manage_users.php");
exit;
