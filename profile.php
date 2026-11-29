<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';

$id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=:id");
$stmt->execute(['id'=>$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name']);
  $phone = trim($_POST['phone']);

  // ✅ Picture upload logic
  if (!empty($_FILES['picture']['name'])) {
      $target = "../uploads/" . basename($_FILES['picture']['name']);
      if (move_uploaded_file($_FILES['picture']['tmp_name'], $target)) {
          $update = $pdo->prepare("UPDATE users SET name=:n, phone=:p, picture=:pic WHERE id=:id");
          $update->execute(['n'=>$name,'p'=>$phone,'pic'=>$target,'id'=>$id]);
      }
  } else {
      $update = $pdo->prepare("UPDATE users SET name=:n, phone=:p WHERE id=:id");
      $update->execute(['n'=>$name,'p'=>$phone,'id'=>$id]);
  }

  $_SESSION['success']="Profile updated successfully.";
  header("Location: profile.php");
  exit;
}

// ✅ Content তৈরি করো
ob_start();
?>
  <h2>Edit Profile</h2>
  <?php if (!empty($_SESSION['success'])): ?>
    <div class="alert success"><?=htmlspecialchars($_SESSION['success'])?></div>
    <?php unset($_SESSION['success']); ?>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="card form-card">
    <label>Name
      <input type="text" name="name" value="<?=htmlspecialchars($user['name'] ?? '')?>">
    </label>
    <label>Phone
      <input type="text" name="phone" value="<?=htmlspecialchars($user['phone'] ?? '')?>">
    </label>
    <label>Picture
      <input type="file" name="picture">
    </label>
    <?php if (!empty($user['picture'])): ?>
      <img src="<?=htmlspecialchars($user['picture'])?>" alt="Profile Picture" style="max-width:100px;margin-top:10px;">
    <?php endif; ?>
    <button type="submit">Update</button>
  </form>

  <main>
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="admin_dashboard.php" class="btn">Back to Dashboard</a>
    <?php elseif ($_SESSION['role'] === 'counselor'): ?>
      <a href="counselor_dashboard.php" class="btn">Back to Dashboard</a>
    <?php elseif ($_SESSION['role'] === 'student'): ?>
      <a href="student_dashboard.php" class="btn">Back to Dashboard</a>
    <?php endif; ?>
  </main>
<?php
$content = ob_get_clean();
renderLayout("Manage Profile", $content);
