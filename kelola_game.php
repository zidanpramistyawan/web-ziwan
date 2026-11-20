<?php
session_start();
if (!isset($_SESSION['admin_username'])) { header("Location: login_admin.php"); exit; }
include 'koneksi.php';

// --- PROSES TAMBAH, EDIT, NONAKTIF, AKTIF (Tetap sama seperti aslimu) ---
if (isset($_POST['tambah_game'])) {
    $nama_game = $_POST['nama_game']; $developer = $_POST['developer'];
    $kategori = $_POST['kategori']; $label_input = $_POST['label_input']; 
    $query = "INSERT INTO games (nama_game, developer, kategori, label_input, status) VALUES ('$nama_game', '$developer', '$kategori', '$label_input', 'aktif')";
    if (mysqli_query($conn, $query)) { echo "<script>alert('Berhasil!'); window.location='kelola_game.php';</script>"; }
}
if (isset($_POST['simpan_edit'])) {
    $id_game = $_POST['id_game']; $nama_game = $_POST['nama_game'];
    $developer = $_POST['developer']; $kategori = $_POST['kategori']; $label_input = $_POST['label_input']; 
    $query = "UPDATE games SET nama_game='$nama_game', developer='$developer', kategori='$kategori', label_input='$label_input' WHERE id_game='$id_game'";
    if (mysqli_query($conn, $query)) { echo "<script>alert('Diperbarui!'); window.location='kelola_game.php';</script>"; }
}
if (isset($_GET['nonaktifkan'])) {
    $id_game = $_GET['nonaktifkan']; mysqli_query($conn, "UPDATE games SET status = 'nonaktif' WHERE id_game = '$id_game'");
    header("Location: kelola_game.php");
}
if (isset($_GET['aktifkan'])) {
    $id_game = $_GET['aktifkan']; mysqli_query($conn, "UPDATE games SET status = 'aktif' WHERE id_game = '$id_game'");
    header("Location: kelola_game.php");
}

