<?php
require 'auth_check.php';
require 'db.php';
require_role('counselor');
session_start();

$id = intval($_GET['id'] ?? 0);
if (!$id) { die("Invalid meeting id"); }

$stmt = $pdo->prepare("
    UPDATE meetings 
    SET status='rejected', counselor_user_id=:cid, updated_at=NOW() 
    WHERE id=:id
");
$stmt->execute(['cid'=>$_SESSION['user_id'],'id'=>$id]);

$_SESSION['success'] = "Meeting rejected.";
header("Location: counselor_dashboard.php");
exit;
