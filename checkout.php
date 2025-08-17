<?php
session_start();
include 'config/koneksi.php';

$menuDipilih = $_POST['menu'] ?? [];
$qty = $_POST['qty'] ?? [];

if (count($menuDipilih) > 0) {
    $koneksi->query("INSERT INTO pesanan (tanggal) VALUES (NOW())");
    $id_pesanan = $koneksi->insert_id;

    foreach ($menuDipilih as $id_menu) {
        $menu = $koneksi->query("SELECT * FROM menu WHERE id = $id_menu")->fetch_assoc();
        $jumlah = intval($qty[$id_menu]);
        $subtotal = $menu['harga'] * $jumlah;

        $koneksi->query("INSERT INTO pesanan_detail 
            (id_pesanan, id_menu, nama_menu, harga, qty, subtotal)
            VALUES ($id_pesanan, $id_menu, '{$menu['nama']}', {$menu['harga']}, $jumlah, $subtotal)");
    }

    unset($_SESSION['keranjang']); // Hapus isi keranjang setelah checkout
    header("Location: struk.php?id=$id_pesanan");
    exit;
} else {
    echo "Keranjang kosong.";
}
