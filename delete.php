<?php
require __DIR__.'/includes/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
  $res = $mysqli->query("SELECT attachment_path FROM make_up_requests WHERE id={$id}");
  if ($res && $row=$res->fetch_assoc()) {
    if ($row['attachment_path']) {
      $p = __DIR__.'/'.$row['attachment_path'];
      if (file_exists($p)) @unlink($p);
    }
  }
  $mysqli->query("DELETE FROM make_up_requests WHERE id={$id}");
}
header('Location: index.php');
