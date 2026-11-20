<?php
session_start();
if (!isset($_SESSION['admin_username'])) { header("Location: login_admin.php"); exit; }
include 'koneksi.php';

// --- PROSES TAMBAH, EDIT, SEMBUNYIKAN (Tetap sama) ---
if (isset($_POST['tambah_produk'])) {
    $id_game = $_POST['id_game']; $nama_item = $_POST['nama_item']; $harga = $_POST['harga'];
    $query = "INSERT INTO produk (id_game, nama_item, harga) VALUES ('$id_game', '$nama_item', '$harga')";
    if (mysqli_query($conn, $query)) { echo "<script>alert('Berhasil ditambahkan!'); window.location='kelola_produk.php';</script>"; }
}
if (isset($_POST['simpan_edit'])) {
    $id_produk = $_POST['id_produk']; $id_game = $_POST['id_game']; $nama_item = $_POST['nama_item']; $harga = $_POST['harga'];
    $query = "UPDATE produk SET id_game='$id_game', nama_item='$nama_item', harga='$harga' WHERE id_produk='$id_produk'";
    if (mysqli_query($conn, $query)) { echo "<script>alert('Perubahan harga berhasil disimpan!'); window.location='kelola_produk.php';</script>"; }
}
if (isset($_GET['hapus'])) {
    $id_produk = $_GET['hapus']; mysqli_query($conn, "UPDATE produk SET status_produk = 'Nonaktif' WHERE id_produk = '$id_produk'");
    header("Location: kelola_produk.php");
}
if (isset($_GET['aktifkan'])) {
    $id_produk = $_GET['aktifkan']; mysqli_query($conn, "UPDATE produk SET status_produk = 'Aktif' WHERE id_produk = '$id_produk'");
    header("Location: kelola_produk.php");
}

