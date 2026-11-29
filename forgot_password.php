<?php
require 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email        = trim($_POST['email'] ?? '');
    $new_password = (string)($_POST['new_password'] ?? '');
    $confirm_pass = (string)($_POST['confirm_password'] ?? '');

    if ($email === '' || $new_password === '' || $confirm_pass === '') {
        $_SESSION['error'] = "All fields are required.";
        header("Location: forgot_password.php");
        exit;
    }

    if ($new_password !== $confirm_pass) {
        $_SESSION['error'] = "New password and confirm password do not match.";
        header("Location: forgot_password.php");
        exit;
    }

    if (strlen($new_password) < 4) {
        $_SESSION['error'] = "Password must be at least 4 characters.";
        header("Location: forgot_password.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION['error'] = "No account found with that email.";
        header("Location: forgot_password.php");
        exit;
    }

    $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
    $update = $pdo->prepare("UPDATE users SET password = :password WHERE id = :id");
    $update->execute([
        'password' => $hashedPassword,
        'id'       => $user['id']
    ]);

    $_SESSION['success'] = "Password updated successfully. You can now log in.";
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="centered">
  <form method="post" class="card form-card">
    <h2>Reset Password</h2>

    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert error">
        <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
      <div class="alert success">
        <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
      </div>
    <?php endif; ?>

    <label>Registered Email
      <input type="email" name="email" required>
    </label>

    <label>New Password
      <input type="password" name="new_password" required>
    </label>

    <label>Confirm New Password
      <input type="password" name="confirm_password" required>
    </label>

    <button type="submit" class="btn primary">Update Password</button>
    <a href="login.php" class="btn ghost">Back to Login</a>
  </form>
</body>
</html>