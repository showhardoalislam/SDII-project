<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('student');

$student_user_id = $_SESSION['user_id'];

// ✅ Counts
$total_queries = $pdo->prepare("SELECT COUNT(*) FROM queries WHERE student_id=:sid");
$total_queries->execute(['sid'=>$student_user_id]);
$total_queries = $total_queries->fetchColumn();

$pending_queries = $pdo->prepare("SELECT COUNT(*) FROM queries WHERE student_id=:sid AND status='pending'");
$pending_queries->execute(['sid'=>$student_user_id]);
$pending_queries = $pending_queries->fetchColumn();

$meetings_count = $pdo->prepare("SELECT COUNT(*) FROM meetings WHERE student_id=:sid");
$meetings_count->execute(['sid'=>$student_user_id]);
$meetings_count = $meetings_count->fetchColumn();

// ✅ Queries Section
$stmt = $pdo->prepare("
  SELECT q.*, c.name as counselor_name
  FROM queries q
  LEFT JOIN users c ON q.assigned_counselor_user_id = c.id
  WHERE q.student_id = :sid
  ORDER BY q.created_at DESC
");
$stmt->execute(['sid'=>$student_user_id]);
$queries = $stmt->fetchAll();
$stmt = $pdo->query("SELECT front_picture FROM site_info LIMIT 1");
$site = $stmt->fetch();

// ✅ Content for layout
ob_start();
?>
  <h1>Welcome to Student Dashboard</h1>
<!-- ✅ Front Picture Section -->
<div class="front-picture">
  <img src="<?=htmlspecialchars($site['front_picture'] ?? 'https://nub.ac.bd/assets/images/package/2026/HEAD1.jpg')?>"
       alt="Website Front Picture"
       style="width:100%;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
       <link rel="stylesheet" href="css/styles.css">
</div>

  <!-- Count Cards -->
  <div class="cards">
    <div class="card">Total Queries: <?=$total_queries?></div>
    <div class="card">Pending Queries: <?=$pending_queries?></div>
    <div class="card">Meetings: <?=$meetings_count?></div>
  </div>

  <!-- Queries Section -->
  <h2>Your Queries</h2>
  <?php if (!$queries): ?>
    <p class="muted">You have not submitted any queries yet.</p>
  <?php else: ?>
    <div class="list">
      <?php foreach ($queries as $q): ?>
        <div class="list-item">
          <h3><?=htmlspecialchars($q['title'])?> 
            <span class="tag"><?=htmlspecialchars($q['status'])?></span>
          </h3>
          <p><?=htmlspecialchars(substr($q['message'],0,200))?></p>
          <small>Counselor: <?=htmlspecialchars($q['counselor_name'] ?? 'Not assigned')?></small>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <section class='info'>
      <h2>নির্দেশনামূলক তথ্য (Student)</h2>
      <p>1. নিজের Dashboard থেকে Queries ও Meeting Requests দেখতে হবে</p>
      <p>2. নতুন Query সাবমিট করার সুযোগ থাকবে</p>
      <p>3. Counselor এর সাথে Meeting Request করতে পারবে</p>
      <p>4. Assigned Counselor এর উত্তর ও পরামর্শ পড়তে হবে</p>
      <p>5. FAQ থেকে সাধারণ প্রশ্নের উত্তর খুঁজে নিতে হবে</p>
      <p>6. নিজের Profile update করতে পারবে (নাম, ফোন, ছবি)</p>
      <p>7. Queries এর Status (pending, in_progress, answered) মনিটর করতে হবে</p>
      <p>8. Meeting এর Status (pending, approved, rejected) দেখতে হবে</p>
      <p>9. Counselor বা Admin এর সাথে যোগাযোগের জন্য সঠিক তথ্য ব্যবহার করতে হবে</p>
      <p>10. সিস্টেমের নিয়ম মেনে চলতে হবে এবং অপ্রয়োজনীয় Query/Request করা যাবে না</p>
    </section>
     
  

<?php
$content = ob_get_clean();

// ✅ Render with layout (only once)
renderLayout("Student Dashboard", $content);
