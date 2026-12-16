
<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "aplikasi_penjualan";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Database connection failed: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");

?>
