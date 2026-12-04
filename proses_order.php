<?php
session_start();
include 'koneksi.php';

function tampilkanAlert($title, $text, $icon, $location, $confirmColor = '#00d2ff') {
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <style>body { background: #0f2027; font-family: 'Segoe UI', sans-serif; }</style>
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
            }).then(() => {
                window.location = '$location';
            });
        </script>
    </body>
    </html>
    ";
    exit;
}

// ======================================================
// JALUR 1: USER BELUM LOGIN / BELUM TEREGISTRASI
// Simpan pilihan orderan sementara di SESSION, lalu arahkan ke Login/Daftar
// ======================================================
if (!isset($_SESSION['username'])) {
    if (isset($_POST['pesan_sekarang'])) {
        $_SESSION['pending_order'] = [
            'id_produk' => intval($_POST['id_produk']),
            'id_metode' => intval($_POST['id_metode']),
            'target_id' => trim($_POST['target_id'])
        ];
        tampilkanAlert(
            'Silakan Masuk / Daftar',
            'Pesananmu sudah kami simpan sementara! Silakan login atau buat akun baru untuk langsung melanjutkan ke invoice.',
            'info',
            'login.php',
            '#00d2ff'
        );
    } else {
        header("location:katalog.php");
        exit;
    }
}

// ======================================================
// JALUR 2: USER SUDAH LOGIN (TEREGISTRASI)
// Ambil data dari form langsung ATAU dari pending_order setelah login/daftar
// ======================================================
$data_order = null;

if (isset($_POST['pesan_sekarang'])) {
    $data_order = [
        'id_produk' => intval($_POST['id_produk']),
        'id_metode' => intval($_POST['id_metode']),
        'target_id' => trim($_POST['target_id'])
    ];
    unset($_SESSION['pending_order']);
} elseif (isset($_SESSION['pending_order'])) {
    $data_order = $_SESSION['pending_order'];
    unset($_SESSION['pending_order']); // Hapus agar tidak terproses dobel
} else {
    header("location:katalog.php");
    exit;
}

// Ambil id_user yang sedang login
$username = mysqli_real_escape_string($conn, $_SESSION['username']);
$query_user = mysqli_query($conn, "SELECT id_user FROM users WHERE username = '$username'");
$data_user = mysqli_fetch_assoc($query_user);
$id_user = $data_user['id_user'];

// Siapkan data pesanan yang aman
$id_produk = intval($data_order['id_produk']);
$id_metode = intval($data_order['id_metode']);
$target_id = mysqli_real_escape_string($conn, $data_order['target_id']);

// Ambil harga produk yang masih aktif
$query_harga = mysqli_query($conn, "SELECT harga FROM produk WHERE id_produk = '$id_produk' AND status_produk = 'Aktif'");
$data_harga = mysqli_fetch_assoc($query_harga);

if (!$data_harga) {
    tampilkanAlert('Gagal!', 'Produk tidak valid atau sedang tidak tersedia.', 'error', 'katalog.php', '#ff4a4a');
}

$total_bayar = $data_harga['harga'];
$invoice = "ZWN-" . rand(100000, 999999);
$tanggal_transaksi = date('Y-m-d H:i:s'); // Pasti menggunakan WIB

// Simpan ke database
$query_insert = "INSERT INTO transaksi (invoice, id_user, id_produk, id_metode, target_id, total_bayar, status_pesanan, tanggal_transaksi) 
                 VALUES ('$invoice', '$id_user', '$id_produk', '$id_metode', '$target_id', '$total_bayar', 'Pending', '$tanggal_transaksi')";

if (mysqli_query($conn, $query_insert)) {
    // Langsung arahkan ke halaman invoice agar siap dibayar
    tampilkanAlert('Pesanan Berhasil!', 'Invoice: ' . $invoice . '. Silakan selesaikan pembayaranmu.', 'success', 'invoice.php?nomor=' . $invoice);
} else {
    tampilkanAlert('Gagal!', 'Terjadi kesalahan sistem: ' . mysqli_error($conn), 'error', 'katalog.php', '#ff4a4a');
}
?>
