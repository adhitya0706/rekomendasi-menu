<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logout - Kedai Kala</title>
    <meta http-equiv="refresh" content="3;url=login.php">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Roboto:wght@400;500&display=swap');

        body {
            background: url('assets/bg-food.jpg') center/cover no-repeat fixed;
            background-color: #fef9f4;
            font-family: 'Roboto', sans-serif;
            color: #4b2e20;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .logout-box {
            background: rgba(255, 255, 255, 0.92);
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            text-align: center;
            max-width: 400px;
        }

        .logout-box img {
            width: 80px;
            margin-bottom: 15px;
        }

        .logout-box h4 {
            font-family: 'Playfair Display', serif;
            color: #7d5a4f;
            margin-bottom: 10px;
        }

        .logout-box p {
            font-size: 1rem;
        }

        .spinner-border {
            margin-top: 20px;
            color: #e38b29;
        }
    </style>
</head>
<body>

<div class="logout-box">
    <img src="assets/logokedaikala.png" alt="Logo Kedai Kala">
    <h4>Berhasil Logout</h4>
    <p>Sampai jumpa lagi! Anda akan dialihkan ke halaman login...</p>
    <div class="spinner-border" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

</body>
</html>
