<?php
// index.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/classes/produk.php';

$produkModel = new Produk();
$produk = $produkModel->getAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Daftar Produk</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <h1>Daftar Produk Toko</h1>
    <?php if(empty($produk)): ?>
      <p>Tidak ada produk.</p>
    <?php else: ?>
      <div class="cards">
        <?php foreach($produk as $p): ?>
          <div class="card">
            <h2><?php echo htmlspecialchars($p['nama_produk']); ?></h2>
            <p><strong>Kategori:</strong> <?php echo htmlspecialchars($p['kategori']); ?></p>
            <p><strong>Harga:</strong> Rp <?php echo number_format($p['harga'],0,',','.'); ?></p>
            <p><strong>Stok:</strong> <?php echo htmlspecialchars($p['stok']); ?></p>
            <p><?php echo nl2br(htmlspecialchars($p['deskripsi'])); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>