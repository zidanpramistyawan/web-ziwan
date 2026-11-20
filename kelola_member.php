<?php
session_start();
if (!isset($_SESSION['admin_username'])) { header("Location: login_admin.php"); exit; }
include 'koneksi.php';

// Fitur untuk Mengaktifkan kembali akun yang Terhapus (Restore)
if (isset($_GET['aktifkan'])) {
    $id_user = $_GET['aktifkan'];
    mysqli_query($conn, "UPDATE users SET status_akun = 'Aktif' WHERE id_user = '$id_user'");
    echo "<script>alert('Akun berhasil diaktifkan kembali!'); window.location='kelola_member.php';</script>";
}

// Fitur untuk Menghapus Paksa (Soft Delete oleh Admin)
if (isset($_GET['hapus'])) {
    $id_user = $_GET['hapus'];
    mysqli_query($conn, "UPDATE users SET status_akun = 'Terhapus' WHERE id_user = '$id_user'");
    echo "<script>alert('Akun berhasil dinonaktifkan!'); window.location='kelola_member.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Member - Admin ZIWAN</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #1a1a2e; color: #fff; padding: 40px; }
        h1 { color: #ffd700; margin-bottom: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; background: #16213e; border-radius: 10px; overflow: hidden; margin-bottom: 40px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #0f3460; }
        th { background: #0f3460; color: #00d2ff; }
        .btn-hapus { background: #ff4a4a; color: #fff; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-aktif { background: #28a745; color: #fff; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .badge-aktif { color: #28a745; font-weight: bold; }
        .badge-hapus { color: #ff4a4a; font-weight: bold; }
        .nav-admin { margin-bottom: 20px; }
        .nav-admin a { color: #00d2ff; text-decoration: none; margin-right: 20px; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <div class="nav-admin">
        <a href="admin.php">← Pesanan Masuk</a>
        <a href="kelola_game.php">🎮 Layanan</a>
        <a href="kelola_produk.php">💰 Harga</a>
        <a href="transaksi_maintenance.php" style="color:#ffaa00;">🔧 Maintenance</a>
        <a href="logout_admin.php" style="color:#ff4a4a; float:right;">🚪 Logout</a>
    </div>

    <h1>👥 Kelola Data Member ZIWAN</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Tanggal Mendaftar</th>
                <th>Status Akun</th>
                <th>Aksi Admin</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Memanggil semua data member (kecuali admin)
            $query = mysqli_query($conn, "SELECT * FROM users WHERE role = 'member' ORDER BY id_user DESC");
            if (mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td style="color:#aaa;">#<?= $row['id_user']; ?></td>
                        <td><strong style="color: #00d2ff;"><?= $row['username']; ?></strong></td>
                        <td><?= $row['created_at']; ?></td>
                        <td>
                            <?php if ($row['status_akun'] == 'Aktif') { ?>
                                <span class="badge-aktif">Aktif</span>
                            <?php } else { ?>
                                <span class="badge-hapus">Terhapus</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if ($row['status_akun'] == 'Aktif') { ?>
                                <a href="kelola_member.php?hapus=<?= $row['id_user']; ?>" class="btn-hapus" onclick="return confirm('Nonaktifkan akun ini?')">Nonaktifkan</a>
                            <?php } else { ?>
                                <a href="kelola_member.php?aktifkan=<?= $row['id_user']; ?>" class="btn-aktif">Aktifkan Kembali</a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } 
            } else { echo "<tr><td colspan='5' style='text-align:center;'>Belum ada member yang mendaftar.</td></tr>"; }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>