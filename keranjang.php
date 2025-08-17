<?php
session_start();
include 'config/koneksi.php';

$error = '';

// Update jumlah dan hapus item
if (isset($_POST['update'])) {
    if (isset($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $id => $qty) {
            $qty = intval($qty);
            if ($qty <= 0) {
                unset($_SESSION['keranjang'][$id]);
            } else {
                if (isset($_SESSION['keranjang'][$id])) {
                    $_SESSION['keranjang'][$id]['qty'] = $qty;
                }
            }
        }
    }
    header("Location: keranjang.php");
    exit;
}

if (isset($_POST['hapus_id'])) {
    $hapus_id = $_POST['hapus_id'];
    if (isset($_SESSION['keranjang'][$hapus_id])) {
        unset($_SESSION['keranjang'][$hapus_id]);
    }
    header("Location: keranjang.php");
    exit;
}

// Checkout pesanan
if (isset($_POST['checkout'])) {
    $keranjang = $_SESSION['keranjang'] ?? [];
    if (empty($keranjang)) {
        $error = "Keranjang kosong, tidak bisa checkout.";
    } else {
        $nama_pembeli = trim($_POST['nama_pembeli'] ?? '');
        if ($nama_pembeli === '') {
            $error = "Nama pembeli wajib diisi.";
        } else {
            $stmt = $koneksi->prepare("INSERT INTO pesanan (nama_pembeli, tanggal_pesanan) VALUES (?, NOW())");
            $stmt->bind_param('s', $nama_pembeli);
            $stmt->execute();
            $id_pesanan = $stmt->insert_id;
            $stmt->close();

            $stmt2 = $koneksi->prepare("INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah) VALUES (?, ?, ?)");
            foreach ($keranjang as $id_menu => $item) {
                $jumlah = $item['qty'] ?? 1;
                $stmt2->bind_param('iii', $id_pesanan, $id_menu, $jumlah);
                $stmt2->execute();
            }
            $stmt2->close();

            unset($_SESSION['keranjang']);
            header("Location: struk.php?id=$id_pesanan");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Keranjang Belanja | Kafe Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #fff8f0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 30px 0;
    }
    .container {
      max-width: 900px;
      background: white;
      padding: 25px 30px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(210,105,30,0.15);
    }
    h1 {
      color: #d35400;
      font-weight: 700;
      text-align: center;
      margin-bottom: 30px;
      text-shadow: 1px 1px 2px #b03a02;
    }
    table thead th {
      background-color: #fbe8d3;
      color: #b35900;
      font-weight: 600;
      text-align: center;
      vertical-align: middle;
    }
    table tbody td {
      vertical-align: middle;
    }
    input[type=number] {
      width: 80px;
      text-align: center;
    }
    .btn-update {
      background-color: #d35400;
      border-color: #b03a02;
      font-weight: 600;
      padding: 7px 22px;
      border-radius: 8px;
      margin-top: 15px;
    }
    .btn-update:hover {
      background-color: #b03a02;
      border-color: #872000;
      color: white;
    }
    .btn-checkout {
      background-color: #27ae60;
      border-color: #1e8449;
      font-weight: 700;
      font-size: 1.2rem;
      padding: 10px 0;
      border-radius: 10px;
      width: 100%;
      margin-top: 25px;
      box-shadow: 0 5px 10px rgba(39, 174, 96, 0.5);
      color: white;
    }
    .btn-checkout:hover {
      background-color: #1e8449;
      border-color: #176939;
      color: white;
    }
    .form-label {
      font-weight: 600;
      color: #7d4a00;
      margin-bottom: 0.4rem;
    }
    .alert-danger {
      font-weight: 600;
      border-radius: 10px;
      margin-bottom: 30px;
    }
    .empty-cart {
      font-size: 1.3rem;
      text-align: center;
      color: #a85a00;
      padding: 50px 0;
      font-weight: 600;
      background-color: #fcf4d9;
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(168, 90, 0, 0.3);
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Keranjang Belanja</h1>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if (!empty($_SESSION['keranjang'])): ?>
  <form method="post" action="">
    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th>Nama Menu</th>
          <th style="width: 140px;">Harga</th>
          <th style="width: 110px;">Jumlah</th>
          <th style="width: 140px;">Subtotal</th>
          <th style="width: 110px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $total = 0;
        foreach ($_SESSION['keranjang'] as $id_menu => $item):
            $qty = $item['qty'] ?? 1;
            $subtotal = $item['harga'] * $qty;
            $total += $subtotal;
        ?>
        <tr>
          <td><?= htmlspecialchars($item['nama']) ?></td>
          <td>Rp <?= number_format($item['harga'],0,',','.') ?></td>
          <td>
            <input type="number" name="qty[<?= $id_menu ?>]" value="<?= htmlspecialchars($qty) ?>" min="1" class="form-control" />
          </td>
          <td>Rp <?= number_format($subtotal,0,',','.') ?></td>
          <td>
            <button type="submit" name="hapus_id" value="<?= $id_menu ?>" class="btn btn-danger btn-sm">Hapus</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3" class="text-end">Total Bayar</th>
          <th>Rp <?= number_format($total,0,',','.') ?></th>
          <th></th>
        </tr>
      </tfoot>
    </table>
    <button type="submit" name="update" class="btn btn-update">Update Keranjang</button>
  </form>

  <hr>

  <form method="post" action="">
    <div class="mb-3">
      <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
      <input type="text" id="nama_pembeli" name="nama_pembeli" required class="form-control" placeholder="Masukkan nama pembeli..." />
    </div>
    <button type="submit" name="checkout" class="btn btn-checkout">Checkout</button>
  </form>

  <?php else: ?>
    <div class="empty-cart">
      Keranjang kosong. Silakan pilih menu di <a href="index.php" class="link-primary fw-bold">halaman pemesanan</a>.
    </div>
  <?php endif; ?>
</div>

</body>
</html>
