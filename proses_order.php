<?php
session_start();
include 'koneksi.php';

// Fungsi bantuan untuk menampilkan SweetAlert2 agar kode lebih rapi
function tampilkanAlert($title, $text, $icon, $location, $confirmColor = '#00d2ff') {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <style>
            body { 
                background: #0f2027; 
                font-family: 'Segoe UI', sans-serif;
            }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                title: '$title',
                text: '$text',
                icon: '$icon',
                confirmButtonColor: '$confirmColor',
                confirmButtonText: 'Lanjutkan',
                background: '#1a1a2e',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = '$location';
                }
            });
        </script>
    </body>
    </html>
    ";
    exit;
}

// 1. Cek Login
if (!isset($_SESSION['username'])) {
    tampilkanAlert('Belum Login!', 'Kamu harus login terlebih dahulu untuk membuat pesanan.', 'error', 'login.php', '#ff4a4a');
}

// Ambil id_user
$username = $_SESSION['username'];
$query_user = mysqli_query($conn, "SELECT id_user FROM users WHERE username = '$username'");
$data_user = mysqli_fetch_assoc($query_user);
$id_user = $data_user['id_user'];

// 2. Proses Pesanan
if (isset($_POST['pesan_sekarang'])) {
    $id_produk = intval($_POST['id_produk']);
    $id_metode = intval($_POST['id_metode']);
    $target_id = mysqli_real_escape_string($conn, $_POST['target_id']);

    // Ambil harga dan pastikan produk memang ada serta aktif
    $query_harga = mysqli_query($conn, "SELECT harga FROM produk WHERE id_produk = '$id_produk' AND status_produk = 'Aktif'");
    $data_harga = mysqli_fetch_assoc($query_harga);

    if (!$data_harga) {
        tampilkanAlert('Gagal!', 'Produk tidak valid atau sedang tidak tersedia.', 'error', 'katalog.php', '#ff4a4a');
    }
    $total_bayar = $data_harga['harga'];

    // Generate Invoice
    $invoice = "ZWN-" . rand(100000, 999999);

    // Insert ke Database
    $query_insert = "INSERT INTO transaksi (invoice, id_user, id_produk, id_metode, target_id, total_bayar, status_pesanan) 
                     VALUES ('$invoice', '$id_user', '$id_produk', '$id_metode', '$target_id', '$total_bayar', 'Pending')";

    if (mysqli_query($conn, $query_insert)) {
        // Tampilkan animasi sukses sebelum ke riwayat
        tampilkanAlert('Pesanan Berhasil!', 'Invoice: ' . $invoice . '. Silakan cek status pesananmu di halaman riwayat.', 'success', 'riwayat.php');
    } else {
        tampilkanAlert('Gagal!', 'Terjadi kesalahan sistem: ' . mysqli_error($conn), 'error', 'order.php', '#ff4a4a');
    }
}
?>