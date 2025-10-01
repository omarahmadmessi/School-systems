<?php
// exports/export_all.php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$type = $_GET['type'] ?? 'json';
$pdo = db();

if ($type === 'json') {
    $data = [
        'settings' => $pdo->query("SELECT * FROM settings")->fetchAll(),
        'classes'  => $pdo->query("SELECT * FROM classes")->fetchAll(),
        'students' => $pdo->query("SELECT * FROM students")->fetchAll(),
        'payments' => $pdo->query("SELECT * FROM payments")->fetchAll(),
        'attendance'=> $pdo->query("SELECT * FROM attendance")->fetchAll(),
        'inventory'=> $pdo->query("SELECT * FROM inventory")->fetchAll()
    ];
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="school_backup_'.date('Ymd_His').'.json"');
    echo json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);
    exit;
} else { // csv
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="school_backup_'.date('Ymd_His').'.zip"');
    // للتبسيط سنصدر ملفات CSV متعددة مضغوطة - لكن هنا سنصدر CSV بسيط للطلاب
    $out = fopen('php://output', 'w');
    fputcsv($out, ['id','name','phone','parent_name','parent_phone','class_id','section','annual_fee','total_paid','year']);
    $stmt = $pdo->query("SELECT * FROM students");
    while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) fputcsv($out, [$r['id'],$r['name'],$r['phone'],$r['parent_name'],$r['parent_phone'],$r['class_id'],$r['section'],$r['annual_fee'],$r['total_paid'],$r['year']]);
    fclose($out);
    exit;
}
