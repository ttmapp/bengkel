<!-- header.php -->
<?php if(!isset($title)) $title = 'Bengkel'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">Bengkel</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="items.php">Stok Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="incoming.php">Barang Masuk</a></li>
        <li class="nav-item"><a class="nav-link" href="outgoing.php">Barang Keluar</a></li>
        <li class="nav-item"><a class="nav-link" href="pricelist.php">Pricelist</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
