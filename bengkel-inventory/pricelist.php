<?php
require 'config.php'; $title='Pricelist'; require 'header.php';
$res = $mysqli->query('SELECT p.*, it.nama, it.kode FROM pricelist p JOIN items it ON p.item_id=it.id ORDER BY p.created_at DESC');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Pricelist</h3>
  <a class="btn btn-primary" href="pricelist_add.php">Tambah Harga</a>
</div>
<table class="table">
  <thead><tr><th>Waktu</th><th>Kode</th><th>Nama</th><th>Harga</th><th>Tanggal</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php while($r=$res->fetch_assoc()): ?>
  <tr>
    <td><?= esc($r['created_at']) ?></td>
    <td><?= esc($r['kode']) ?></td>
    <td><?= esc($r['nama']) ?></td>
    <td><?= number_format($r['harga'],2,',','.') ?></td>
    <td><?= esc($r['tanggal_mulai']) ?></td>
    <td>
      <a class="btn btn-sm btn-secondary" href="pricelist_edit.php?id=<?= $r['id'] ?>">Edit</a>
      <a class="btn btn-sm btn-danger" href="pricelist_delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Hapus harga?')">Hapus</a>
    </td>
  </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
