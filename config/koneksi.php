<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_kafe";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_errno) {
    die("Gagal koneksi ke database: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");
