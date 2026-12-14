<?php
require_once '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_teknisi']);
    $keahlian = mysqli_real_escape_string($conn, $_POST['keahlian']);
    $hp       = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $status   = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn, "INSERT INTO teknisi (nama_teknisi, no_hp, keahlian, status) VALUES ('$nama', '$hp', '$keahlian', '$status')");
    header("Location: ../data-teknisi.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM teknisi WHERE id_teknisi = $id");
    header("Location: ../data-teknisi.php");
    exit;
}
?>