<?php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

// handle add payment
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(!empty($_POST['action']) && $_POST['action'] === 'add_payment'){
    $stmt = $pdo->prepare('INSERT INTO payments (student_id, amount, date, note) VALUES (?,?,?,?)');
    $stmt->execute([$_POST['student_id'], $_POST['amount'], $_POST['date'], $_POST['note']]);
    // update student's total_paid
    $pdo->prepare('UPDATE students SET total_paid = total_paid + ? WHERE id = ?')->execute([$_POST['amount'], $_POST['student_id']]);
    redirect('payments.php');
  }
}

$students = $pdo->query('SELECT id,name FROM students ORDER BY name')->fetchAll();
$payments = $pdo->query('SELECT p.*, s.name FROM payments p JOIN students s ON p.student_id = s.id ORDER BY p.id DESC')->fetchAll();
?>
<h2>الاقساط والمدفوعات</h2>

<div class="card">
  <h3>اضافة دفعة</h3>
  <form method="post">
    <input type="hidden" name="action" value="add_payment">
    <label>الطالب<br>
      <select name="student_id" required>
        <option value="">-- اختر --</option>
        <?php foreach($students as $s): ?>
          <option value="<?= $s['id'] ?>"><?= h($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>المبلغ<br><input name="amount" type="number" step="0.01" required></label>
    <label>التاريخ<br><input name="date" type="date" value="<?= date('Y-m-d') ?>"></label>
    <label>ملاحظة<br><input name="note"></label>
    <button type="submit">حفظ الدفعة</button>
  </form>
</div>

<div class="card">
  <h3>سجل المدفوعات</h3>
  <table class="table">
    <thead><tr><th>الطالب</th><th>المبلغ</th><th>التاريخ</th><th>ملاحظة</th></tr></thead>
    <tbody>
      <?php foreach($payments as $p): ?>
        <tr>
          <td><?= h($p['name']) ?></td>
          <td><?= fmtMoney($p['amount']) ?></td>
          <td><?= h($p['date']) ?></td>
          <td><?= h($p['note']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
