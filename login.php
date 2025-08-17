<?php
session_start();
include 'config/koneksi.php';

$error = '';
$login_success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = $koneksi->query("SELECT * FROM users WHERE email='$email'");
    $user = $query->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        $login_success = true; // Tandai login berhasil
    } else {
        $error = 'Email atau password salah!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Kedai Kala Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: url('assets/bg-food.jpg') center/cover no-repeat fixed;
            background-color: #fef9f4;
            color: #4b2e20;
            overflow-x: hidden;
        }

        .overlay {
            background-color: rgba(255, 255, 255, 0.9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.8s ease-in-out;
        }

        .login-card {
            background: #fffaf5;
            border-radius: 16px;
            padding: 35px 30px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            transition: transform 0.5s ease, box-shadow 0.3s;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        .login-card img {
            width: 80px;
            display: block;
            margin: 0 auto 15px;
        }

        .login-card h4 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            color: #7d5a4f;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #d2b48c;
            transition: 0.3s ease;
        }

        .form-control:focus {
            border-color: #e8aa42;
            box-shadow: 0 0 0 0.2rem rgba(232, 170, 66, 0.25);
        }

        .btn-kedai {
            background-color: #e8aa42;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            border: none;
            transition: background-color 0.3s ease;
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

        footer {
            margin-top: 2rem;
            text-align: center;
            color: #5a3c2f;
            font-size: 0.9rem;
        }

        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }

        .fade-out {
            animation: fadeOut 0.8s ease-in-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-10px); }
        }
    </style>
</head>
<body>

<div class="overlay" id="overlay">
    <div class="login-card" data-aos="fade-up">
        <img src="assets/logokedaikala.png" alt="Logo Kedai Kala">
        <h4>Masuk ke Kedai Kala</h4>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger fade-in" role="alert">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <button class="btn btn-kedai w-100" type="submit">Login</button>
        </form>
        <div class="text-link">
            Belum punya akun? <a href="daftar.php">Daftar di sini</a>
        </div>
    </div>
</div>

<footer>
    &copy; <?= date('Y') ?> Kedai Kala Mahasiswa. Semua hak cipta dilindungi.
</footer>

<!-- JS Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>

<?php if ($login_success): ?>
<script>
    const overlay = document.getElementById('overlay');
    overlay.classList.add('fade-out');
    setTimeout(() => {
        window.location.href = 'index.php';
    }, 800);
</script>
<?php endif; ?>

</body>
</html>
 