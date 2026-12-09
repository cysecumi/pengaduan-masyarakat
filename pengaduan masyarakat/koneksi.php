<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pengaduan_masyarakat";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");

date_default_timezone_set('Asia/Makassar');
mysqli_query($koneksi, "SET time_zone = '+08:00'");
