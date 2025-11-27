<?php
require 'config.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) die('ID invalid');

// ambil
$stmt = $mysqli->prepare('SELECT * FROM items WHERE id=?');
$stmt->bind_param('i',$id); $stmt->execute(); $res = $stmt->get_result();
$item = $res->fetch_assoc(); if (!$item) die('Barang tidak ditemukan');

$title = 'Edit Barang'; require 'header.php';
$err='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode = trim($_POST['kode']);
  $nama = trim($_POST['nama']);
  $satuan = trim($_POST['satuan']);
  $stok = (int)$_POST['stok'];
  if ($kode===''||$nama==='') $err='Kode dan nama wajib diisi.';
  else {
    $stmt = $mysqli->prepare('UPDATE items SET kode=?, nama=?, satuan=?, stok=? WHERE id=?');
    $stmt->bind_param('sssii',$kode,$nama,$satuan,$stok,$id);
    if ($stmt->execute()) { header('Location: items.php'); exit; }
    else $err='Gagal update: '. $mysqli->error;
  }
}
?>
<h3>Edit Barang</h3>
<?php if($err): ?><div class="alert alert-danger"><?= esc($err) ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3"><label class="form-label">Kode</label><input name="kode" value="<?= esc($item['kode']) ?>" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Nama</label><input name="nama" value="<?= esc($item['nama']) ?>" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Satuan</label><input name="satuan" value="<?= esc($item['satuan']) ?>" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Stok</label><input type="number" min="0" name="stok" value="<?= (int)$item['stok'] ?>" class="form-control"></div>
  <button class="btn btn-primary">Simpan</button>
  <a class="btn btn-secondary" href="items.php">Batal</a>
</form>
<?php require 'footer.php'; ?>
