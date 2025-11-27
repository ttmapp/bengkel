<?php
require 'config.php';
$title='Tambah Barang Masuk'; require 'header.php';
$err='';
$items = $mysqli->query('SELECT * FROM items ORDER BY nama');
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $item_id = (int)$_POST['item_id'];
  $qty = (int)$_POST['qty'];
  $ket = trim($_POST['keterangan']);
  if (!$item_id || $qty<=0) $err='Pilih barang dan qty > 0';
  else {
    $mysqli->begin_transaction();
    try {
      $stmt = $mysqli->prepare('INSERT INTO incoming (item_id,qty,keterangan) VALUES (?,?,?)');
      $stmt->bind_param('iis',$item_id,$qty,$ket); $stmt->execute();
      $stmt2 = $mysqli->prepare('UPDATE items SET stok = stok + ? WHERE id=?');
      $stmt2->bind_param('ii',$qty,$item_id); $stmt2->execute();
      $mysqli->commit();
      header('Location: incoming.php'); exit;
    } catch (Exception $e) {
      $mysqli->rollback(); $err='Gagal: '.$e->getMessage();
    }
  }
}
?>
<h3>Tambah Barang Masuk</h3>
<?php if($err): ?><div class="alert alert-danger"><?= esc($err) ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Barang</label>
    <select name="item_id" class="form-select">
      <option value="">-- pilih --</option>
      <?php while($it=$items->fetch_assoc()): ?>
        <option value="<?= $it['id'] ?>"><?= esc($it['kode']) ?> - <?= esc($it['nama']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="mb-3"><label class="form-label">Qty</label><input type="number" min="1" name="qty" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Keterangan</label><input name="keterangan" class="form-control"></div>
  <button class="btn btn-primary">Simpan</button>
  <a class="btn btn-secondary" href="incoming.php">Batal</a>
</form>
<?php require 'footer.php'; ?>