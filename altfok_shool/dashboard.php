<?php
// dashboard.php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

// stats
$studentsCount = $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$totalPaid = $pdo->query('SELECT IFNULL(SUM(amount),0) FROM payments')->fetchColumn();
$totalDue = $pdo->query('SELECT IFNULL(SUM(annual_fee),0) FROM students')->fetchColumn();
$remaining = $totalDue - $totalPaid;
?>

<!-- Hero Banner -->
<div class="hero">
  <h2>مرحبًا بك في نظام إدارة المدارس المقدم من شركة ✨Edara</h2>
  <p>تابع كل شيء بسهولة: الطلاب، الصفوف، الأقساط، الحضور والمزيد</p>
  <!-- Lottie Animation -->
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
  <lottie-player 
      src="https://assets2.lottiefiles.com/packages/lf20_touohxv0.json"
      background="transparent"  
      speed="1"  
      style="width: 180px; height: 180px; margin: 20px auto;"  
      loop  
      autoplay>
  </lottie-player>
</div>

<!-- Stats Cards -->
<h2>لوحة التحكم</h2>
<div class="grid two">
  <div class="card">
    <h3>إجمالي الطلاب</h3>
    <div class="big"><?= h($studentsCount) ?></div>
  </div>
  <div class="card">
    <h3>إجمالي الرسوم المستحقة</h3>
    <div class="big"><?= fmtMoney($totalDue) ?> ج</div>
  </div>
  <div class="card">
    <h3>إجمالي المدفوع</h3>
    <div class="big"><?= fmtMoney($totalPaid) ?> ج</div>
  </div>
  <div class="card">
    <h3>المتبقي</h3>
    <div class="big"><?= fmtMoney($remaining) ?> ج</div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
