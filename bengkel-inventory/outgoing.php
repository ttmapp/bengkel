<?php
require 'config.php'; $title='Barang Keluar'; require 'header.php';
$res = $mysqli->query('SELECT o.*, it.nama FROM outgoing o JOIN items it ON o.item_id=it.id ORDER BY o.created_at DESC');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Barang Keluar</h3>
  <a class="btn btn-primary" href="outgoing_add.php">Tambah Barang Keluar</a>
</div>
<table class="table">
  <thead><tr><th>Waktu</th><th>Nama</th><th>Qty</th><th>Keterangan</th></tr></thead>
  <tbody>
  <?php while($r=$res->fetch_assoc()): ?>
  <tr>
    <td><?= esc($r['created_at']) ?></td>
    <td><?= esc($r['nama']) ?></td>
    <td><?= (int)$r['qty'] ?></td>
    <td><?= esc($r['keterangan']) ?></td>
  </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
