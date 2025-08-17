<?php
include '../config/koneksi.php';

$id = intval($_GET['id']);
$sql = "SELECT * FROM menu WHERE id=$id";
$result = $koneksi->query($sql);
$data = $result->fetch_assoc();

if (!$data) {
    die("Data tidak ditemukan");
}

if(isset($_POST['submit'])) {
    $nama = $koneksi->real_escape_string($_POST['nama']);
    $kategori = $koneksi->real_escape_string($_POST['kategori']);
    $rating = floatval($_POST['rating']);
    $harga = intval($_POST['harga']);

    $sql = "UPDATE menu SET nama='$nama', kategori='$kategori', rating=$rating, harga=$harga WHERE id=$id";
    if($koneksi->query($sql)) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error = $koneksi->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h1>Edit Menu</h1>

    <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label>Nama Menu</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="makanan" <?= $data['kategori'] == 'makanan' ? 'selected' : '' ?>>Makanan</option>
                <option value="minuman" <?= $data['kategori'] == 'minuman' ? 'selected' : '' ?>>Minuman</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Rating</label>
            <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control" value="<?= $data['rating'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" min="0" class="form-control" value="<?= $data['harga'] ?>" required>
        </div>
        <button type="submit" name="submit" class="btn btn-warning">Update</button>
        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

</body>
</html>
