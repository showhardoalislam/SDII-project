
<?php
// auth_check.php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// ✅ এখানে role key সব জায়গায় একই রাখো (role)
function require_role($role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        http_response_code(403);
        echo "Access denied.";
        exit;
    }
}
