<?php
require 'config.php'; $title='Tambah Harga'; require 'header.php';
$items = $mysqli->query('SELECT * FROM items ORDER BY nama'); $err='';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $item_id=(int)$_POST['item_id']; $harga=(float)$_POST['harga']; $tgl=$_POST['tanggal_mulai']?:null; $cat=trim($_POST['catatan']);
  if (!$item_id || $harga<=0) $err='Pilih barang dan harga > 0';
  else {
    $stmt = $mysqli->prepare('INSERT INTO pricelist (item_id,harga,tanggal_mulai,catatan) VALUES (?,?,?,?)');
    $stmt->bind_param('idss',$item_id,$harga,$tgl,$cat);
    if ($stmt->execute()) header('Location: pricelist.php'); else $err='Gagal: '.$mysqli->error;
  }
}
?>
<h3>Tambah Harga</h3>
<?php if($err): ?><div class="alert alert-danger"><?= esc($err) ?></div><?php endif; ?>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Barang</label>
    <select name="item_id" class="form-select"><option value="">-- pilih --</option>
      <?php while($it=$items->fetch_assoc()): ?>
        <option value="<?= $it['id'] ?>"><?= esc($it['kode']) ?> - <?= esc($it['nama']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="mb-3"><label class="form-label">Harga</label><input type="number" step="0.01" name="harga" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Tanggal Mulai</label><input type="date" name="tanggal_mulai" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Catatan</label><input name="catatan" class="form-control"></div>
  <button class="btn btn-primary">Simpan</button>
  <a class="btn btn-secondary" href="pricelist.php">Batal</a>
</form>
<?php require 'footer.php'; ?>
