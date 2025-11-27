<?php
require 'config.php';
$title='Barang Masuk'; require 'header.php';
$res = $mysqli->query('SELECT i.*, it.nama FROM incoming i JOIN items it ON i.item_id=it.id ORDER BY i.created_at DESC');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Barang Masuk</h3>
  <a class="btn btn-primary" href="incoming_add.php">Tambah Barang Masuk</a>
</div>
<table class="table">
  <thead><tr><th>Waktu</th><th>Kode</th><th>Nama</th><th>Qty</th><th>Keterangan</th></tr></thead>
  <tbody>
  <?php while($r=$res->fetch_assoc()): ?>
  <tr>
    <td><?= esc($r['created_at']) ?></td>
    <td><?= esc($r['kode'] ?? '') ?></td>
    <td><?= esc($r['nama']) ?></td>
    <td><?= (int)$r['qty'] ?></td>
    <td><?= esc($r['keterangan']) ?></td>
  </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
