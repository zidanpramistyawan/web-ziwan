<?php
session_start();
include 'koneksi.php';

// Proteksi halaman hanya untuk admin
if (!isset($_SESSION['admin_username'])) {
    header("location:login_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Transaksi - Admin ZIWAN</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #0a0f16; color: #fff; min-height: 100vh; padding: 30px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 20px; }
        .header h1 { color: #ff4a4a; }
        .btn-logout { background: transparent; border: 1px solid #ff4a4a; color: #ff4a4a; padding: 10px 20px; border-radius: 8px; text-decoration: none; transition: 0.3s; }
        .btn-logout:hover { background: #ff4a4a; color: #fff; }
        .btn-back { background: transparent; border: 1px solid #00d2ff; color: #00d2ff; padding: 10px 20px; border-radius: 8px; text-decoration: none; transition: 0.3s; margin-right: 15px; }
        .btn-back:hover { background: #00d2ff; color: #000; font-weight: bold; }

        .toolbar { display: flex; justify-content: space-between; margin-bottom: 20px; background: rgba(255,255,255,0.02); padding: 15px; border-radius: 10px; border: 1px solid rgba(0, 210, 255, 0.2); }
        .toolbar form { display: flex; gap: 10px; width: 100%; align-items: center; }
        .toolbar input, .toolbar select { padding: 10px; border-radius: 5px; border: 1px solid #0f3460; background: rgba(0,0,0,0.3); color: #fff; }
        .toolbar input { flex-grow: 1; }
        .toolbar button { background: #00d2ff; color: #000; font-weight: bold; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; transition: 0.3s; }
        .toolbar button:hover { background: #ffd700; }

        .table-container { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 20px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 15px; border-bottom: 2px solid rgba(255,74,74,0.5); color: #ff4a4a; font-weight: bold; }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); color: #ccc; }
        tr:hover td { background: rgba(255,255,255,0.05); }

        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; }
        .status-pending { background: rgba(255, 170, 0, 0.2); color: #ffaa00; }
        .status-sukses { background: rgba(0, 255, 136, 0.2); color: #00ff88; }
        
        .badge-user-aktif { background: #28a745; color: #fff; padding: 3px 8px; border-radius: 5px; font-size: 0.75rem; margin-left: 5px; font-weight: bold;}
        .badge-user-hapus { background: #dc3545; color: #fff; padding: 3px 8px; border-radius: 5px; font-size: 0.75rem; margin-left: 5px; font-weight: bold;}

        .link-invoice { color: #00d2ff; font-weight: bold; text-decoration: none; transition: 0.3s; border-bottom: 1px dashed #00d2ff; }
        .link-invoice:hover { color: #ffd700; border-bottom-color: #ffd700; }

        /* Modal Box */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); display: flex; justify-content: center; align-items: center; z-index: 1000; }
        .modal-box { background: #16213e; padding: 30px; border-radius: 15px; border: 1px solid #00d2ff; width: 100%; max-width: 500px; box-shadow: 0 10px 30px rgba(0, 210, 255, 0.2); }
        .modal-box h2 { color: #ffd700; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 10px; }
        .modal-box p { margin-bottom: 10px; font-size: 1.05rem; }
        .modal-box span { color: #aaa; display: inline-block; width: 130px; }
        .btn-close { display: block; text-align: center; background: #ff4a4a; color: #fff; padding: 10px; text-decoration: none; border-radius: 8px; margin-top: 20px; font-weight: bold; }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

    <?php
    if (isset($_GET['detail'])) {
        $inv_detail = mysqli_real_escape_string($conn, $_GET['detail']);
        // Query ditambah u.status_akun untuk mendeteksi Soft Delete
        $q_detail = mysqli_query($conn, "SELECT t.*, u.username, u.status_akun, u.id_user as cek_user, p.nama_item, g.nama_game, m.nama_metode 
                                         FROM transaksi t 
                                         LEFT JOIN users u ON t.id_user = u.id_user 
                                         LEFT JOIN produk p ON t.id_produk = p.id_produk 
                                         LEFT JOIN games g ON p.id_game = g.id_game
                                         LEFT JOIN metode_pembayaran m ON t.id_metode = m.id_metode
                                         WHERE t.invoice = '$inv_detail'");
        
        if (mysqli_num_rows($q_detail) > 0) {
            $det = mysqli_fetch_assoc($q_detail);
            
            // Logika Gabungan: Soft Delete (status_akun) & Hard Delete (cek_user kosong)
            if ($det['status_akun'] == 'Terhapus' || empty($det['cek_user'])) {
                $nama_user = "<span style='color:#ff4a4a;'>Akun Terhapus / Hilang</span>";
            } else {
                $nama_user = htmlspecialchars($det['username'], ENT_QUOTES, 'UTF-8') . " <span class='badge-user-aktif'>Aktif</span>";
            }
            ?>
            <div class="modal-overlay">
                <div class="modal-box">
                    <h2>🧾 Detail Arsip Invoice</h2>
                    <p><span>No. Invoice</span> : <strong style="color: #00d2ff;"><?= $det['invoice']; ?></strong></p>
                    <p><span>Tanggal</span> : <?= $det['tanggal_transaksi']; ?></p>
                    <p><span>Pembeli</span> : <?= $nama_user; ?></p>
                    <p><span>Layanan</span> : <strong style="color: #ffd700;"><?= $det['nama_game'] ?? 'Game Terhapus'; ?></strong></p>
                    <p><span>Item / Nominal</span> : <?= $det['nama_item'] ?? 'Item Terhapus'; ?></p>
                    <p><span>Target ID</span> : <strong style="background: rgba(255,0,0,0.2); padding: 2px 5px;"><?= htmlspecialchars($det['target_id'], ENT_QUOTES, 'UTF-8'); ?></strong></p>
                    <p><span>Metode Bayar</span> : <?= $det['nama_metode'] ?? 'Sistem Lama'; ?></p>
                    <p><span>Total Bayar</span> : <strong style="color: #00ff00;">Rp <?= number_format($det['total_bayar'], 0, ',', '.'); ?></strong></p>
                    <p><span>Status Pesanan</span> : <strong><?= $det['status_pesanan']; ?></strong></p>
                    
                    <a href="transaksi_maintenance.php" class="btn-close">Tutup Detail</a>
                </div>
            </div>
            <?php
        }
    }
    ?>

    <div class="header">
        <div>
            <h1>Dashboard Maintenance Transaksi</h1>
            <p style="color: #aaa; margin-top: 5px;">Buku Besar: Memantau seluruh arsip transaksi permanen</p>
        </div>
        <div>
            <a href="kelola_member.php" class="btn-back" style="border-color: #ffd700; color: #ffd700;">👥 Kelola Member</a>
            <a href="admin.php" class="btn-back">← Kembali ke Admin</a>
            <a href="logout_admin.php" class="btn-logout">Keluar (Admin)</a>
        </div>
    </div>

    <div class="toolbar">
        <form method="GET" action="transaksi_maintenance.php">
            <input type="text" name="cari_invoice" placeholder="🔍 Cari Nomor Invoice atau Target ID..." value="<?= isset($_GET['cari_invoice']) ? htmlspecialchars($_GET['cari_invoice'], ENT_QUOTES, 'UTF-8') : '' ?>">
            <select name="filter_status">
                <option value="">Semua Status</option>
                <option value="Sukses" <?= (isset($_GET['filter_status']) && $_GET['filter_status'] == 'Sukses') ? 'selected' : '' ?>>Sukses</option>
                <option value="Pending" <?= (isset($_GET['filter_status']) && $_GET['filter_status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
            </select>
            <button type="submit">Filter & Cari</button>
            <a href="transaksi_maintenance.php" style="padding: 10px 15px; background: rgba(255,255,255,0.1); color: #fff; text-decoration: none; border-radius: 5px;">Reset</a>
            
            <a href="cetak_laporan.php" target="_blank" style="background: #28a745; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-left: auto;">📄 Cetak Laporan PDF</a>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Status Pembeli</th>
                    <th>Target ID</th>
                    <th>Produk / Layanan</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Logika pencarian cerdas
                $kondisi = "WHERE 1=1";
                if (!empty($_GET['cari_invoice'])) {
                    $cari = mysqli_real_escape_string($conn, $_GET['cari_invoice']);
                    $kondisi .= " AND (t.invoice LIKE '%$cari%' OR t.target_id LIKE '%$cari%')";
                }
                if (!empty($_GET['filter_status'])) {
                    $status = mysqli_real_escape_string($conn, $_GET['filter_status']);
                    $kondisi .= " AND t.status_pesanan = '$status'";
                }

                // Query ditambah u.status_akun
                $query_trx = mysqli_query($conn, "
                    SELECT t.*, u.username, u.status_akun, u.id_user as cek_user, p.nama_item 
                    FROM transaksi t 
                    LEFT JOIN users u ON t.id_user = u.id_user 
                    LEFT JOIN produk p ON t.id_produk = p.id_produk 
                    $kondisi
                    ORDER BY t.invoice DESC
                ");

                if (mysqli_num_rows($query_trx) > 0) {
                    while($row = mysqli_fetch_assoc($query_trx)) {
                ?>
                <tr>
                    <td><a href="transaksi_maintenance.php?detail=<?= $row['invoice']; ?>" class="link-invoice"><?= $row['invoice']; ?></a></td>
                    <td>
                        <?php 
                        // Deteksi 100% akurat: Cek dari status_akun (Soft Delete) dan cek_user (Hard Delete)
                        if ($row['status_akun'] == 'Terhapus' || empty($row['cek_user'])) {
                            echo "<span style='color:#aaa; font-style:italic;'>User Anonim</span> <span class='badge-user-hapus'>Terhapus</span>";
                        } else {
                            echo htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') . " <span class='badge-user-aktif'>Aktif</span>";
                        }
                        ?>
                    </td>
                    <td><?= htmlspecialchars($row['target_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= !empty($row['nama_item']) ? $row['nama_item'] : '<span style="color:#ffaa00;">Item Terhapus</span>'; ?></td>
                    <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                    <td>
                        <?php if($row['status_pesanan'] == 'Pending'): ?>
                            <span class="status-badge status-pending">Pending</span>
                        <?php else: ?>
                            <span class="status-badge status-sukses"><?= $row['status_pesanan']; ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center; padding:30px;'>Pencarian / Data transaksi tidak ditemukan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>