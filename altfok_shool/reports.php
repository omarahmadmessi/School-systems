<?php
// reports.php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

// === إحصائيات عامة ===
$studentsCount = $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$totalPaid = $pdo->query('SELECT IFNULL(SUM(amount),0) FROM payments')->fetchColumn();
$totalDue = $pdo->query('SELECT IFNULL(SUM(annual_fee),0) FROM students')->fetchColumn();
$remaining = $totalDue - $totalPaid;

$staffCount = $pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn();
$inventoryItems = $pdo->query('SELECT COUNT(*) FROM inventory')->fetchColumn();
?>

<h2>التقارير</h2>

<div class="card">
  <h3>إحصائيات عامة</h3>
  <ul>
    <li>عدد الطلاب: <?= h($studentsCount) ?></li>
    <li>إجمالي الرسوم المستحقة: <?= fmtMoney($totalDue) ?> ج</li>
    <li>إجمالي المدفوع: <?= fmtMoney($totalPaid) ?> ج</li>
    <li>المتبقي: <?= fmtMoney($remaining) ?> ج</li>
    <li>عدد الموظفين: <?= h($staffCount) ?></li>
    <li>عدد عناصر المخزون: <?= h($inventoryItems) ?></li>
  </ul>
</div>

<div class="card">
  <h3>تصدير البيانات</h3>
  <form method="post" action="reports_export.php">
    <label>اختر نوع التقرير
      <select name="type">
        <option value="students">قائمة الطلاب</option>
        <option value="payments">المدفوعات</option>
        <option value="attendance">الحضور</option>
        <option value="staff">الموظفين</option>
      </select>
    </label>
    <label>الصيغة
      <select name="format">
        <option value="excel">Excel</option>
        <option value="pdf">PDF</option>
      </select>
    </label>
    <button type="submit">تصدير</button>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
