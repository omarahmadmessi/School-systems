<?php
// student_profile_print.php
require 'includes/database.php';
require 'includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$studentStmt = $pdo->prepare("SELECT s.*, c.name as class_name FROM students s LEFT JOIN classes c ON s.class_id=c.id WHERE s.id=?");
$studentStmt->execute([$id]);
$s = $studentStmt->fetch();
if(!$s){ echo "الطالب غير موجود"; exit; }

$paidStmt = $pdo->prepare("SELECT IFNULL(SUM(amount),0) as total_paid FROM payments WHERE student_id=?");
$paidStmt->execute([$id]);
$total_paid = $paidStmt->fetchColumn() ?: 0;
$remaining = $s['annual_fee'] - $total_paid;

$attStmt = $pdo->prepare("SELECT * FROM attendance WHERE student_id=? ORDER BY date DESC");
$attStmt->execute([$id]);
$attendance = $attStmt->fetchAll();

$payments = $pdo->prepare("SELECT * FROM payments WHERE student_id=? ORDER BY date DESC");
$payments->execute([$id]);
$payments = $payments->fetchAll();

?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>بطاقة الطالب - <?= h($s['name']) ?></title>
  <style>
    body{font-family:Arial, "Noto Naskh Arabic",sans-serif;direction:rtl;text-align:right;padding:18px}
    .header{display:flex;gap:12px;align-items:center;margin-bottom:12px}
    .thumb{width:120px;height:120px;object-fit:cover;border:1px solid #ddd}
    table{width:100%;border-collapse:collapse;margin-top:8px}
    table th, table td{border:1px solid #ddd;padding:6px}
    h2,h3{margin:6px 0}
    @media print {
      button{display:none}
    }
  </style>
</head>
<body>
  <button onclick="window.print()">طباعة / حفظ كـ PDF</button>
  <h2>بطاقة الطالب</h2>
  <div class="header">
    <?php if($s['photo']): ?><img src="assets/uploads/<?= h($s['photo']) ?>" class="thumb"><?php endif; ?>
    <div>
      <div><strong>الاسم:</strong> <?= h($s['name']) ?></div>
      <div><strong>الصف:</strong> <?= h($s['class_name']) ?> - <?= h($s['section']) ?></div>
      <div><strong>السنة:</strong> <?= h($s['year']) ?></div>
      <div><strong>الهاتف:</strong> <?= h($s['phone']) ?></div>
      <div><strong>ولي الأمر:</strong> <?= h($s['parent_name']) ?> (<?= h($s['parent_phone']) ?>)</div>
    </div>
  </div>

  <h3>الوضع المالي</h3>
  <div>إجمالي الرسوم: <?= fmtMoney($s['annual_fee']) ?> ج</div>
  <div>المدفوع: <?= fmtMoney($total_paid) ?> ج</div>
  <div>المتبقي: <?= fmtMoney($remaining) ?> ج</div>

  <h3>سجل الدفعات</h3>
  <table>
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

  <h3>سجل الحضور</h3>
  <table>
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

</body>
</html>
