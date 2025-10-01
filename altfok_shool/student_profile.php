<?php
// student_profile.php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$studentStmt = $pdo->prepare("SELECT s.*, c.name as class_name FROM students s LEFT JOIN classes c ON s.class_id=c.id WHERE s.id=?");
$studentStmt->execute([$id]);
$s = $studentStmt->fetch();

if(!$s){
  echo "<div class='card'><p>الطالب غير موجود.</p></div>";
  include 'includes/footer.php';
  exit;
}

// حساب مالي
$paidStmt = $pdo->prepare("SELECT IFNULL(SUM(amount),0) as total_paid FROM payments WHERE student_id=?");
$paidStmt->execute([$id]);
$total_paid = $paidStmt->fetchColumn() ?: 0;
$remaining = $s['annual_fee'] - $total_paid;

// الحضور
$attStmt = $pdo->prepare("SELECT * FROM attendance WHERE student_id=? ORDER BY date DESC");
$attStmt->execute([$id]);
$attendance = $attStmt->fetchAll();

// دفعات
$payments = $pdo->prepare("SELECT * FROM payments WHERE student_id=? ORDER BY date DESC");
$payments->execute([$id]);
$payments = $payments->fetchAll();
?>
<h2>بطاقة الطالب: <?= h($s['name']) ?></h2>

<div class="card">
  <div style="display:flex;gap:12px;align-items:center">
    <?php if($s['photo']): ?>
      <img src="assets/uploads/<?= h($s['photo']) ?>" class="thumb" style="width:120px;height:120px;object-fit:cover">
    <?php endif; ?>
    <div>
      <p><strong>الاسم:</strong> <?= h($s['name']) ?></p>
      <p><strong>الصف:</strong> <?= h($s['class_name']) ?> - <?= h($s['section']) ?></p>
      <p><strong>السنة:</strong> <?= h($s['year']) ?></p>
      <p><strong>الهاتف:</strong> <?= h($s['phone']) ?></p>
      <p><strong>ولي الأمر:</strong> <?= h($s['parent_name']) ?> (<?= h($s['parent_phone']) ?>)</p>
    </div>
  </div>

  <div style="margin-top:12px">
    <button onclick="window.open('student_profile_print.php?id=<?= $s['id'] ?>','printwin')">فتح صفحة الطباعة (حفظ كـ PDF)</button>
    <a href="reports.php?export=students" class="button">تصدير CSV كامل الطلاب</a>
  </div>
</div>

<div class="card">
  <h3>الوضع المالي</h3>
  <p>إجمالي الرسوم: <?= fmtMoney($s['annual_fee']) ?> ج</p>
  <p>المدفوع: <?= fmtMoney($total_paid) ?> ج</p>
  <p>المتبقي: <?= fmtMoney($remaining) ?> ج</p>

  <h4>سجل الدفعات</h4>
  <table class="table">
    <thead><tr><th>التاريخ</th><th>المبلغ</th><th>ملاحظة</th></tr></thead>
    <tbody>
      <?php foreach($payments as $p): ?>
        <tr>
          <td><?= h($p['date']) ?></td>
          <td><?= fmtMoney($p['amount']) ?></td>
          <td><?= h($p['note']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="card">
  <h3>سجل الحضور</h3>
  <table class="table">
    <thead><tr><th>التاريخ</th><th>الحالة</th><th>المادة</th><th>ملاحظة</th></tr></thead>
    <tbody>
      <?php foreach($attendance as $a): ?>
        <tr>
          <td><?= h($a['date']) ?></td>
          <td><?= h($a['status']) ?></td>
          <td><?= h($a['subject']) ?></td>
          <td><?= h($a['note']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
