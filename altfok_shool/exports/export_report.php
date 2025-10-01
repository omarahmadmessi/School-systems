<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');

$data = [
    'payments' => get_payments(['from'=>$from,'to'=>$to]),
    'inventory' => get_inventory(['from'=>$from,'to'=>$to]),
    'attendance' => get_attendance(['from'=>$from,'to'=>$to])
];

header('Content-Type: application/json');
header('Content-Disposition: attachment; filename="report_'.$from.'_'.$to.'.json"');
echo json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);
exit;
