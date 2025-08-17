<?php
include 'config/koneksi.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";
    } else {
        $stmt = $koneksi->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $pesan = "Email sudah terdaftar!";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $koneksi->prepare("INSERT INTO users (nama_lengkap, email, password) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $nama, $email, $passwordHash);
            $insert->execute();
            header("Location: login.php");
            exit;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Kedai Kala Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Roboto:wght@400;500&display=swap');

        body {
            font-family: 'Roboto', sans-serif;
            background: url('assets/bg-food.jpg') center/cover no-repeat fixed;
            background-color: #fef9f4;
            color: #4b2e20;
        }

        .overlay {
            background-color: rgba(255, 255, 255, 0.9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            background: #fffaf5;
            border-radius: 16px;
            padding: 35px 30px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .register-card img {
            width: 80px;
            display: block;
            margin: 0 auto 15px;
        }

        .register-card h4 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            color: #7d5a4f;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #d2b48c;
        }

        .btn-kedai {
            background-color: #e8aa42;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            border: none;
        }

        .btn-kedai:hover {
            background-color: #e38b29;
        }

        .text-link {
            text-align: center;
            margin-top: 15px;
        }

        .text-link a {
            color: #4b2e20;
            text-decoration: none;
            font-weight: 500;
        }

        .text-link a:hover {
            text-decoration: underline;
        }

        .alert {
            font-size: 0.95rem;
        }

        footer {
            margin-top: 2rem;
            text-align: center;
            color: #5a3c2f;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="overlay">
    <div class="register-card">
        <img src="assets/logokedaikala.png" alt="Logo Kedai Kala">
        <h4>Daftar Akun Baru</h4>

        <?php if (!empty($pesan)): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <input type="text" name="nama" class="form-control mb-3" placeholder="Nama Lengkap" required>
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password (min 6 karakter)" required>
            <button class="btn btn-kedai w-100" type="submit">Daftar</button>
        </form>

        <div class="text-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>
</div>

<footer>
    &copy; <?= date('Y') ?> Kedai Kala Mahasiswa. Semua hak cipta dilindungi.
</footer>

</body>
</html>
