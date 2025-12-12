<?php
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function badge_status($s){
  $map = ['Pending'=>'warning','Approved'=>'success','Denied'=>'danger','Completed'=>'primary'];
  return '<span class="badge text-bg-'.($map[$s]??'secondary').'">'.h($s).'</span>';
}

/** Save JPG/PNG/PDF under /uploads; return relative path or null */
function save_upload(string $field, array $allowed=['png','jpg','jpeg','pdf']): ?string {
  if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
  $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, $allowed)) return null;
  $dir = __DIR__.'/../uploads';
  if (!is_dir($dir)) @mkdir($dir, 0777, true);
  $fname = 'att_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
  if (move_uploaded_file($_FILES[$field]['tmp_name'], $dir.'/'.$fname)) return 'uploads/'.$fname;
  return null;
}
