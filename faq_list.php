<?php

require 'db.php';
require 'layout.php';


// সবার জন্য FAQ দেখানো যাবে
$faqs = $pdo->query("SELECT * FROM faqs ORDER BY created_at ASC")->fetchAll();
ob_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>FAQ List</title>
  <link rel="stylesheet" href="css/styles.css">
 <script>
  function toggleAnswer(id){
    const ans = document.getElementById('ans'+id);
    if (ans.style.display === "" || ans.style.display === "none") {
      ans.style.display = "block";
    } else {
      ans.style.display = "none";
    }
  }
</script>

</head>
<body>
  <header class="topbar">
    <h1>Frequently Asked Questions</h1>
    <nav>
      <a href="logout.php" class="btn ghost">Logout</a>
      <?php if (in_array($_SESSION['role'], ['admin','counselor'])): ?>
        <a href="add_faq.php" class="btn">➕ Add FAQ</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="container card">
    <?php if (!$faqs): ?>
      <p class="muted">No FAQs available yet.</p>
    <?php else: ?>
      <div class="list">
        <?php foreach ($faqs as $f): ?>
          <div class="list-item">
            <!-- ✅ Question click করলে answer toggle হবে -->
            <h3 onclick="toggleAnswer(<?=$f['id']?>)" style="cursor:pointer;">
              <?=htmlspecialchars($f['question'])?>
            </h3>
            <p id="ans<?=$f['id']?>" style="display:none;">
              <?=nl2br(htmlspecialchars($f['answer']))?>
            </p>

            <!-- ✅ Counselor/Admin edit/delete option -->
            <?php if (in_array($_SESSION['role'], ['admin','counselor'])): ?>
              <p>
                <a href="edit_faq.php?id=<?=$f['id']?>" class="btn small">Edit</a>
                <a href="delete_faq.php?id=<?=$f['id']?>" class="btn small danger"
                   onclick="return confirm('Are you sure you want to delete this FAQ?');">Delete</a>
              </p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- ✅ Back to Dashboard link (role-based) -->
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="admin_dashboard.php" class="btn">Back to Dashboard</a>
    <?php elseif ($_SESSION['role'] === 'counselor'): ?>
      <a href="counselor_dashboard.php" class="btn">Back to Dashboard</a>
    <?php elseif ($_SESSION['role'] === 'student'): ?>
      <a href="student_dashboard.php" class="btn">Back to Dashboard</a>
    <?php endif; ?>
  </main>
</body>
</html>
<?php
$content = ob_get_clean();

// ✅ Render Layout (sidebar + topbar + footer আসবে)
renderLayout("Unanswered Queries", $content);