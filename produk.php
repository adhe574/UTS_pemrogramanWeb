<?php
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED);

$conn = pg_connect("host=localhost dbname=produkweb user=postgres password=adhe0608");
if (!$conn) {
    die("Koneksi gagal: " . pg_last_error());
}

$kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';

if ($kategori !== '') {
    $sql = "SELECT * FROM produk WHERE kategori = $1 ORDER BY id ASC";
    $result = pg_query_params($conn, $sql, array($kategori));
} else {
    $sql = "SELECT * FROM produk ORDER BY id ASC";
    $result = pg_query($conn, $sql);
}

if ($result === false) {
    die("Query gagal: " . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Produk Kami</title>
  <link rel="stylesheet" href="produk.css" />
</head>
<body>
  <nav>
    <a href="about.html">About</a>
    <a href="tools.html">Tools</a>
    <a href="work.html">Work</a>
    <a href="produk.php" class="active">Produk</a>
  </nav>

  <header class="hero">
    <h1>Daftar Produk Kami</h1>
    <p>Temukan layanan terbaik yang kami tawarkan — lengkap dengan harga & cara pemesanan.</p>
    <?php if ($kategori !== ''): ?>
      <p style="font-weight:600;margin-top:8px">Filter  : <?= htmlspecialchars($kategori) ?></p>
    <?php endif; ?>
  </header>

  <main class="produk-container">
    <?php if (pg_num_rows($result) > 0): ?>
      <?php while ($row = pg_fetch_assoc($result)) : ?>
        <article class="produk-card">
          <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
          <div class="produk-info">
            <h3><?= htmlspecialchars($row['nama_produk']) ?></h3>
            <p><strong>Kategori :</strong> <?= htmlspecialchars($row['kategori']) ?></p>
            <p><strong>Harga    :</strong> Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
            <p><strong>Stok     :</strong> <?= htmlspecialchars($row['stok']) ?></p>
            <p><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>

            <div style="margin-top:12px">
              <a class="btn-beli" style="background:#28a745;margin-left:8px"
                 href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20produk%20%2A<?= rawurlencode($row['nama_produk']) ?>%2A%20(kategori:%20<?= rawurlencode($row['kategori']) ?>)%20seharga%20Rp%20<?= rawurlencode(number_format($row['harga'],0,',','.')) ?>"
                 target="_blank" rel="noopener">Pesan Sekarang</a>
            </div>

            <div class="cara-pesan">
              <h4 style="margin:6px 0">Cara Pemesanan:</h4>
              <ol style="margin:6px 0 0 10px">
                <li>Pilih produk, klik "Pesan Sekarang" atau "Pesan via WhatsApp".</li>
                <li>Isi form pemesanan / konfirmasi via WhatsApp.</li>
                <li>Transfer sesuai instruksi, konfirmasi pembayaran.</li>
                <li>Kami akan proses & hubungi kembali.</li>
              </ol>
            </div>
          </div>
        </article>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="text-align:center;width:100%;">Tidak ada produk yang ditemukan untuk kategori ini.</p>
    <?php endif; ?>
  </main>

  <footer>
    <p>© 2025 Web Statis.</p>
  </footer>
</body>
</html>
<?php
pg_free_result($result);
pg_close($conn);
?>