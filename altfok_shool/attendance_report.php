<?php
// attendance_report.php
require 'includes/database.php';
require 'includes/functions.php';
include 'includes/header.php';

$classes = $pdo->query('SELECT * FROM classes ORDER BY name')->fetchAll();

$class_id = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');

$report = [];
if($class_id){
  // احصل على كل طلاب الصف
  $students = $pdo->prepare('SELECT * FROM students WHERE class_id=? ORDER BY name');
  $students->execute([$class_id]);
  $students = $students->fetchAll();

  // لكل طالب احسب الحضور للـ month-year
  foreach($students as $st){
    $start = "$year-$month-01";
    $end = date("Y-m-t", strtotime($start));
    $att = $pdo->prepare('SELECT status, COUNT(*) as cnt FROM attendance WHERE student_id=? AND date BETWEEN ? AND ? GROUP BY status');
    $att->execute([$st['id'], $start, $end]);
    $rows = $att->fetchAll();
    $counts = ['present'=>0,'absent'=>0,'late'=>0];
    foreach($rows as $r){ $counts[$r['status']] = $r['cnt']; }
    $report[] = [
      'student_id' => $st['id'],
      'name' => $st['name'],
      'present' => $counts['present'],
      'absent' => $counts['absent'],
      'late' => $counts['late']
    ];
  }
}

// CSV export
if(isset($_GET['export']) && $_GET['export'] === 'csv' && $class_id){
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=attendance_report_'.$class_id."_{$year}{$month}.csv");
  $out = fopen('php://output','w');
  fputcsv($out, ['student_id','name','present','absent','late']);
  foreach($report as $r) fputcsv($out, [$r['student_id'],$r['name'],$r['present'],$r['absent'],$r['late']]);
  exit;
}
?>

<h2>تقرير الحضور الشهري لكل صف</h2>

<div class="card">
  <form method="get">
    <label>الصف<br>
      <select name="class_id" required>
        <option value="">-- اختر صف --</option>
        <?php foreach($classes as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $c['id']==$class_id ? 'selected' : '' ?>><?= h($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>شهر<br><input type="month" name="month_year" id="month_year"></label>
    <!-- fallback separate inputs -->
    <label style="display:none">شهر<input name="month" value="<?= h($month) ?>"></label>
    <label style="display:none">سنة<input name="year" value="<?= h($year) ?>"></label>
    <button type="submit">عرض التقرير</button>
    <?php if($class_id): ?>
      <a href="attendance_report.php?class_id=<?= $class_id ?>&month=<?= $month ?>&year=<?= $year ?>&export=csv">تصدير CSV</a>
      <button type="button" onclick="window.print()">طباعة</button>
    <?php endif; ?>
  </form>
</div>

<?php if(!empty($report)): ?>
  <div class="card">
    <h3>نتيجة التقرير - <?= h(date('F', mktime(0,0,0,$month,1))) ?> <?= h($year) ?></h3>
    <table class="table">
      <thead><tr><th>الاسم</th><th>حاضر</th><th>غائب</th><th>متأخر</th></tr></thead>
      <tbody>
        <?php foreach($report as $r): ?>
          <tr>
            <td><?= h($r['name']) ?></td>
            <td><?= $r['present'] ?></td>
            <td><?= $r['absent'] ?></td>
            <td><?= $r['late'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
<script>
  // يعين قيمة month/year من input نوع month إلى الحقول المخفية عند الإرسال
  document.querySelector('form').addEventListener('submit', function(e){
    var mm = document.getElementById('month_year').value;
    if(mm){
      var parts = mm.split('-');
      var m = parts[1], y = parts[0];
      // أنشئ عناصر مخفية أو حدّثها
      var fm = document.createElement('input'); fm.type='hidden'; fm.name='month'; fm.value = m;
      var fy = document.createElement('input'); fy.type='hidden'; fy.name='year'; fy.value = y;
      this.appendChild(fm); this.appendChild(fy);
    }
  });
</script>
