<?php
require 'auth_check.php';
require 'db.php';
session_start();

if (!in_array($_SESSION['role'], ['admin','counselor'])) {
    die("Access denied");
}

$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("
        DELETE FROM faqs WHERE id = :id
    ");
    $stmt->execute(['id'=>$id]);

    $_SESSION['success'] = "FAQ deleted successfully.";
} else {
    $_SESSION['error'] = "Invalid FAQ ID.";
}

header("Location: faq_list.php");
exit;