$is_edit = false;
if (isset($_GET['edit'])) {
    $is_edit = true; $id_edit = $_GET['edit'];
    $query_edit = mysqli_query($conn, "SELECT * FROM games WHERE id_game = '$id_edit'");
    $data_edit = mysqli_fetch_assoc($query_edit);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Layanan - Admin ZIWAN</title>
    <style>
        /* CSS Sama seperti aslimu */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #1a1a2e; color: #fff; padding: 40px; }
        h1, h2 { color: #ffd700; margin-bottom: 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .form-container { background: rgba(255, 255, 255, 0.05); padding: 25px; border-radius: 10px; border: 1px solid rgba(0, 210, 255, 0.3); margin-bottom: 30px; }
        .form-edit { border-color: #ffd700; background: rgba(255, 215, 0, 0.05); }
        input, select { width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #0f3460; background: rgba(0,0,0,0.2); color: #fff; font-size: 1rem; }
        button { background: #00d2ff; color: #000; font-weight: bold; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; transition: 0.3s; }
        button:hover { background: #ffd700; }
        table { width: 100%; border-collapse: collapse; background: #16213e; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #0f3460; }
        th { background: #0f3460; color: #00d2ff; }
        .btn-hapus { background: #ff4a4a; color: #fff; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 0.9rem; margin-right: 5px; }
        .btn-aktif { background: #28a745; color: #fff; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 0.9rem; }
        .btn-edit { background: #ffc107; color: #000; padding: 8px 12px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 0.9rem; margin-right: 5px; }
        .badge-aktif { color: #28a745; font-weight: bold; }
        .badge-nonaktif { color: #ff4a4a; font-weight: bold; }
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
        <a href="kelola_produk.php" style="color:#ffd700;">💰 Kelola Harga</a>
        <a href="transaksi_maintenance.php" style="color:#ffaa00;">🔧 Maintenance</a>
        <a href="logout_admin.php" style="color:#ff4a4a; float:right;">🚪 Logout</a>
    </div>

    <h1>🛠️ Kelola Katalog ZIWAN</h1>

    <div class="form-container <?= $is_edit ? 'form-edit' : '' ?>">
        <h2><?= $is_edit ? '✏️ Edit Layanan' : '+ Tambah Layanan Baru' ?></h2>
        <form action="kelola_game.php" method="POST">
            <?php if ($is_edit) { ?><input type="hidden" name="id_game" value="<?= $data_edit['id_game']; ?>"><?php } ?>
            <input type="text" name="nama_game" placeholder="Nama Layanan" value="<?= $is_edit ? $data_edit['nama_game'] : ''; ?>" required>
            <input type="text" name="developer" placeholder="Provider" value="<?= $is_edit ? $data_edit['developer'] : ''; ?>" required>
            <select name="kategori" required>
                <option value="">Pilih Kategori</option>
                <option value="Game" <?= ($is_edit && $data_edit['kategori'] == 'Game') ? 'selected' : ''; ?>>Game</option>
                <option value="Pulsa" <?= ($is_edit && $data_edit['kategori'] == 'Pulsa') ? 'selected' : ''; ?>>Pulsa / Data</option>
                <option value="Streaming" <?= ($is_edit && $data_edit['kategori'] == 'Streaming') ? 'selected' : ''; ?>>Streaming App</option>
                <option value="Lainnya" <?= ($is_edit && $data_edit['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
            </select>
            <input type="text" name="label_input" placeholder="Label Kolom Input" value="<?= $is_edit ? $data_edit['label_input'] : ''; ?>" required>
            <?php if ($is_edit) { ?>
                <button type="submit" name="simpan_edit">💾 Simpan Perubahan</button>
                <a href="kelola_game.php" style="color: #fff; margin-left: 15px; text-decoration: none;">Batal</a>
            <?php } else { ?>
                <button type="submit" name="tambah_game">+ Tambahkan Layanan</button>
            <?php } ?>
        </form>
    </div>

    <div class="filter-box">
        <h2>Daftar Layanan</h2>
        <form method="GET" action="kelola_game.php">
            <select name="filter_kategori" onchange="this.form.submit()">
                <option value="">-- Semua Kategori --</option>
                <option value="Game" <?= (isset($_GET['filter_kategori']) && $_GET['filter_kategori'] == 'Game') ? 'selected' : '' ?>>Game</option>
                <option value="Pulsa" <?= (isset($_GET['filter_kategori']) && $_GET['filter_kategori'] == 'Pulsa') ? 'selected' : '' ?>>Pulsa / Data</option>
                <option value="Streaming" <?= (isset($_GET['filter_kategori']) && $_GET['filter_kategori'] == 'Streaming') ? 'selected' : '' ?>>Streaming App</option>
                <option value="Lainnya" <?= (isset($_GET['filter_kategori']) && $_GET['filter_kategori'] == 'Lainnya') ? 'selected' : '' ?>>Lainnya</option>
            </select>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Menangkap perintah Filter
            $where_kategori = "";
            if(isset($_GET['filter_kategori']) && $_GET['filter_kategori'] != ""){
                $kategori_pilihan = $_GET['filter_kategori'];
                $where_kategori = "WHERE kategori = '$kategori_pilihan'";
            }

            $query = mysqli_query($conn, "SELECT * FROM games $where_kategori ORDER BY id_game DESC");
            while ($row = mysqli_fetch_assoc($query)) {
                $status_class = ($row['status'] == 'aktif') ? 'badge-aktif' : 'badge-nonaktif';
                ?>
                <tr>
                    <td><strong><?= $row['nama_game']; ?></strong></td>
                    <td><?= $row['kategori']; ?></td>
                    <td class="<?= $status_class ?>"><?= strtoupper($row['status']); ?></td>
                    <td>
                        <a href="kelola_game.php?edit=<?= $row['id_game']; ?>" class="btn-edit">Edit</a>
                        <?php if ($row['status'] == 'aktif') { ?>
                            <a href="kelola_game.php?nonaktifkan=<?= $row['id_game']; ?>" class="btn-hapus" onclick="return confirm('Nonaktifkan layanan ini?')">Nonaktifkan</a>
                        <?php } else { ?>
                            <a href="kelola_game.php?aktifkan=<?= $row['id_game']; ?>" class="btn-aktif">Aktifkan Lagi</a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>