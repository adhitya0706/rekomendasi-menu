<?php 
session_start();
include 'config/koneksi.php';

function getMenuIcon($nama_menu) {
    $nama_menu = strtolower($nama_menu);

    if (strpos($nama_menu, 'kopi') !== false) return '<img src="assets/icons/kopi.jpg" alt="kopi" class="menu-img">';
    if (strpos($nama_menu, 'teh') !== false) return '<img src="assets/icons/teh.jpg" alt="teh" class="menu-img">';
    if (strpos($nama_menu, 'soto') !== false) return '<img src="assets/icons/soto.jpg" alt="soto" class="menu-img">';
    if (strpos($nama_menu, 'es') !== false) return '<img src="assets/icons/es.jpg" alt="es" class="menu-img">';
    if (strpos($nama_menu, 'nasi') !== false) return '<img src="assets/icons/nasi.jpg" alt="nasi" class="menu-img">';
    if (strpos($nama_menu, 'mie') !== false) return '<img src="assets/icons/mie.jpg" alt="mie" class="menu-img">';
    if (strpos($nama_menu, 'roti') !== false) return '<img src="assets/icons/roti.jpg" alt="roti" class="menu-img">';
    if (strpos($nama_menu, 'buah') !== false) return '<img src="assets/icons/buah.jpg" alt="buah" class="menu-img">';
    if (strpos($nama_menu, 'jus') !== false) return '<img src="assets/icons/jus.jpg" alt="jus" class="menu-img">';
    if (strpos($nama_menu, 'ayam') !== false) return '<img src="assets/icons/ayam.jpg" alt="ayam" class="menu-img">';
    if (strpos($nama_menu, 'telur') !== false) return '<img src="assets/icons/telur.jpg" alt="telur" class="menu-img">';
    if (strpos($nama_menu, 'sate') !== false) return '<img src="assets/icons/sate.jpg" alt="sate" class="menu-img">';
    if (strpos($nama_menu, 'burger') !== false) return '<img src="assets/icons/burger.jpg" alt="burger" class="menu-img">';
    if (strpos($nama_menu, 'pizza') !== false) return '<img src="assets/icons/pizza.jpg" alt="pizza" class="menu-img">';
    if (strpos($nama_menu, 'sup') !== false) return '<img src="assets/icons/sup.jpg" alt="sup" class="menu-img">';
    if (strpos($nama_menu, 'kue') !== false) return '<img src="assets/icons/kue.jpg" alt="kue" class="menu-img">';

    return '<img src="assets/icons/default.jpg" alt="menu" class="menu-img">';
}

$query = "SELECT * FROM menu ORDER BY id DESC";
$result = $koneksi->query($query);

$menus = [];
while ($row = $result->fetch_assoc()) {
    $menus[] = $row;
}

if (isset($_POST['tambah'])) {
    $id = $_POST['id_menu'];
    $nama = $_POST['nama_menu'];
    $harga = $_POST['harga_menu'];
    $qty = 1;

    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    if (isset($_SESSION['keranjang'][$id])) {
        $_SESSION['keranjang'][$id]['qty'] += $qty;
    } else {
        $_SESSION['keranjang'][$id] = ['nama' => $nama, 'harga' => $harga, 'qty' => $qty];
    }
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Kala Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Roboto:wght@400;500&display=swap');

        body {
            font-family: 'Roboto', sans-serif;
            background: #fef9f4;
            color: #4b2e20;
        }

        .navbar {
            background-color: #7d5a4f;
        }

        .navbar .navbar-brand {
            font-family: 'Playfair Display', serif;
            color: #fff;
            font-size: 2rem;
        }

        .navbar .nav-link, .navbar .btn {
            color: #fff !important;
        }

        .navbar .btn:hover {
            background-color: #f7c873;
            color: #4b2e20 !important;
        }

        .hero {
            background: url('assets/bg-food.jpg') center/cover no-repeat;
            height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-shadow: 1px 1px 4px #000;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
        }

        .menu-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .card {
            border-radius: 12px;
            border: none;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform .3s ease;
            background-color: #fffaf5;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .btn-warning {
            background-color: #e8aa42;
            border: none;
            color: white;
            font-weight: 500;
        }

        .btn-warning:hover {
            background-color: #e38b29;
        }

        footer {
            margin-top: 5rem;
            padding: 1rem;
            background: #f5e0c6;
            color: #5a3c2f;
            text-align: center;
            font-size: 0.9rem;
        }

        .search-bar input {
            height: 50px;
            border-radius: 8px;
            padding-left: 20px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="assets/logokedaikala.png" alt="Logo Kedai Kala" style="height: 60px; margin-right: 10px;" />
      Kedai Kala Mahasiswa
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
      aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-2">
        <li class="nav-item">
          <a class="btn btn-outline-light" href="rekomendasi.php">🔍 Rekomendasi Makanan</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-outline-light" href="pemesanan.php">📝 Pemesanan Langsung</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-outline-light" href="keranjang.php">
            🛒Keranjang <span class="badge bg-danger"><?= isset($_SESSION['keranjang']) ? array_sum(array_column($_SESSION['keranjang'], 'qty')) : 0 ?></span>
          </a>
        </li>
        <li class="nav-item">
          <a class="btn btn-outline-light" href="logout.php">🚪 Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero">
    <h1>Menu Favorit Kami</h1>
</section>

<div class="container my-5">
    <div class="row mb-4 justify-content-center search-bar">
        <div class="col-md-6">
            <input type="text" id="searchInput" class="form-control" placeholder="Cari menu...">
        </div>
        <div class="col-md-2">
            <button id="resetSearch" class="btn btn-warning w-100">Reset</button>
        </div>
    </div>

    <div class="row g-4" id="menuContainer">
        <?php foreach ($menus as $row): ?>
        <div class="col-md-4 col-sm-6 menu-item" data-nama="<?= strtolower($row['nama']) ?>" data-kategori="<?= strtolower($row['kategori']) ?>">
            <div class="card h-100">
                <?= getMenuIcon($row['nama']) ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($row['nama']) ?></h5>
                    <p class="card-text mb-1">Kategori: <?= htmlspecialchars($row['kategori']) ?></p>
                    <p class="card-text mb-3">Harga: Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                    <form method="post">
                        <input type="hidden" name="id_menu" value="<?= $row['id'] ?>">
                        <input type="hidden" name="nama_menu" value="<?= htmlspecialchars($row['nama']) ?>">
                        <input type="hidden" name="harga_menu" value="<?= $row['harga'] ?>">
                        <button type="submit" name="tambah" class="btn btn-warning mt-auto w-100">+ Tambah ke Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<footer>
    &copy; <?= date('Y') ?> Kedai Kala Mahasiswa. Semua hak cipta dilindungi.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const searchInput = document.getElementById('searchInput');
    const resetButton = document.getElementById('resetSearch');
    const menuItems = document.querySelectorAll('.menu-item');

    searchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase();
        menuItems.forEach(item => {
            const nama = item.getAttribute('data-nama');
            const kategori = item.getAttribute('data-kategori');
            if (nama.includes(query) || kategori.includes(query)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });

    resetButton.addEventListener('click', function () {
        searchInput.value = '';
        menuItems.forEach(item => item.style.display = '');
    });
</script>

</body>
</html>
