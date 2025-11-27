<?php
require 'config.php'; $title='Tambah Barang Keluar'; require 'header.php';
$err='';
$items = $mysqli->query('SELECT * FROM items ORDER BY nama');
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $item_id = (int)$_POST['item_id'];
  $qty = (int)$_POST['qty'];
  $ket = trim($_POST['keterangan']);
  if (!$item_id || $qty<=0) $err='Pilih barang dan qty > 0';
  else {
    // cek stok
    $stmt = $mysqli->prepare('SELECT stok FROM items WHERE id=?'); $stmt->bind_param('i',$item_id); $stmt->execute(); $res=$stmt->get_result();
    $row = $res->fetch_assoc();
    if (!$row) $err='Barang tidak ditemukan';
    elseif ($row['stok'] < $qty) $err='Stok tidak cukup. Tersedia: '.(int)$row['stok'];
    else {
      $mysqli->begin_transaction();
      try {
        $stmt2 = $mysqli->prepare('INSERT INTO outgoing (item_id,qty,keterangan) VALUES (?,?,?)');
        $stmt2->bind_param('iis',$item_id,$qty,$ket); $stmt2->execute();
        $stmt3 = $mysqli->prepare('UPDATE items SET stok = stok - ? WHERE id=?');
        $stmt3->bind_param('ii',$qty,$item_id); $stmt3->execute();
        $mysqli->commit(); header('Location: outgoing.php'); exit;
      } catch (Exception $e){ $mysqli->rollback(); $err='Gagal: '.$e->getMessage(); }
    }
  }
}
?>
<h3>Tambah Barang Keluar</h3>
<?php if($err): ?><div class="alert alert-danger"><?= esc($err) ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Barang</label>
    <select name="item_id" class="form-select">
      <option value="">-- pilih --</option>
      <?php while($it=$items->fetch_assoc()): ?>
        <option value="<?= $it['id'] ?>"><?= esc($it['kode']) ?> - <?= esc($it['nama']) ?> (stok: <?= (int)$it['stok'] ?>)</option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="mb-3"><label class="form-label">Qty</label><input type="number" min="1" name="qty" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Keterangan</label><input name="keterangan" class="form-control"></div>
  <button class="btn btn-primary">Simpan</button>
  <a class="btn btn-secondary" href="outgoing.php">Batal</a>
</form>
<?php require 'footer.php'; ?>