<?php
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function full_name($r){
  $m = trim($r['middle_name'] ?? '');
  return h($r['last_name']).', '.h($r['first_name']).($m ? ' '.h($m) : '');
}
function select_opt($cur,$val){ echo ($cur===$val)?'selected':''; }

/** Save JPG/PNG under /uploads. Returns relative path or null. */
function save_photo(string $field): ?string {
  if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
  $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, ['jpg','jpeg','png'])) return null;
  $dir = __DIR__ . '/../uploads';
  if (!is_dir($dir)) @mkdir($dir, 0777, true);
  $fname = 'fp_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
  $dest = $dir.'/'.$fname;
  if (move_uploaded_file($_FILES[$field]['tmp_name'], $dest)) return 'uploads/'.$fname;
  return null;
}
