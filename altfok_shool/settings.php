<?php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

$settings = $pdo->query('SELECT * FROM settings LIMIT 1')->fetch();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $school_name = $_POST['school_name'] ?? 'مدرستي';
  $school_year = $_POST['school_year'] ?? date('Y');

  if($settings){
    $pdo->prepare('UPDATE settings SET school_name = ?, school_year = ? WHERE id = ?')->execute([$school_name, $school_year, $settings['id']]);
  } else {
    $pdo->prepare('INSERT INTO settings (school_name, school_year) VALUES (?,?)')->execute([$school_name, $school_year]);
  }
  redirect('settings.php');
}

?>
<h2>الإعدادات</h2>
<div class="card">
  <form method="post">
    <label>اسم المدرسة<br><input name="school_name" value="<?= h($settings['school_name'] ?? '') ?>"></label>
    <label>السنة الدراسية<br><input name="school_year" value="<?= h($settings['school_year'] ?? '') ?>"></label>
    <button type="submit">حفظ</button>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
