<?php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

// add inventory record
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(!empty($_POST['action']) && $_POST['action'] === 'add_item'){
    $pdo->prepare('INSERT INTO inventory (item, qty, cost, date, `type`) VALUES (?,?,?,?,?)')
        ->execute([$_POST['item'], $_POST['qty'] ?: 0, $_POST['cost'] ?: 0, $_POST['date'] ?: date('Y-m-d'), $_POST['type'] ?: 'in']);
    redirect('inventory.php');
  }
}

$items = $pdo->query('SELECT * FROM inventory ORDER BY id DESC')->fetchAll();
?>
<h2>المخزون</h2>

<div class="card">
  <h3>اضافة عنصر</h3>
  <form method="post">
    <input type="hidden" name="action" value="add_item">
    <label>الصنف<br><input name="item" required></label>
    <label>الكمية<br><input name="qty" type="number" required></label>
    <label>التكلفة للوحدة<br><input name="cost" type="number" step="0.01"></label>
    <label>التاريخ<br><input name="date" type="date" value="<?= date('Y-m-d') ?>"></label>
    <label>النوع<br>
      <select name="type">
        <option value="in">وارد</option>
        <option value="out">منصرف</option>
      </select>
    </label>
    <button type="submit">حفظ</button>
  </form>
</div>

<div class="card">
  <h3>سجل المخزون</h3>
  <table class="table">
    <thead><tr><th>الصنف</th><th>الكمية</th><th>التكلفة</th><th>النوع</th><th>التاريخ</th></tr></thead>
    <tbody>
      <?php foreach($items as $i): ?>
        <tr>
          <td><?= h($i['item']) ?></td>
          <td><?= h($i['qty']) ?></td>
          <td><?= fmtMoney($i['cost']) ?></td>
          <td><?= h($i['type']) ?></td>
          <td><?= h($i['date']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
