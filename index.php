<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>University Portal - Home</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    .hero {
      text-align: center;
      margin-bottom: 30px;
    }
    .hero img {
      max-width: 100%;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .map {
      margin: 20px 0;
      text-align: center;
    }
    .info, footer {
      max-width: 900px;
      margin: 20px auto;
      text-align: center;
    }
    footer {
      margin-top: 40px;
      padding: 20px;
      border-top: 1px solid #ddd;
    }
    footer .links a {
      margin: 0 8px;
      text-decoration: none;
      color: var(--accent);
    }
  </style>
</head>
<body>
  <!-- ✅ University Front Picture -->
  <div class="hero">
    <img src="https://nub.ac.bd/assets/images//package/2026/HEAD3.jpg" alt="University Front">
  </div>

  <!-- ✅ Registration / Login -->
  <div class="actions" style="text-align:center; margin:20px;">
    <a href="register.php" class="btn primary">Registration</a>
    <a href="login.php" class="btn">Login</a>
  </div>

  <!-- ✅ নির্দেশনামূলক তথ্য -->
  <section class="info">
    <h2>নির্দেশনামূলক তথ্য</h2>
    <p>এখানে শিক্ষার্থীদের জন্য গুরুত্বপূর্ণ নির্দেশনা থাকবে। যেমন: কিভাবে রেজিস্ট্রেশন করতে হবে, কিভাবে লগইন করতে হবে ইত্যাদি।</p>
  </section>

  <!-- ✅ নিচে তোমার picture/info + Head picture -->
  <section class="info">
    <div class="my-info">
      <img src="images/myphoto.jpg" alt="My Picture" style="width:120px; border-radius:50%;">
      <p>আমার নাম: SHOWHARDOC<br>Software Development Student</p>
    </div>
    <div class="head-info">
      <img src="images/head.jpg" alt="Head Picture" style="width:120px; border-radius:50%;">
      <p>Versity Head: Prof. XYZ</p>
    </div>
  </section>

  <!-- ✅ Footer -->
  <footer>
    <div class="links">
      <a href="https://facebook.com" target="_blank">Facebook</a> |
      <a href="https://youtube.com" target="_blank">YouTube</a> |
      <a href="https://university.com" target="_blank">Website</a>
    </div>
    <div class="helpline">Helpline: 017XXXXXXXX</div>
  </footer>
</body>
</html>
