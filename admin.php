<?php
session_start();

// Gembok Keamanan: Cek apakah admin sudah login!
// (Pastikan di file login_admin.php kamu mengeset session 'admin_username' atau sesuaikan namanya)
if (!isset($_SESSION['admin_username'])) {
    echo "<script>alert('Akses Ditolak! Silakan login terlebih dahulu.'); window.location='login_admin.php';</script>";
    exit;
}

include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ZIWAN</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #1a1a2e; color: #fff; padding: 40px; }
        h1 { color: #ffd700; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: #16213e; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #0f3460; }
        th { background: #0f3460; color: #00d2ff; }
        .btn-sukses { 
            background: #00ff00; color: #000; padding: 8px 12px; 
            text-decoration: none; font-weight: bold; border-radius: 5px; 
        }
        .btn-sukses:hover { background: #00cc00; }
        .status-pending { color: #ffaa00; font-weight: bold; }
        .status-sukses { color: #00ff00; font-weight: bold; }
        .btn-home { color: #fff; text-decoration: none; display: inline-block; margin-bottom: 20px; }
        .btn-logout { background: #ff4a4a; color: #fff; padding: 5px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; float: right; }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

    <div class="nav-admin" style="margin-bottom: 20px;">
        <a href="index.php" class="btn-home" style="margin-right: 20px; margin-bottom: 0;">← Ke Beranda Utama</a>
        <a href="kelola_game.php" class="btn-home" style="color: #00d2ff; font-weight: bold; margin-right: 20px; margin-bottom: 0;">🎮 Kelola Layanan</a>
        <a href="kelola_produk.php" class="btn-home" style="color: #ffd700; font-weight: bold; margin-right: 20px; margin-bottom: 0;">💰 Kelola Harga</a>
        <a href="transaksi_maintenance.php" class="btn-home" style="color: #ffaa00; font-weight: bold; margin-bottom: 0;">🔧 Maintenance Transaksi</a>
        <a href="logout_admin.php" class="btn-logout">🚪 Logout</a>
    </div>

    <h1>🛠️ Dashboard Admin ZIWAN</h1>
    <p style="margin-bottom: 20px; color: #aaa;">Daftar semua pesanan pelanggan yang masuk:</p>

    <table>
        <thead>
            <tr>
                <th>Invoice</th>
                <th>User/Pembeli</th>
                <th>Game & Item</th>
                <th>Target ID</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Aksi Admin</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT t.*, u.username, p.nama_item, g.nama_game, m.nama_metode 
                      FROM transaksi t
                      JOIN users u ON t.id_user = u.id_user
                      JOIN produk p ON t.id_produk = p.id_produk
                      JOIN games g ON p.id_game = g.id_game
                      JOIN metode_pembayaran m ON t.id_metode = m.id_metode
                      ORDER BY t.tanggal_transaksi DESC";
            
            $result = mysqli_query($conn, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                $status_class = ($row['status_pesanan'] == 'Sukses') ? 'status-sukses' : 'status-pending';
                ?>
                <tr>
                    <td><?= $row['invoice']; ?></td>
                    <td><strong style="color:#00d2ff;"><?= htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                    <td><?= htmlspecialchars($row['nama_game'], ENT_QUOTES, 'UTF-8'); ?> - <?= htmlspecialchars($row['nama_item'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td style="background:rgba(255,0,0,0.2); font-weight:bold;"><?= htmlspecialchars($row['target_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= $row['nama_metode']; ?></td>
                    <td class="<?= $status_class; ?>"><?= $row['status_pesanan']; ?></td>
                    <td>
                        <?php if($row['status_pesanan'] == 'Pending'): ?>
                            <a href="proses_admin.php?selesai=<?= $row['id_transaksi']; ?>" class="btn-sukses" onclick="return confirm('Proses pesanan ini menjadi Sukses?')">✔ Selesaikan</a>
                        <?php else: ?>
                            <span style="color: #aaa;">Selesai</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>

</body>
</html>