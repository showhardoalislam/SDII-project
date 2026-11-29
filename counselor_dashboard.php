<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('counselor');

$counselor_user_id = $_SESSION['user_id'];

// ✅ Counts
$total_queries     = $pdo->query("SELECT COUNT(*) FROM queries")->fetchColumn();
$pending_queries   = $pdo->query("SELECT COUNT(*) FROM queries WHERE status='pending'")->fetchColumn();
$pending_meetings  = $pdo->query("SELECT COUNT(*) FROM meetings WHERE status='pending'")->fetchColumn();
$total_faqs        = $pdo->query("SELECT COUNT(*) FROM faqs")->fetchColumn();
$total_students    = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();

// ✅ Pending meeting requests
$meetings = $pdo->query("
  SELECT m.*, s.name AS student_name 
  FROM meetings m 
  JOIN users s ON m.student_id = s.id 
  WHERE m.status = 'pending'
  ORDER BY m.requested_date ASC
")->fetchAll();
$stmt = $pdo->query("SELECT front_picture FROM site_info LIMIT 1");
$site = $stmt->fetch();

// ✅ Content তৈরি করো
ob_start();
?>
<!-- ✅ Front Picture Section -->
<div class="front-picture">
  <img src="<?=htmlspecialchars($site['front_picture'] ?? 'https://nub.ac.bd/assets/images/package/2026/HEAD1.jpg')?>"
       alt="Website Front Picture"
       style="width:100%;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
</div>

  <div class='cards'>
    <div class='card'>Total Queries: <?=$total_queries?></div>
    <div class='card'>Pending Queries: <?=$pending_queries?></div>
    <div class='card'>Pending Meetings: <?=$pending_meetings?></div>
    <div class='card'>Students: <?=$total_students?></div>
    <div class='card'>FAQs: <?=$total_faqs?></div>
  </div>

  <h2>Meeting Requests</h2>
  <?php foreach ($meetings as $m): ?>
    <div class='list-item'>
      <h3>Student: <?=htmlspecialchars($m['student_name'])?></h3>
      <p>Requested Date: <?=$m['requested_date']?></p>
      <a href='approve_meeting.php?id=<?=$m['id']?>' class='btn small'>Approve</a>
      <a href='reject_meeting.php?id=<?=$m['id']?>' class='btn small danger'>Reject</a>
    </div>
  <?php endforeach; ?>

  <section class='info'>
    <h2>নির্দেশনামূলক তথ্য (Counselor)</h2>
    <p>1. নিজের Dashboard থেকে Assigned Queries দেখতে হবে</p>
    <p>2. Student এর Queries এর উত্তর দেওয়া ও সমাধান করা</p>
    <p>3. Meeting Requests approve/reject করার দায়িত্ব পালন করা</p>
    <p>4. Student এর সাথে যোগাযোগ করে সঠিক পরামর্শ দেওয়া</p>
    <p>5. FAQ থেকে Student কে সাহায্য করা</p>
    <p>6. নিজের Profile update করতে পারবে (নাম, ফোন, ছবি)</p>
    <p>7. Queries এর Status update করতে হবে (in_progress, answered)</p>
    <p>8. Meeting এর Status update করতে হবে (approved, rejected)</p>
    <p>9. Admin এর সাথে সমন্বয় করে কাজ করতে হবে</p>
    <p>10. Student এর সমস্যাগুলো দ্রুত সমাধান করার চেষ্টা করতে হবে</p>
    <p>11. সিস্টেমের নিয়ম মেনে চলতে হবে এবং দায়িত্বশীলভাবে কাজ করতে হবে</p>
  </section>
 
<?php
$content = ob_get_clean();

// ✅ Render Layout
renderLayout("Counselor Dashboard", $content);
