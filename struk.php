<?php
include 'config/koneksi.php';

$id_pesanan = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_pesanan <= 0) {
    echo "ID pesanan tidak valid.";
    exit;
}

$stmt = $koneksi->prepare("SELECT nama_pembeli, tanggal_pesanan FROM pesanan WHERE id = ?");
$stmt->bind_param("i", $id_pesanan);
$stmt->execute();
$result = $stmt->get_result();
$pesanan = $result->fetch_assoc();
$stmt->close();

if (!$pesanan) {
    echo "Pesanan tidak ditemukan.";
    exit;
}

$stmt = $koneksi->prepare("
    SELECT m.nama, m.harga, d.jumlah, (m.harga * d.jumlah) AS total
    FROM detail_pesanan d
    JOIN menu m ON d.id_menu = m.id
    WHERE d.id_pesanan = ?
");
$stmt->bind_param("i", $id_pesanan);
$stmt->execute();
$result_detail = $stmt->get_result();

$total_bayar = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Belanja - Kedai Kala</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@400;600&display=swap" rel="stylesheet">
<style>
@media print {
    .no-print {
        display: none;
    }
}

body {
    font-family: 'Inter', sans-serif;
    background: #fffdf6;
    color: #4b3832;
    max-width: 420px;
    margin: 30px auto;
    padding: 25px;
    border-radius: 12px;
    border: 2px solid #f3c77c;
    box-shadow: 0 8px 15px rgba(0,0,0,0.05);
}

h2 {
    font-family: 'Playfair Display', serif;
    text-align: center;
    color: #c47f28;
    margin-bottom: 0;
}

.logo {
    text-align: center;
    margin-bottom: 10px;
}
.logo img {
    width: 80px;
    height: auto;
    border-radius: 10px;
}

hr {
    border: none;
    border-top: 1px dashed #aaa;
    margin: 12px 0;
}

.table {
    width: 100%;
    font-size: 0.95rem;
}

.table th, .table td {
    text-align: left;
    padding: 6px 0;
}

.table th {
    color: #7b573c;
    border-bottom: 1px solid #e2b57f;
}

.total {
    text-align: right;
    font-size: 1.2rem;
    font-weight: bold;
    color: #27ae60;
    margin-top: 10px;
}

.footer {
    text-align: center;
    font-style: italic;
    color: #777;
    font-size: 0.85rem;
    margin-top: 20px;
}

.print-btn {
    display: block;
    margin: 15px auto;
    background-color: #c47f28;
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    transition: background 0.3s ease;
}

.print-btn:hover {
    background-color: #a9681f;
}

.qr {
    text-align: center;
    margin-top: 20px;
}
.qr img {
    width: 80px;
    height: auto;
    opacity: 0.5;
}
</style>
</head>
<body>

<div class="logo">
    <img src="assets/logokedaikala.png" alt="Logo Kedai Kala">
</div>
<h2>Kedai Kala Mahasiswa</h2>
<p style="text-align: center; font-size: 0.9rem; margin-bottom: 15px;">Jl. Kopi Kampus No. 17, Yogyakarta</p>

<p><strong>Nama:</strong> <?= htmlspecialchars($pesanan['nama_pembeli']) ?></p>
<p><strong>Tanggal:</strong> <?= date("d-m-Y H:i", strtotime($pesanan['tanggal_pesanan'])) ?></p>
<hr>

<table class="table">
    <thead>
        <tr><th>Item</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
    </thead>
    <tbody>
        <?php while($row = $result_detail->fetch_assoc()):
            $total_bayar += $row['total'];
        ?>
        <tr>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td><?= $row['jumlah'] ?></td>
            <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<p class="total">Total: Rp <?= number_format($total_bayar, 0, ',', '.') ?></p>

<div class="qr">
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=TerimaKasih" alt="QR Code">
</div>

<div class="footer">
    Terima kasih atas kunjungannya!<br>
    Semoga harimu menyenangkan 🍃
</div>

<button class="print-btn no-print" onclick="window.print()">🖨️ Cetak Struk</button>

</body>
</html>
