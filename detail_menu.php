<?php
include 'config/koneksi.php';

$id = $_GET['id'] ?? 0;
$id = intval($id);

$query = $koneksi->query("SELECT * FROM menu WHERE id = $id");
$data = $query->fetch_assoc();

if (!$data) {
    echo "<h3>Menu tidak ditemukan.</h3>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h2>Detail Menu: <?= htmlspecialchars($data['nama']) ?></h2>
    <div class="card mt-3">
        <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($data['nama']) ?></h5>
            <p class="card-text">
                <strong>Kategori:</strong> <?= htmlspecialchars(ucfirst($data['kategori'])) ?><br>
                <strong>Harga:</strong> Rp <?= number_format($data['harga'], 0, ',', '.') ?><br>
                <strong>Rating:</strong> <?= $data['rating'] ?><br>
                <strong>Deskripsi:</strong> <?= $data['deskripsi'] ?? 'Belum ada deskripsi.' ?>
            </p>
            <a href="tambah_keranjang.php?id=<?= $data['id'] ?>" class="btn btn-success">+ Tambah ke Keranjang</a>
            <a href="rekomendasi.php" class="btn btn-secondary">⬅️ Kembali</a>
        </div>
    </div>
</div>

</body>
</html>
