<?php
session_start();
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Inisialisasi keranjang session
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }

    if (isset($_POST['menu']) && is_array($_POST['menu']) && isset($_POST['qty'])) {
        foreach ($_POST['menu'] as $id_menu) {
            $id_menu = intval($id_menu);
            $qty = isset($_POST['qty'][$id_menu]) ? intval($_POST['qty'][$id_menu]) : 1;
            if ($qty < 1) $qty = 1;

            // Ambil data menu dari database
            $stmt = $koneksi->prepare("SELECT nama, harga FROM menu WHERE id = ?");
            $stmt->bind_param("i", $id_menu);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $item = $result->fetch_assoc();

                // Tambah atau update keranjang session
                if (isset($_SESSION['keranjang'][$id_menu])) {
                    $_SESSION['keranjang'][$id_menu]['qty'] += $qty;
                } else {
                    $_SESSION['keranjang'][$id_menu] = [
                        'nama' => $item['nama'],
                        'harga' => $item['harga'],
                        'qty' => $qty
                    ];
                }
            }
            $stmt->close();
        }
    }
    // Setelah tambah ke keranjang, redirect ke halaman keranjang
    header("Location: keranjang.php");
    exit;
}
?>
