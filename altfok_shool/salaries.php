<?php
// salaries.php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

// === دفع سلفة / راتب ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($_POST['action'] === 'add_advance') {
    $pdo->prepare("INSERT INTO advances (staff_id, amount, date, note) VALUES (?,?,?,?)")
        ->execute([
          $_POST['staff_id'],
          $_POST['amount'],
          $_POST['date'] ?? date('Y-m-d'),
          $_POST['note'] ?? ''
        ]);
    redirect('salaries.php');
  }
}

// === جلب الموظفين مع مجموع السلفيات ===
$staff = $pdo->query("
  SELECT s.id, s.name, s.salary,
         IFNULL(SUM(a.amount),0) as total_advance
  FROM staff s
  LEFT JOIN advances a ON a.staff_id = s.id
  GROUP BY s.id
")->fetchAll();
?>

<h2>الرواتب</h2>

<div class="card">
  <h3>صرف سلفة / دفعة لموظف</h3>
  <form method="post">
    <input type="hidden" name="action" value="add_advance">
    <label>الموظف
      <select name="staff_id" required>
        <option value="">-- اختر --</option>
        <?php foreach($staff as $st): ?>
          <option value="<?= $st['id'] ?>"><?= h($st['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>المبلغ<br><input type="number" step="0.01" name="amount" required></label>
    <label>التاريخ<br><input type="date" name="date" value="<?= date('Y-m-d') ?>"></label>
    <label>ملاحظة<br><input name="note"></label>
    <button type="submit">حفظ</button>
  </form>
</div>

<div class="card">
  <h3>كشف الرواتب</h3>
  <table class="table">
    <thead>
      <tr>
        <th>الموظف</th>
        <th>الراتب الشهري</th>
        <th>مجموع ما استلمه</th>
        <th>المتبقي</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($staff as $st): 
        $remaining = $st['salary'] - $st['total_advance'];
      ?>
        <tr>
          <td><?= h($st['name']) ?></td>
          <td><?= fmtMoney($st['salary']) ?> ج</td>
          <td><?= fmtMoney($st['total_advance']) ?> ج</td>
          <td><?= fmtMoney($remaining) ?> ج</td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
