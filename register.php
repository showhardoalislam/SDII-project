<?php
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id   = trim($_POST['student_id'] ?? '');
    $counselor_id = trim($_POST['counselor_id'] ?? '');
    $student_dept = trim($_POST['student_department'] ?? '');
    $counselor_dept = trim($_POST['counselor_department'] ?? '');
    $name         = trim($_POST['name'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $password     = trim($_POST['password'] ?? '');
    $role         = $_POST['role'] ?? '';

    if (!$name || !$email || !$password || !$role) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: register.php");
        exit;
    }

    $hashed = password_hash($password, PASSWORD_BCRYPT);

    try {
        if ($role === 'student') {
            if ($student_id === '' || $student_dept === '') {
                $_SESSION['error'] = "Student ID and Department are required for students.";
                header("Location: register.php");
                exit;
            }

            $stmt = $pdo->prepare("
                INSERT INTO users (student_id, department, name, email, password, role, created_at) 
                VALUES (:sid, :dept, :name, :email, :pass, :role, NOW())
            ");
            $stmt->execute([
                'sid'   => $student_id,
                'dept'  => $student_dept,
                'name'  => $name,
                'email' => $email,
                'pass'  => $hashed,
                'role'  => $role
            ]);
        } elseif ($role === 'counselor') {
            if ($counselor_id === '' || $counselor_dept === '') {
                $_SESSION['error'] = "Counselor ID and Department are required for counselors.";
                header("Location: register.php");
                exit;
            }

            $stmt = $pdo->prepare("
                INSERT INTO users (counselor_id, department, name, email, password, role, created_at) 
                VALUES (:cid, :dept, :name, :email, :pass, :role, NOW())
            ");
            $stmt->execute([
                'cid'   => $counselor_id,
                'dept'  => $counselor_dept,
                'name'  => $name,
                'email' => $email,
                'pass'  => $hashed,
                'role'  => $role
            ]);
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO users (name, email, password, role, created_at) 
                VALUES (:name, :email, :pass, :role, NOW())
            ");
            $stmt->execute([
                'name'  => $name,
                'email' => $email,
                'pass'  => $hashed,
                'role'  => $role
            ]);
        }

        $_SESSION['success'] = "Registration successful. Please login.";
        header("Location: login.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "Registration failed: " . $e->getMessage();
        header("Location: register.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body class="centered">
  <form method="post" class="card form-card">
    <h2>Create Account</h2>

    <?php if (!empty($_SESSION['error'])): ?>
      <div class="alert error"><?=htmlspecialchars($_SESSION['error']); unset($_SESSION['error']);?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['success'])): ?>
      <div class="alert success"><?=htmlspecialchars($_SESSION['success']); unset($_SESSION['success']);?></div>
    <?php endif; ?>

    <label>Role
      <select name="role" id="role" onchange="toggleFields()" required>
        <option value="student">Student</option>
        <option value="counselor">Counselor</option>
        <option value="admin">Admin</option>
      </select>
    </label>

    <div id="studentFields">
      <label>Student ID
        <input type="text" name="student_id">
      </label>
      <label>Department
        <input type="text" name="student_department">
      </label>
    </div>

    <div id="counselorFields">
      <label>Counselor ID
        <input type="text" name="counselor_id">
      </label>
      <label>Department
        <input type="text" name="counselor_department">
      </label>
    </div>

    <label>Name
      <input type="text" name="name" required>
    </label>
    <label>Email
      <input type="email" name="email" required>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>

    <button class="btn primary" type="submit">Register</button>
    <a class="btn ghost" href="login.php">Already have an account? Login</a>
  </form>

  <script>
    function toggleFields() {
      const role = document.getElementById('role').value;
      document.getElementById('studentFields').style.display   = (role === 'student') ? 'block' : 'none';
      document.getElementById('counselorFields').style.display = (role === 'counselor') ? 'block' : 'none';
    }
    toggleFields();
  </script>
</body>
</html>
