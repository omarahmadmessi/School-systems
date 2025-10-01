<?php
// includes/functions.php
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function fmtMoney($n){ return number_format((float)$n,2); }
function redirect($url){ header("Location: $url"); exit; }
function upload_file($field, $targetDir, $prefix = 'f'){
  if(empty($_FILES[$field]['tmp_name'])) return null;
  $ext = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
  $file = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
  if(!is_dir($targetDir)) mkdir($targetDir, 0755, true);
  move_uploaded_file($_FILES[$field]['tmp_name'], rtrim($targetDir, '/') . '/' . $file);
  return $file;
}
