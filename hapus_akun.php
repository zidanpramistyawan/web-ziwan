<?php
session_start();
include 'koneksi.php';

// Proteksi halaman jika diakses tanpa login
if (!isset($_SESSION['username'])) {
    header("location:index.php");
    exit;
}

$username = $_SESSION['username'];

// SOFT DELETE: Bukan menghapus data fisik dari tabel, 
// melainkan hanya mengubah status akun menjadi 'Terhapus'.
// Riwayat transaksi tetap aman untuk laporan admin.
$update_status = mysqli_query($conn, "UPDATE users SET status_akun = 'Terhapus' WHERE username = '$username'");

if ($update_status) {
    // Hancurkan session agar user otomatis keluar
    session_destroy();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Proses Hapus Akun</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>body { background: #0f2027; }</style>
</head>
<body>
    <script>
        Swal.fire({
            title: 'Akun Dinonaktifkan',
            text: 'Akun Anda telah dihapus dari sistem. Riwayat transaksi Anda tetap tersimpan untuk keperluan administrasi.',
            icon: 'success',
            confirmButtonColor: '#ff4a4a',
            confirmButtonText: 'Selesai',
            background: '#1a1a2e',
            color: '#fff'
        }).then((result) => {
            window.location = 'index.php';
        });
    </script>
</body>
</html>

<?php
} else {
    echo "Terjadi kesalahan sistem: " . mysqli_error($conn);
}
?>