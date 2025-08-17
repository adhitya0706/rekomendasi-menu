<?php
include '../config/koneksi.php';

$id = intval($_GET['id']);
$koneksi->query("DELETE FROM menu WHERE id=$id");
header("Location: dashboard.php");
exit;
