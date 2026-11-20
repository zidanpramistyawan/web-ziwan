<?php
session_start();
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Layanan - ZIWAN</title>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: radial-gradient(circle at top, #0f2027, #203a43, #2c5364); color: #fff; min-height: 100vh; position: relative; }
        body::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-image: radial-gradient(white, rgba(255,255,255,.2) 2px, transparent 40px), radial-gradient(white, rgba(255,255,255,.15) 1px, transparent 30px); background-size: 550px 550px, 350px 350px; opacity: 0.4; z-index: -1; }
        
        nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 50px; background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); }
        .logo { font-size: 1.8rem; font-weight: bold; color: #00d2ff; text-shadow: 0 0 10px #00d2ff; }
        .menu a { color: #fff; text-decoration: none; margin-left: 20px; font-weight: 500; transition: 0.3s; }
        .menu a:hover { color: #ffd700; }
        .menu a.active { color: #00d2ff; border-bottom: 2px solid #00d2ff; padding-bottom: 5px; }

        .container { max-width: 1000px; margin: 40px auto; text-align: center; padding: 0 20px; }
        .container h1 { font-size: 2.5rem; margin-bottom: 10px; color: #fff; }
        .container p { color: #ccc; margin-bottom: 30px; }

        .search-box { display: flex; justify-content: center; margin-bottom: 20px; }
        .search-input { width: 100%; max-width: 400px; padding: 12px 20px; border: 1px solid #00d2ff; border-right: none; border-radius: 25px 0 0 25px; background: rgba(255, 255, 255, 0.1); color: #fff; font-size: 1rem; outline: none; }
        .search-btn { padding: 12px 25px; background: #00d2ff; color: #000; border: 1px solid #00d2ff; border-radius: 0 25px 25px 0; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .search-btn:hover { background: #ffd700; border-color: #ffd700; }

        .kategori-filter { display: flex; justify-content: center; flex-wrap: wrap; gap: 10px; margin-bottom: 40px; }
        .kategori-btn { background: rgba(255,255,255,0.05); color: #ccc; border: 1px solid rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 20px; text-decoration: none; font-size: 0.9rem; transition: 0.3s; }
        .kategori-btn:hover, .kategori-btn.active-kat { background: rgba(0, 210, 255, 0.2); color: #00d2ff; border-color: #00d2ff; }

        .game-grid { display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; }
        .game-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); border: 1px solid rgba(0, 210, 255, 0.3); border-radius: 15px; padding: 20px; width: 250px; text-align: center; transition: 0.3s; text-decoration: none; color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
        .game-card:hover { transform: translateY(-10px); border-color: #ffd700; box-shadow: 0 10px 25px rgba(255, 215, 0, 0.3); }
        .game-icon { width: 80px; height: 80px; background: linear-gradient(45deg, #00d2ff, #3a7bd5); border-radius: 50%; margin: 0 auto 15px auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold; color: #fff; border: 3px solid rgba(255,255,255,0.2); }
        .game-title { font-size: 1.2rem; font-weight: bold; margin-bottom: 5px; }
        .game-dev { font-size: 0.9rem; color: #aaa; }
        .not-found { width: 100%; color: #ff4a4a; font-size: 1.2rem; margin-top: 20px; }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

    <nav>
        <div class="logo">ZIWAN ✨</div>
        <div class="menu">
            <a href="index.php">Home</a>
            <a href="katalog.php" class="active">🎮 Katalog Layanan</a>
            <a href="riwayat.php">🛒 Pesanan Saya</a>
            <?php if (isset($_SESSION['username'])): ?>
                <span style="margin-left: 20px; color: #00d2ff;">Halo, <?= $_SESSION['username']; ?></span>
                <a href="profil.php" style="margin-left: 20px; font-weight: bold;">👤 Profil Saya</a>
                <a href="logout.php" style="color: #ff4a4a; margin-left: 15px;">Keluar</a>
            <?php else: ?>
                <a href="login.php" style="border: 1px solid #00d2ff; padding: 8px 15px; border-radius: 20px;">Masuk / Daftar</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <h1>Pilih Layanan Favoritmu</h1>
        <p>Silakan pilih kategori atau cari layanan di bawah ini untuk memulai transaksi.</p>

        <form action="katalog.php" method="GET" class="search-box">
            <input type="text" name="cari" class="search-input" placeholder="Ketik nama layanan di sini..." value="<?php if(isset($_GET['cari'])) { echo $_GET['cari']; } ?>">
            <button type="submit" class="search-btn">Cari</button>
        </form>

        <div class="kategori-filter">
            <a href="katalog.php" class="kategori-btn <?= (!isset($_GET['kat']) && !isset($_GET['cari'])) ? 'active-kat' : ''; ?>">Semua Layanan</a>
            <?php
            $query_kategori = mysqli_query($conn, "SELECT * FROM kategori");
            while($kat = mysqli_fetch_assoc($query_kategori)) {
                $active = (isset($_GET['kat']) && $_GET['kat'] == $kat['nama_kategori']) ? 'active-kat' : '';
                echo "<a href='katalog.php?kat={$kat['nama_kategori']}' class='kategori-btn {$active}'>{$kat['nama_kategori']}</a>";
            }
            ?>
        </div>

        <div class="game-grid">
            <?php
            if (isset($_GET['cari'])) {
                $kata_kunci = mysqli_real_escape_string($conn, $_GET['cari']);
                $query = mysqli_query($conn, "SELECT * FROM games WHERE nama_game LIKE '%$kata_kunci%' AND status = 'aktif'");
            } elseif (isset($_GET['kat'])) {
                $kategori_dipilih = mysqli_real_escape_string($conn, $_GET['kat']);
                $query = mysqli_query($conn, "SELECT * FROM games WHERE kategori = '$kategori_dipilih' AND status = 'aktif'");
            } else {
                $query = mysqli_query($conn, "SELECT * FROM games WHERE status = 'aktif'");
            }

            if (mysqli_num_rows($query) > 0) {
                while($data_game = mysqli_fetch_assoc($query)) {
                    $huruf_awal = strtoupper(substr($data_game['nama_game'], 0, 1));
            ?>
                    <a href="order.php?id=<?= $data_game['id_game']; ?>" class="game-card">
                        <div class="game-icon"><?= $huruf_awal; ?></div>
                        <div class="game-title"><?= $data_game['nama_game']; ?></div>
                        <div class="game-dev"><?= $data_game['developer']; ?></div>
                    </a>
            <?php 
                } 
            } else {
                echo "<div class='not-found'>Maaf, layanan tidak ditemukan atau sedang tidak tersedia.</div>";
            }
            ?>
        </div>
    </div>
</body>
</html>