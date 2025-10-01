<?php
// classes.php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

// add / edit / delete
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(!empty($_POST['action']) && $_POST['action'] === 'add_class'){
    $stmt = $pdo->prepare('INSERT INTO classes (name, fee, sections) VALUES (?,?,?)');
    $stmt->execute([$_POST['name'], $_POST['fee'] ?: 0, $_POST['sections']]);
    redirect('classes.php');
  }

  if(!empty($_POST['action']) && $_POST['action'] === 'delete_class'){
    $pdo->prepare('DELETE FROM classes WHERE id=?')->execute([$_POST['id']]);
    redirect('classes.php');
  }
}

$classes = $pdo->query('SELECT * FROM classes ORDER BY id DESC')->fetchAll();
?>
<h2>إدارة الصفوف</h2>

<div class="card">
  <h3>إضافة صف جديد</h3>
  <form method="post">
    <input type="hidden" name="action" value="add_class">
    <label>اسم الصف<br><input name="name" required></label>
    <label>الرسوم السنوية<br><input name="fee" type="number" step="0.01" required></label>
    <label>الأقسام / الشُعب (مفصولة بفواصل)<br><input name="sections"></label>
    <button type="submit">إضافة</button>
  </form>
</div>

<div class="card">
  <h3>قائمة الصفوف</h3>
  <table class="table">
    <thead><tr><th>الاسم</th><th>الرسوم</th><th>الأقسام</th><th>الإجراءات</th></tr></thead>
    <tbody>
      <?php foreach($classes as $c): ?>
        <tr>
          <td><?= h($c['name']) ?></td>
          <td><?= fmtMoney($c['fee']) ?></td>
          <td><?= h($c['sections']) ?></td>
          <td>
            <form method="post" style="display:inline">
              <input type="hidden" name="action" value="delete_class">
              <input type="hidden" name="id" value="<?= $c['id'] ?>">
              <button type="submit" onclick="return confirm('حذف الصف؟')">حذف</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
