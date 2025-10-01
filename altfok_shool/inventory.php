<?php
// inventory.php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

// إضافة أو حذف صنف من المخزون
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!empty($_POST['action']) && $_POST['action'] === 'add_item') {
    $stmt = $pdo->prepare("INSERT INTO inventory (item, qty, cost, date, type) VALUES (?,?,?,?,?)");
    $stmt->execute([
      $_POST['item'] ?? '',
      $_POST['qty'] ?? 0,
      $_POST['cost'] ?? 0,
      $_POST['date'] ?? date('Y-m-d'),
      $_POST['type'] ?? 'in'
    ]);
    redirect('inventory.php');
  }

  if (!empty($_POST['action']) && $_POST['action'] === 'delete_item') {
    $pdo->prepare("DELETE FROM inventory WHERE id=?")->execute([$_POST['id']]);
    redirect('inventory.php');
  }
}

// جلب المخزون
$items = $pdo->query("SELECT * FROM inventory ORDER BY date DESC, id DESC")->fetchAll();
?>
<h2>إدارة المخزون</h2>

<div class="card">
  <h3>إضافة حركة مخزون</h3>
  <form method="post">
    <input type="hidden" name="action" value="add_item">
    <label>اسم الصنف<br><input type="text" name="item" required></label>
    <label>الكمية<br><input type="number" name="qty" required></label>
    <label>التكلفة الإجمالية<br><input type="number" step="0.01" name="cost"></label>
    <label>التاريخ<br><input type="date" name="date" value="<?= date('Y-m-d') ?>"></label>
    <label>النوع<br>
      <select name="type">
        <option value="in">إدخال</option>
        <option value="out">إخراج</option>
      </select>
    </label>
    <button type="submit">حفظ</button>
  </form>
</div>

<div class="card">
  <h3>سجل المخزون</h3>
  <table class="table">
    <thead>
      <tr>
        <th>التاريخ</th>
        <th>الصنف</th>
        <th>الكمية</th>
        <th>التكلفة</th>
        <th>النوع</th>
        <th>إجراء</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($items as $i): ?>
        <tr>
          <td><?= h($i['date']) ?></td>
          <td><?= h($i['item']) ?></td>
          <td><?= h($i['qty']) ?></td>
          <td><?= fmtMoney($i['cost']) ?></td>
          <td><?= $i['type'] === 'in' ? 'إدخال' : 'إخراج' ?></td>
          <td>
            <form method="post" style="display:inline">
              <input type="hidden" name="action" value="delete_item">
              <input type="hidden" name="id" value="<?= $i['id'] ?>">
              <button type="submit" onclick="return confirm('حذف الحركة؟')">حذف</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
