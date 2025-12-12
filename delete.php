<?php
require __DIR__.'/includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
  $res = $mysqli->query("SELECT photo_path FROM faculty_profiles WHERE id={$id}");
  if ($res && $row=$res->fetch_assoc()) {
    $p = $row['photo_path'] ? __DIR__.'/'.$row['photo_path'] : null;
    if ($p && file_exists($p)) @unlink($p);
  }
  $mysqli->query("DELETE FROM faculty_profiles WHERE id={$id}");
}
header('Location: index.php');
