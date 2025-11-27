<?php
require 'config.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
  $stmt = $mysqli->prepare('DELETE FROM items WHERE id=?');
  $stmt->bind_param('i',$id); $stmt->execute();
}
header('Location: items.php'); exit;
