<?php
require_once '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_sparepart']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga    = (float)$_POST['harga'];
    $stok     = (int)$_POST['stok'];

    mysqli_query($conn, "INSERT INTO sparepart (nama_sparepart, kategori, stok, harga) VALUES ('$nama', '$kategori', $stok, $harga)");
    header("Location: ../stok-sparepart.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM sparepart WHERE id_sparepart = $id");
    header("Location: ../stok-sparepart.php");
    exit;
}
?>