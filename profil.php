<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

$username = $_SESSION['username'];
$query_user = mysqli_query($conn, "SELECT id_user FROM users WHERE username = '$username'");
$data_user = mysqli_fetch_assoc($query_user);
$id_user = $data_user['id_user'];

// Menghitung total transaksi user ini
$query_trx = mysqli_query($conn, "SELECT COUNT(*) as total_order FROM transaksi WHERE id_user = '$id_user'");
$data_trx = mysqli_fetch_assoc($query_trx);
$total_order = $data_trx['total_order'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - ZIWAN</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { 
            background: #0f2027; color: #fff; min-height: 100vh; 
            background-image: radial-gradient(white, rgba(255,255,255,.1) 2px, transparent 40px);
            background-size: 550px 550px; opacity: 0.9;
        }
        
        nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 50px; background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); }
        .logo { font-size: 1.8rem; font-weight: bold; color: #00d2ff; text-shadow: 0 0 10px #00d2ff; }
        .menu a { color: #fff; text-decoration: none; margin-left: 20px; font-weight: 500; transition: 0.3s; }
        .menu a:hover { color: #ffd700; }
        .menu a.active { color: #00d2ff; border-bottom: 2px solid #00d2ff; padding-bottom: 5px; }

        .container { max-width: 600px; margin: 50px auto; padding: 0 20px; }
        
        .profile-card {
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 210, 255, 0.3); border-radius: 15px;
            padding: 40px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .avatar {
            width: 100px; height: 100px; background: linear-gradient(45deg, #00d2ff, #3a7bd5);
            border-radius: 50%; margin: 0 auto 20px auto; display: flex; align-items: center;
            justify-content: center; font-size: 3rem; font-weight: bold; color: #fff;
            border: 4px solid rgba(255,255,255,0.2);
        }
        .profile-card h2 { color: #00d2ff; font-size: 2rem; margin-bottom: 5px; }
        .profile-card p { color: #ccc; margin-bottom: 30px; font-size: 1.1rem; }
        
        .stats {
            background: rgba(0, 0, 0, 0.2); padding: 15px; border-radius: 10px;
            margin-bottom: 30px; border: 1px solid rgba(255,255,255,0.1);
        }
        .stats h3 { color: #ffd700; font-size: 1.8rem; }
        .stats span { color: #aaa; font-size: 0.9rem; }

        .danger-zone {
            margin-top: 40px; padding-top: 20px; border-top: 1px dashed rgba(255, 74, 74, 0.5);
        }
        .danger-zone h4 { color: #ff4a4a; margin-bottom: 10px; }
        .danger-zone p { font-size: 0.9rem; color: #aaa; margin-bottom: 15px; }
        
        .btn-hapus {
            background: rgba(255, 74, 74, 0.1); color: #ff4a4a; border: 1px solid #ff4a4a;
            padding: 10px 20px; border-radius: 8px; cursor: pointer; transition: 0.3s; font-weight: bold; text-decoration: none; display: inline-block;
        }
        .btn-hapus:hover { background: #ff4a4a; color: #fff; box-shadow: 0 0 15px rgba(255, 74, 74, 0.5); }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

    <nav>
        <div class="logo">ZIWAN ✨</div>
        <div class="menu">
            <a href="index.php">Home</a>
            <a href="katalog.php">🎮 Katalog Game</a>
            <a href="riwayat.php">🛒 Pesanan Saya</a>
            <a href="profil.php" class="active" style="margin-left: 20px;">👤 Profil Saya</a>
            <a href="logout.php" style="color: #ff4a4a; margin-left: 15px;">Keluar</a>
        </div>
    </nav>

    <div class="container">
        <div class="profile-card">
            <div class="avatar"><?= strtoupper(substr($username, 0, 1)); ?></div>
            <h2><?= $username; ?></h2>
            <p>Member Resmi ZIWAN</p>

            <div class="stats">
                <h3><?= $total_order; ?></h3>
                <span>Total Transaksi Berhasil</span>
            </div>

            <div class="danger-zone">
                <h4>Zona Berbahaya</h4>
                <p>Tindakan di bawah ini tidak dapat dibatalkan. Semua data riwayat pesanan Anda akan hilang.</p>
                <a href="hapus_akun.php" class="btn-hapus" onclick="konfirmasiHapus(event)">Hapus Akun Permanen</a>
            </div>
        </div>
    </div>

    <script>
        function konfirmasiHapus(event) {
            event.preventDefault(); 
            const urlTujuan = event.currentTarget.getAttribute('href'); 
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Semua riwayat pesanan Anda akan ikut terhapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff4a4a',
                cancelButtonColor: '#00d2ff',
                confirmButtonText: 'Ya, Hapus Permanen!',
                cancelButtonText: 'Batal',
                background: '#1a1a2e',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) { window.location.href = urlTujuan; }
            })
        }
    </script>
</body>
</html>