$is_edit = false;
if (isset($_GET['edit'])) {
    $is_edit = true; $id_edit = $_GET['edit'];
    $query_edit = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = '$id_edit'");
    $data_edit = mysqli_fetch_assoc($query_edit);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Harga & Nominal - Admin ZIWAN</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #1a1a2e; color: #fff; padding: 40px; }
        h1, h2 { color: #ffd700; margin-bottom: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .form-container { background: rgba(255, 255, 255, 0.05); padding: 25px; border-radius: 10px; border: 1px solid rgba(0, 210, 255, 0.3); margin-bottom: 30px; }
        .form-edit { border-color: #ffd700; background: rgba(255, 215, 0, 0.05); }
        input, select { width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #0f3460; background: rgba(0,0,0,0.2); color: #fff; font-size: 1rem; }
        button { background: #00d2ff; color: #000; font-weight: bold; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; transition: 0.3s; }
        button:hover { background: #ffd700; }
        table { width: 100%; border-collapse: collapse; background: #16213e; border-radius: 10px; overflow: hidden; margin-bottom: 40px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #0f3460; }
        th { background: #0f3460; color: #00d2ff; }
        .btn-edit { background: #ffc107; color: #000; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-right: 5px; display: inline-block;}
        .btn-hapus { background: #ffaa00; color: #000; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;}
        .btn-aktif { background: #25D366; color: #fff; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;}
        .nav-admin { margin-bottom: 20px; }
        .nav-admin a { color: #00d2ff; text-decoration: none; margin-right: 20px; font-weight: bold; }
        .filter-box { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .filter-box select { width: auto; margin-bottom: 0; }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>
<div class="container">
    <div class="nav-admin">
        <a href="admin.php">← Pesanan Masuk</a>
        <a href="kelola_game.php" style="color: #00d2ff;">🎮 Kelola Layanan</a>
        <a href="transaksi_maintenance.php" style="color:#ffaa00;">🔧 Maintenance</a>
        <a href="logout_admin.php" style="color:#ff4a4a; float:right;">🚪 Logout</a>
    </div>

    <h1>💰 Kelola Harga & Nominal</h1>

    <div class="form-container <?= $is_edit ? 'form-edit' : '' ?>">
        <h2><?= $is_edit ? '✏️ Edit Harga & Nominal' : 'Tambah Pilihan Nominal Baru' ?></h2>
        <form action="kelola_produk.php" method="POST">
            <?php if ($is_edit) { ?><input type="hidden" name="id_produk" value="<?= $data_edit['id_produk']; ?>"><?php } ?>
            <select name="id_game" required>
                <option value="">-- Pilih Judul Layanan --</option>
                <?php
                $q_game = mysqli_query($conn, "SELECT * FROM games ORDER BY nama_game ASC");
                while ($g = mysqli_fetch_assoc($q_game)) {
                    $selected = ($is_edit && $data_edit['id_game'] == $g['id_game']) ? 'selected' : '';
                    echo "<option value='".$g['id_game']."' $selected>".$g['nama_game']." (".$g['kategori'].")</option>";
                }
                ?>
            </select>
            <input type="text" name="nama_item" placeholder="Nama Nominal (Contoh: 50 Diamond)" value="<?= $is_edit ? $data_edit['nama_item'] : ''; ?>" required>
            <input type="number" name="harga" placeholder="Harga Jual (Contoh: 15000)" value="<?= $is_edit ? $data_edit['harga'] : ''; ?>" required>
            <?php if ($is_edit) { ?>
                <button type="submit" name="simpan_edit">💾 Simpan Perubahan</button>
                <a href="kelola_produk.php" style="color: #fff; margin-left: 15px; text-decoration: none;">Batal</a>
            <?php } else { ?>
                <button type="submit" name="tambah_produk">+ Tambahkan ke Etalase</button>
            <?php } ?>
        </form>
    </div>

    <!-- FITUR FILTER GAME -->
    <div class="filter-box">
        <h2>Daftar Harga & Nominal Saat Ini (Aktif)</h2>
        <form method="GET" action="kelola_produk.php">
            <select name="filter_game" onchange="this.form.submit()">
                <option value="">-- Semua Layanan --</option>
                <?php
                $q_filter = mysqli_query($conn, "SELECT * FROM games ORDER BY nama_game ASC");
                while ($f = mysqli_fetch_assoc($q_filter)) {
                    $sel = (isset($_GET['filter_game']) && $_GET['filter_game'] == $f['id_game']) ? 'selected' : '';
                    echo "<option value='".$f['id_game']."' $sel>".$f['nama_game']."</option>";
                }
                ?>
            </select>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Layanan / Game</th>
                <th>Nama Nominal / Paket</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Menangkap Filter Game
            $where_game = "";
            if(isset($_GET['filter_game']) && $_GET['filter_game'] != ""){
                $id_game_filter = $_GET['filter_game'];
                $where_game = " AND p.id_game = '$id_game_filter' ";
            }

            $query_aktif = mysqli_query($conn, "SELECT p.*, g.nama_game FROM produk p JOIN games g ON p.id_game = g.id_game WHERE (p.status_produk = 'Aktif' OR p.status_produk IS NULL) $where_game ORDER BY g.nama_game ASC, p.harga ASC");
            while ($row = mysqli_fetch_assoc($query_aktif)) { ?>
                <tr>
                    <td style="color: #00d2ff;"><strong><?= $row['nama_game']; ?></strong></td>
                    <td><?= $row['nama_item']; ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="kelola_produk.php?edit=<?= $row['id_produk']; ?>" class="btn-edit">Edit</a>
                        <a href="kelola_produk.php?hapus=<?= $row['id_produk']; ?>" class="btn-hapus" onclick="return confirm('Sembunyikan nominal ini?')">Sembunyikan</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <h2 style="color: #ffaa00;">Gudang Arsip (Disembunyikan)</h2>
    <table style="opacity: 0.8;">
        <thead>
            <tr>
                <th>Layanan / Game</th>
                <th>Nama Nominal</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_nonaktif = mysqli_query($conn, "SELECT p.*, g.nama_game FROM produk p JOIN games g ON p.id_game = g.id_game WHERE p.status_produk = 'Nonaktif' $where_game ORDER BY g.nama_game ASC, p.harga ASC");
            if (mysqli_num_rows($query_nonaktif) > 0) {
                while ($row = mysqli_fetch_assoc($query_nonaktif)) { ?>
                    <tr>
                        <td style="color: #ffaa00;"><strong><?= $row['nama_game']; ?></strong></td>
                        <td><strike><?= $row['nama_item']; ?></strike></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><a href="kelola_produk.php?aktifkan=<?= $row['id_produk']; ?>" class="btn-aktif">Tampilkan Lagi</a></td>
                    </tr>
                <?php }
            } else { echo "<tr><td colspan='4' style='text-align:center; color:#aaa;'>Belum ada barang yang disembunyikan.</td></tr>"; }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>