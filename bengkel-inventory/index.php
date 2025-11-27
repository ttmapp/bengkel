<?php
require 'config.php';
$title = 'Dashboard';
require 'header.php';

// ringkasan stok
$res = $mysqli->query('SELECT COUNT(*) as total_items, SUM(stok) as total_stok FROM items');
$sum = $res->fetch_assoc();
?>
<div class="row">
  <div class="col-md-6">
    <div class="card mb-3">
      <div class="card-body">
        <h5 class="card-title">Total jenis barang</h5>
        <p class="card-text display-6"><?= (int)$sum['total_items'] ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card mb-3">
      <div class="card-body">
        <h5 class="card-title">Total stok keseluruhan</h5>
        <p class="card-text display-6"><?= (int)$sum['total_stok'] ?></p>
      </div>
    </div>
  </div>
</div>

<?php require 'footer.php'; ?>
