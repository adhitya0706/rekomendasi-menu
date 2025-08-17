<?php
include '../config/koneksi.php';

$sql = "SELECT p.*, GROUP_CONCAT(d.nama_menu SEPARATOR ', ') AS daftar_menu 
        FROM pesanan p 
        LEFT JOIN pesanan_detail d ON p.id = d.id_pesanan 
        GROUP BY p.id 
        ORDER BY p.tanggal DESC";
$result = $koneksi->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h1>Daftar Pesanan</h1>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>Tanggal</th>
                <th>Menu dipesan</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['tanggal'] ?></td>
                <td><?= htmlspecialchars($row['daftar_menu']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
