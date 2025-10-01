<?php
// students.php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

// handle POST actions
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(!empty($_POST['action']) && $_POST['action'] === 'add_student'){
    $class_id = $_POST['class_id'] ?: null;
    $annual_fee = 0;
    if($class_id){
      $feeStmt = $pdo->prepare("SELECT fee FROM classes WHERE id=?");
      $feeStmt->execute([$class_id]);
      $annual_fee = $feeStmt->fetchColumn() ?: 0;
    }

    // ✅ تصحيح الـ INSERT
    $stmt = $pdo->prepare('INSERT INTO students 
      (name,phone,parent_name,parent_phone,parent_address,class_id,section,annual_fee,year,notes) 
      VALUES (?,?,?,?,?,?,?,?,?,?)');
    $stmt->execute([
      $_POST['name'] ?? '',
      $_POST['phone'] ?? '',
      $_POST['parent_name'] ?? '',
      $_POST['parent_phone'] ?? '',
      $_POST['parent_address'] ?? '',
      $class_id,
      $_POST['section'] ?? '',
      $annual_fee,
      $_POST['year'] ?? '',
      $_POST['notes'] ?? ''
    ]);
    redirect('students.php');
  }

  if(!empty($_POST['action']) && $_POST['action'] === 'upload_photo'){
    $id = (int)($_POST['student_id'] ?? 0);
    $file = upload_file('photo', __DIR__ . '/assets/uploads', 's'.$id);
    if($file){
      $pdo->prepare('UPDATE students SET photo=? WHERE id=?')->execute([$file, $id]);
    }
    redirect('students.php');
  }

  if(!empty($_POST['action']) && $_POST['action'] === 'delete_student'){
    $id = (int)($_POST['student_id'] ?? 0);
    $pdo->prepare('DELETE FROM students WHERE id=?')->execute([$id]);
    redirect('students.php');
  }
}

// fetch data
$classes = $pdo->query('SELECT * FROM classes ORDER BY name')->fetchAll();
$students = $pdo->query('SELECT s.*, c.name as class_name FROM students s LEFT JOIN classes c ON s.class_id=c.id ORDER BY s.id DESC')->fetchAll();
?>
<h2>الطلاب</h2>

<div class="card">
  <h3>إضافة طالب جديد</h3>
  <form method="post">
    <input type="hidden" name="action" value="add_student">
    <label>الاسم<br><input name="name" required></label>
    <label>الهاتف<br><input name="phone"></label>
    <label>ولي الأمر<br><input name="parent_name"></label>
    <label>هاتف ولي الأمر<br><input name="parent_phone"></label>
    <label>العنوان<br><input name="parent_address"></label>
    <label>الصف<br>
      <select name="class_id" required>
        <option value="">-- اختر --</option>
        <?php foreach($classes as $c): ?>
          <option value="<?= $c['id'] ?>"><?= h($c['name']) ?> (<?= fmtMoney($c['fee']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>القسم/الشعبة<br><input name="section"></label>
    <label>السنة الدراسية<br><input name="year"></label>
    <label>ملاحظات<br><textarea name="notes"></textarea></label>
    <button type="submit">إضافة</button>
  </form>
</div>

<div class="card">
  <h3>قائمة الطلاب</h3>
  <table class="table">
    <thead><tr><th>صورة</th><th>الاسم</th><th>الصف</th><th>الهاتف</th><th>إجراءات</th></tr></thead>
    <tbody>
      <?php foreach($students as $s): ?>
        <tr>
          <td>
            <?php if($s['photo']): ?>
              <img src="assets/uploads/<?= h($s['photo']) ?>" class="thumb">
            <?php else: echo '---'; endif; ?>
          </td>
          <td><a href="student_profile.php?id=<?= $s['id'] ?>"><?= h($s['name']) ?></a></td>
          <td><?= h($s['class_name']) ?> <?= h($s['section']) ?></td>
          <td><?= h($s['phone']) ?></td>
          <td>
            <form method="post" style="display:inline">
              <input type="hidden" name="action" value="delete_student">
              <input type="hidden" name="student_id" value="<?= $s['id'] ?>">
              <button type="submit" onclick="return confirm('حذف الطالب؟')">حذف</button>
            </form>
            <button onclick="showUpload(<?= $s['id'] ?>)">رفع صورة</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- upload modal -->
<div id="uploadBox" class="modal" style="display:none">
  <div class="modal-content">
    <h4>رفع صورة طالب</h4>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="action" value="upload_photo">
      <input type="hidden" name="student_id" id="student_id_field">
      <input type="file" name="photo" accept="image/*" required>
      <button type="submit">رفع</button>
      <button type="button" onclick="hideUpload()">إلغاء</button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
