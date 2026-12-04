<?php
// Set zona waktu PHP ke WIB
date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ziwan_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set zona waktu MySQL ke WIB (+07:00)
mysqli_query($conn, "SET time_zone = '+07:00'");
?>
