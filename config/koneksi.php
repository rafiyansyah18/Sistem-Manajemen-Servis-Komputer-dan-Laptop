<?php
$conn = mysqli_connect('localhost', 'root', '', 'db_serviskompo_pro');

if(!$conn){
    die("Koneksi database gagal: " . mysqli_connect_error());
}