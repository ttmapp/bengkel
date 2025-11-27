<?php
require 'config.php';
$title = 'Tambah Barang';
require 'header.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode = trim($_POST['kode']);
  $nama = trim($_POST['nama']);
  $satuan = trim($_POST['satuan']);
  $stok = (int)$_POST['stok'];

  if ($kode === '' || $nama === '') $err = 'Kode dan nama wajib diisi.';
  else {
    $stmt = $mysqli->prepare('INSERT INTO items (kode,nama,satuan,stok) VALUES (?,?,?,?)');
    $stmt->bind_param('sssi',$kode,$nama,$satuan,$stok);
    if ($stmt->execute()) {
      header('Location: items.php'); exit;
    } else {
      $err = 'Gagal menyimpan: ' . $mysqli->error;
    }
  }
}
?>
<h3>Tambah Barang</h3>
<?php if($err): ?><div class="alert alert-danger"><?= esc($err) ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Kode</label>
    <input name="kode" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input name="nama" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Satuan</label>
    <input name="satuan" class="form-control" value="pcs">
  </div>
  <div class="mb-3">
    <label class="form-label">Stok awal</label>
    <input type="number" min="0" name="stok" class="form-control" value="0">
  </div>
  <button class="btn btn-primary">Simpan</button>
  <a class="btn btn-secondary" href="items.php">Batal</a>
</form>
<?php require 'footer.php'; ?>
