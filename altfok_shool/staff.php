<?php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

// add staff
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(!empty($_POST['action']) && $_POST['action'] === 'add_staff'){
    $pdo->prepare('INSERT INTO staff (name, phone, role, salary) VALUES (?,?,?,?)')
        ->execute([$_POST['name'], $_POST['phone'], $_POST['role'], $_POST['salary'] ?: 0]);
    redirect('staff.php');
  }
}

$staff = $pdo->query('SELECT * FROM staff ORDER BY id DESC')->fetchAll();
?>
<h2>الموظفين</h2>

<div class="card">
  <h3>اضافة موظف</h3>
  <form method="post">
    <input type="hidden" name="action" value="add_staff">
    <label>الاسم<br><input name="name" required></label>
    <label>الهاتف<br><input name="phone"></label>
    <label>المسمى الوظيفي<br><input name="role"></label>
    <label>الراتب<br><input name="salary" type="number" step="0.01"></label>
    <button type="submit">اضافة</button>
  </form>
</div>

<div class="card">
  <h3>قائمة الموظفين</h3>
  <table class="table">
    <thead><tr><th>الاسم</th><th>الهاتف</th><th>الوظيفة</th><th>الراتب</th></tr></thead>
    <tbody>
      <?php foreach($staff as $s): ?>
        <tr>
          <td><?= h($s['name']) ?></td>
          <td><?= h($s['phone']) ?></td>
          <td><?= h($s['role']) ?></td>
          <td><?= fmtMoney($s['salary']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
