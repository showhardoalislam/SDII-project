<?php
require 'auth_check.php';
require 'db.php';
require 'layout.php';
require_role('admin');

// ✅ Front picture database থেকে আনো
$stmt = $pdo->query("SELECT front_picture FROM site_info LIMIT 1");
$site = $stmt->fetch();

// ✅ Counts
$total_queries     = $pdo->query("SELECT COUNT(*) FROM queries")->fetchColumn();
$pending_queries   = $pdo->query("SELECT COUNT(*) FROM queries WHERE status='pending'")->fetchColumn();
$approved_meetings = $pdo->query("SELECT COUNT(*) FROM meetings WHERE status='approved'")->fetchColumn();
$pending_meetings  = $pdo->query("SELECT COUNT(*) FROM meetings WHERE status='pending'")->fetchColumn();
$total_faqs        = $pdo->query("SELECT COUNT(*) FROM faqs")->fetchColumn();
$total_students    = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$total_counselors  = $pdo->query("SELECT COUNT(*) FROM users WHERE role='counselor'")->fetchColumn();

// ✅ Content তৈরি করো
ob_start();
?>
  <!-- ✅ Front Picture Section -->
  <div class="front-picture">
    <img src="<?=htmlspecialchars($site['front_picture'] ?? 'https://nub.ac.bd/assets/images/package/2026/HEAD1.jpg')?>"
         alt="Website Front Picture"
         style="width:100%;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
  </div>

  <!-- ✅ Dashboard Cards -->
  <div class='cards'>
    <div class='card'>Total Queries: <?=$total_queries?></div>
    <div class='card'>Pending Queries: <?=$pending_queries?></div>
    <div class='card'>Approved Meetings: <?=$approved_meetings?></div>
    <div class='card'>Pending Meetings: <?=$pending_meetings?></div>
    <div class='card'>FAQs: <?=$total_faqs?></div>
    <div class='card'>Students: <?=$total_students?></div>
    <div class='card'>Counselors: <?=$total_counselors?></div>
  </div>

  <!-- ✅ Info Section -->
  <section class='info'>
    <h2>নির্দেশনামূলক তথ্য (Admin)</h2>
    <p>1. Admin এর কাজ হলো পুরো সিস্টেম manage করা</p>
    <p>2. Queries handle করা</p>
    <p>3. Meetings approve/reject করা</p>
    <p>4. FAQ manage করা</p>
    <p>5. Users manage করা</p>
    <p>6. নিজের Profile update করা</p>
    <p>7. Dashboard এর সব তথ্য মনিটর করা</p>
    <p>8. Counselor assign/remove করার দায়িত্ব পালন করা</p>
    <p>9. Student এর সমস্যাগুলো দ্রুত সমাধান করা</p>
    <p>10. সিস্টেমের নিরাপত্তা নিশ্চিত করা</p>
    <p>11. নতুন module বা feature approve করা</p>
  </section>


<?php
$content = ob_get_clean();

// ✅ Render Layout (sidebar + topbar + footer আসবে)
renderLayout("Admin Dashboard", $content);
