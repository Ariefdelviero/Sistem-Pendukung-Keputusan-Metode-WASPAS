<?php
$host = "localhost"; // Sesuaikan dengan konfigurasi server
$user = "root"; // Sesuaikan dengan username MySQL Anda
$password = ""; // Kosongkan jika tidak ada password
$database = "penentuan_cabang"; // Sesuaikan dengan nama database

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
