<?php
include 'koneksi.php';

// Menangkap ID Transaksi yang dikirim dari tombol Selesaikan
if (isset($_GET['selesai'])) {
    $id_transaksi = $_GET['selesai'];

    // Update statusnya dari Pending menjadi Sukses
    $query = "UPDATE transaksi SET status_pesanan = 'Sukses' WHERE id_transaksi = '$id_transaksi'";

    if (mysqli_query($conn, $query)) {
        // Kembali ke halaman admin dengan otomatis
        header("location:admin.php");
    } else {
        echo "Gagal mengupdate: " . mysqli_error($conn);
    }
}
?>