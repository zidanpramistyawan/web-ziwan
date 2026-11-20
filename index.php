<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZIWAN - Portal Top Up Game</title>
    
    <!-- 1. PASANG MESIN SWEETALERT2 DI SINI -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { 
            background: radial-gradient(circle at top, #0f2027, #203a43, #2c5364); 
            color: #fff; min-height: 100vh; position: relative; overflow-x: hidden;
        }
        body::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background-image: radial-gradient(white, rgba(255,255,255,.2) 2px, transparent 40px),
                              radial-gradient(white, rgba(255,255,255,.15) 1px, transparent 30px);
            background-size: 550px 550px, 350px 350px; opacity: 0.4; z-index: -1;
        }

        /* Navigasi */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 50px; background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .logo { font-size: 1.8rem; font-weight: bold; color: #00d2ff; text-shadow: 0 0 10px #00d2ff; }
        .menu a { color: #fff; text-decoration: none; margin-left: 20px; font-weight: 500; transition: 0.3s; }
        .menu a:hover { color: #ffd700; }
        
        /* Menu Aktif */
        .menu a.active { color: #00d2ff; border-bottom: 2px solid #00d2ff; padding-bottom: 5px; }

        /* Hero Section */
        .hero { text-align: center; padding: 100px 20px; }
        .hero h1 { font-size: 3.5rem; margin-bottom: 20px; color: #fff; text-shadow: 0 0 20px rgba(0, 210, 255, 0.5); }
        .hero p { font-size: 1.2rem; color: #ccc; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto; }
        .btn-cta {
            display: inline-block; background: linear-gradient(45deg, #00d2ff, #3a7bd5);
            color: #fff; font-size: 1.2rem; font-weight: bold; padding: 15px 40px;
            border-radius: 30px; text-decoration: none; box-shadow: 0 10px 20px rgba(0, 210, 255, 0.4);
            transition: 0.3s;
        }
        .btn-cta:hover { transform: translateY(-5px); box-shadow: 0 15px 25px rgba(0, 210, 255, 0.6); }

        /* Fitur Section */
        .features { display: flex; justify-content: center; gap: 30px; padding: 50px 20px; flex-wrap: wrap; }
        .feature-card {
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px;
            padding: 30px; text-align: center; width: 300px;
        }
        .feature-icon { font-size: 3rem; margin-bottom: 15px; }
        .feature-card h3 { color: #ffd700; margin-bottom: 10px; }
        .feature-card p { color: #aaa; font-size: 0.9rem; }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

    <nav>
        <div class="logo">ZIWAN ✨</div>
        <div class="menu">
            <a href="index.php" class="active">Home</a>
            <a href="katalog.php">🎮 Katalog Game</a>
            <a href="riwayat.php" style="color: #ffd700;">🛒 Pesanan Saya</a>
            
            <?php if (isset($_SESSION['username'])): ?>
                <span style="margin-left: 20px; color: #00d2ff;">Halo, <?= $_SESSION['username']; ?></span>
                
                <a href="profil.php" style="margin-left: 20px; font-weight: bold;">👤 Profil Saya</a>
    
                <a href="logout.php" style="color: #ff4a4a; margin-left: 15px;">Keluar</a>
            <?php else: ?>
                <a href="login.php" style="border: 1px solid #00d2ff; padding: 8px 15px; border-radius: 20px;">Masuk / Daftar</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="hero">
        <h1>Level Up Permainanmu!</h1>
        <p>Top up diamond, UC, dan kredit game favoritmu dengan harga termurah, proses otomatis, dan 100% aman terpercaya di ZIWAN.</p>
        <a href="katalog.php" class="btn-cta">Top Up Sekarang 🚀</a>
    </div>

    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3>Proses Instan</h3>
            <p>Tidak perlu menunggu lama. Item langsung masuk ke akunmu dalam hitungan detik setelah pembayaran.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💸</div>
            <h3>Harga Terbaik</h3>
            <p>Dapatkan harga yang lebih murah dibandingkan tempat lain. Lebih hemat untuk mabar setiap hari!</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🛡️</div>
            <h3>100% Aman</h3>
            <p>Transaksi dilindungi sistem keamanan ketat. Privasi ID dan akun game kamu adalah prioritas kami.</p>
        </div>
    </div>

    <!-- 3. TAMBAHKAN SCRIPT ANIMASI DI BAGIAN BAWAH -->
    <script>
        function konfirmasiHapus(event) {
            // Mencegah link agar tidak langsung berpindah halaman
            event.preventDefault(); 
            
            // Mengambil alamat link tujuannya (hapus_akun.php)
            const urlTujuan = event.currentTarget.getAttribute('href'); 

            // Memanggil kotak peringatan SweetAlert2
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Semua riwayat pesanan Anda akan ikut terhapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff4a4a', // Warna merah untuk tombol hapus
                cancelButtonColor: '#00d2ff', // Warna biru untuk tombol batal
                confirmButtonText: 'Ya, Hapus Permanen!',
                cancelButtonText: 'Batal',
                background: '#1a1a2e', // Warna kotak peringatan (gelap)
                color: '#fff' // Warna teks putih
            }).then((result) => {
                // Jika tombol "Ya, Hapus" diklik, barulah pindah ke halaman hapus_akun.php
                if (result.isConfirmed) {
                    window.location.href = urlTujuan; 
                }
            })
        }
    </script>

</body>
</html>