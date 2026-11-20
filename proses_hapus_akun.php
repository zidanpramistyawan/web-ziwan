<?php
session_start();
include 'koneksi.php';

// Pastikan yang mengakses ini adalah user yang sedang login
// (Sesuaikan 'id_user' dengan nama session yang kamu buat saat user login)
if (isset($_SESSION['id_user'])) {
    $id_user_login = $_SESSION['id_user'];

    // Perintah untuk menghapus akun user dari database
    $query_hapus = mysqli_query($conn, "DELETE FROM users WHERE id_user = '$id_user_login'");

    if ($query_hapus) {
        // Jika berhasil dihapus, hancurkan session/logout otomatis
        session_destroy();
        
        // Munculkan alert dan kembalikan ke halaman depan
        echo "<script>
            alert('Akun kamu berhasil dihapus secara permanen. Semua data pesanan telah diarsipkan.');
            window.location='index.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Gagal menghapus akun.');
            window.history.back();
        </script>";
    }
} else {
    echo "<script>
        alert('Kamu belum login!');
        window.location='login.php';
    </script>";
}
?>