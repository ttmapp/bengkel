<?php
require 'config.php';
$title = 'Daftar Stok Barang';
require 'header.php';

$res = $mysqli->query('SELECT * FROM items ORDER BY nama');
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Stok Barang</h3>
  <a class="btn btn-primary" href="item_add.php">Tambah Barang</a>
</div>
<table class="table table-striped">
  <thead>
    <tr><th>Kode</th><th>Nama</th><th>Satuan</th><th>Stok</th><th>Aksi</th></tr>
  </thead>
  <tbody>
    <?php while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?= esc($row['kode']) ?></td>
      <td><?= esc($row['nama']) ?></td>
      <td><?= esc($row['satuan']) ?></td>
      <td><?= (int)$row['stok'] ?></td>
      <td>
        <a class="btn btn-sm btn-secondary" href="item_edit.php?id=<?= $row['id'] ?>">Edit</a>
        <a class="btn btn-sm btn-danger" href="item_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus barang ini?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php require 'footer.php'; ?>