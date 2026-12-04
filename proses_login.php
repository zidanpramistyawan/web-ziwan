<?php
session_start();
include 'koneksi.php';

// Fungsi bantuan untuk menampilkan SweetAlert2 agar kode rapi dan seragam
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
            }).then((result) => {
                window.location = '$location';
            });
        </script>
    </body>
    </html>
    ";
    exit;
}

// --- PROSES DAFTAR (REGISTER) ---
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        tampilkanAlert('Gagal Daftar!', 'Username sudah terdaftar! Gunakan nama lain.', 'warning', 'login.php', '#ffaa00');
    }

    $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($conn, $query)) {
        // Jika mendaftar dari proses order, otomatis login dan langsung selesaikan orderannya
        if (isset($_SESSION['pending_order'])) {
            $_SESSION['id_user'] = mysqli_insert_id($conn);
            $_SESSION['username'] = $username;
            tampilkanAlert('Pendaftaran Sukses!', 'Akun berhasil dibuat! Melanjutkan pesananmu sekarang...', 'success', 'proses_order.php');
        } else {
            tampilkanAlert('Pendaftaran Sukses!', 'Akun berhasil dibuat! Silakan Masuk (Login).', 'success', 'login.php');
        }
    } else {
        tampilkanAlert('Gagal!', 'Terjadi kesalahan sistem: ' . mysqli_error($conn), 'error', 'login.php', '#ff4a4a');
    }
}

// --- PROSES MASUK (LOGIN) ---
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND status_akun='Aktif'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        if (password_verify($password, $data['password'])) {
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['username'] = $data['username'];
            
            $nama_aman = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');

            // Cek apakah ada pesanan tertunda sebelum login
            if (isset($_SESSION['pending_order'])) {
                tampilkanAlert('Login Berhasil!', 'Selamat datang, ' . $nama_aman . '! Pesananmu sedang dilanjutkan otomatis.', 'success', 'proses_order.php');
            } else {
                tampilkanAlert('Login Berhasil!', 'Selamat datang kembali, ' . $nama_aman . '!', 'success', 'index.php');
            }
        } else {
            tampilkanAlert('Login Gagal!', 'Password kamu salah!', 'error', 'login.php', '#ff4a4a');
        }
    } else {
        tampilkanAlert('Login Ditolak!', 'Username tidak ditemukan atau akun telah dihapus.', 'error', 'login.php', '#ff4a4a');
    }
}
?>
