<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Ambil id_user dari database untuk mencocokkan pesanan
$username = mysqli_real_escape_string($conn, $_SESSION['username']);
$query_user = mysqli_query($conn, "SELECT id_user FROM users WHERE username = '$username'");
$data_user = mysqli_fetch_assoc($query_user);
$id_user = $data_user['id_user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - ZIWAN</title>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { 
            background: #0f2027; color: #fff; min-height: 100vh; 
            background-image: radial-gradient(white, rgba(255,255,255,.1) 2px, transparent 40px);
            background-size: 550px 550px; opacity: 0.9;
        }
        
        /* CSS Navigasi Atas */
        nav { 
            display: flex; justify-content: space-between; align-items: center; 
            padding: 20px 50px; background: rgba(255, 255, 255, 0.05); 
            backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); 
            margin-bottom: 30px;
        }
        .logo { font-size: 1.8rem; font-weight: bold; color: #00d2ff; text-shadow: 0 0 10px #00d2ff; }
        .menu a { color: #fff; text-decoration: none; margin-left: 20px; font-weight: 500; transition: 0.3s; }
        .menu a:hover { color: #ffd700; }

        .container { max-width: 1000px; margin: 0 auto; padding: 0 20px 40px 20px;}
        h2 { color: #00d2ff; text-align: center; margin-bottom: 30px; }
        
        /* Tabel Glassmorphism */
        .table-wrapper {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(0, 210, 255, 0.2);
            padding: 20px;
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { color: #ffd700; border-bottom: 2px solid rgba(255, 255, 255, 0.1); padding: 15px; }
        td { padding: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        tr:hover td { background: rgba(255, 255, 255, 0.02); }
        
        .status-pending { color: #ffaa00; font-weight: bold; background: rgba(255, 170, 0, 0.1); padding: 5px 10px; border-radius: 5px;}
        .status-sukses { color: #00ff00; font-weight: bold; background: rgba(0, 255, 0, 0.1); padding: 5px 10px; border-radius: 5px;}
        .btn-kembali { color: #00d2ff; text-decoration: none; display: inline-block; margin-bottom: 20px; transition: 0.3s;}
        .btn-kembali:hover { color: #fff; text-shadow: 0 0 8px #00d2ff; }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

    <nav>
        <div class="logo">ZIWAN ✨</div>
        <div class="menu">
            <a href="index.php">Home</a>
            <a href="katalog.php">🎮 Katalog Game</a>
            <a href="riwayat.php" style="color: #ffd700; border-bottom: 2px solid #ffd700; padding-bottom: 5px;">🛒 Pesanan Saya</a>
            
            <?php if (isset($_SESSION['username'])): ?>
                <span style="margin-left: 20px; color: #00d2ff;">Halo, <?= $_SESSION['username']; ?></span>
                
                <a href="profil.php" style="margin-left: 20px; font-weight: bold;">👤 Profil Saya</a>
                
                <a href="logout.php" style="color: #ff4a4a; margin-left: 15px;">Keluar</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <a href="katalog.php" class="btn-kembali">← Kembali ke Katalog Game</a>
        <h2>Daftar Pesanan Saya</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Detail Item</th>
                        <th>Target ID</th>
                        <th>Metode Pembayaran</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT t.*, p.nama_item, g.nama_game, m.nama_metode 
                              FROM transaksi t
                              JOIN produk p ON t.id_produk = p.id_produk
                              JOIN games g ON p.id_game = g.id_game
                              JOIN metode_pembayaran m ON t.id_metode = m.id_metode
                              WHERE t.id_user = '$id_user' 
                              ORDER BY t.tanggal_transaksi DESC";
                    
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_class = ($row['status_pesanan'] == 'Sukses') ? 'status-sukses' : 'status-pending';
                            ?>
                            <tr>
                                <td>
                                     <a href="invoice.php?nomor=<?= $row['invoice']; ?>" style="color: #00d2ff; text-decoration: none; font-weight: bold; border-bottom: 1px dashed #00d2ff;">
                                         <?= $row['invoice']; ?>
                                    </a>
                                </td>
                                <td><span style="color:#00d2ff;"><?= $row['nama_game']; ?></span><br><small><?= $row['nama_item']; ?></small></td>
                                <td><?= htmlspecialchars($row['target_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= $row['nama_metode']; ?></td>
                                <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                <td><span class="<?= $status_class; ?>"><?= $row['status_pesanan']; ?></span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; color:#aaa;'>Belum ada riwayat pesanan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>