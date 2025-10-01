<?php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

// handle attendance record add
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(!empty($_POST['action']) && $_POST['action'] === 'add_attendance'){
    $stmt = $pdo->prepare('INSERT INTO attendance (student_id, `date`, status, subject, note) VALUES (?,?,?,?,?)');
    $stmt->execute([
      $_POST['student_id'] ?: null,
      $_POST['date'] ?: date('Y-m-d'),
      $_POST['status'] ?: 'absent',
      $_POST['subject'] ?: null,
      $_POST['note'] ?: null
    ]);
    redirect('attendance.php');
  }
}

$students = $pdo->query('SELECT id,name FROM students ORDER BY name')->fetchAll();
$date = $_GET['date'] ?? date('Y-m-d');
$records = $pdo->prepare('SELECT a.*, s.name FROM attendance a JOIN students s ON a.student_id = s.id WHERE a.date = ? ORDER BY s.name');
$records->execute([$date]);
$records = $records->fetchAll();
?>
<h2>الحضور</h2>

<div class="card">
  <h3>سجل الحضور ليوم: <?= h($date) ?></h3>
  <form method="get" style="display:inline-block;margin-bottom:10px">
    <input type="date" name="date" value="<?= h($date) ?>">
    <button type="submit">عرض</button>
  </form>

  <table class="table">
    <thead><tr><th>الاسم</th><th>الحالة</th><th>المادة</th><th>ملاحظة</th><th>تاريخ</th></tr></thead>
    <tbody>
      <?php foreach($records as $r): ?>
        <tr>
          <td><?= h($r['name']) ?></td>
          <td><?= h($r['status']) ?></td>
          <td><?= h($r['subject']) ?></td>
          <td><?= h($r['note']) ?></td>
          <td><?= h($r['date']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="card">
  <h3>اضافة حضور / غياب</h3>
  <form method="post">
    <input type="hidden" name="action" value="add_attendance">
    <label>الطالب<br>
      <select name="student_id" required>
        <option value="">-- اختر طالب --</option>
        <?php foreach($students as $s): ?>
          <option value="<?= $s['id'] ?>"><?= h($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>التاريخ<br><input type="date" name="date" value="<?= date('Y-m-d') ?>"></label>
    <label>الحالة<br>
      <select name="status">
        <option value="present">حاضر</option>
        <option value="absent">غائب</option>
        <option value="late">متأخر</option>
      </select>
    </label>
    <label>المادة (اختياري)<br><input name="subject"></label>
    <label>ملاحظة<br><input name="note"></label>
    <button type="submit">حفظ</button>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
