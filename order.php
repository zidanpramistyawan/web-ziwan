<?php
session_start();
include 'koneksi.php';

// Menangkap ID game dari tombol yang diklik di halaman utama
if (!isset($_GET['id'])) {
    // Kalau tidak ada ID, kembalikan ke halaman utama
    header("location:index.php");
    exit;
}

$id_game = intval($_GET['id']);

// Mengambil data game dari database sesuai ID HANYA JIKA STATUSNYA AKTIF
$query_game = mysqli_query($conn, "SELECT * FROM games WHERE id_game = '$id_game' AND status = 'aktif'");
$game = mysqli_fetch_assoc($query_game);

if (!$game) {
    // Jika game tidak ditemukan ATAU statusnya nonaktif, kembalikan ke katalog dengan pesan peringatan
    echo "<script>alert('Maaf, layanan ini sedang tidak tersedia atau sudah dinonaktifkan.'); window.location='katalog.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Up <?= $game['nama_game']; ?> - ZIWAN</title>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body {
            background: #0f2027; color: #fff; min-height: 100vh; padding: 20px;
        }
        .container {
            max-width: 800px; margin: 0 auto;
        }
        .header-game {
            text-align: center; margin-bottom: 30px;
        }
        .header-game h1 { color: #00d2ff; }
        .card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 210, 255, 0.3);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .card h3 {
            margin-bottom: 15px; color: #ffd700;
        }
        input[type="text"] {
            width: 100%; padding: 12px; border-radius: 8px;
            border: 1px solid #ccc; background: rgba(255,255,255,0.1); color: white;
            font-size: 1rem;
        }
        .radio-group {
            display: flex; flex-direction: column; gap: 10px;
        }
        label {
            background: rgba(255, 255, 255, 0.1); padding: 15px;
            border-radius: 8px; cursor: pointer; border: 1px solid transparent;
            display: flex; align-items: center; gap: 10px; transition: 0.3s;
        }
        label:hover {
            border-color: #00d2ff; background: rgba(0, 210, 255, 0.1);
        }
        .btn-beli {
            background: #00d2ff; color: #000; font-weight: bold; font-size: 1.2rem;
            width: 100%; padding: 15px; border: none; border-radius: 8px;
            cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-beli:hover { background: #ffd700; }
        .btn-kembali {
            display: inline-block; color: #fff; text-decoration: none; margin-bottom: 20px;
        }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

<div class="container">
    <a href="katalog.php" class="btn-kembali">← Kembali ke Katalog Game</a>

    <div class="header-game">
        <h1>Top Up <?= $game['nama_game']; ?></h1>
        <p>Developer: <?= $game['developer']; ?> | Kategori: <?= $game['kategori']; ?></p>
    </div>

    <form id="formOrder" action="proses_order.php" method="POST">
        
        <input type="hidden" name="id_game" value="<?= $game['id_game']; ?>">
        <input type="hidden" name="pesan_sekarang" value="1">

        <div class="card">
            <h3>1. <?= isset($game['label_input']) && $game['label_input'] != '' ? $game['label_input'] : 'Masukkan Target / ID Game Kamu'; ?></h3>
            <input type="text" name="target_id" id="target_id" placeholder="<?= isset($game['label_input']) && $game['label_input'] != '' ? $game['label_input'] : 'Contoh: 1234567890'; ?>...">
        </div>

        <div class="card">
            <h3>2. Pilih Nominal Top Up</h3>
            <div class="radio-group">
                <?php
                // Memanggil daftar produk khusus untuk game ini saja dari database
                $query_produk = mysqli_query($conn, "SELECT * FROM produk WHERE id_game = '$id_game' AND status_produk = 'Aktif'");
                while($produk = mysqli_fetch_assoc($query_produk)) {
                ?>
                    <label>
                        <input type="radio" name="id_produk" value="<?= $produk['id_produk']; ?>">
                        <?= $produk['nama_item']; ?> - <strong>Rp <?= number_format($produk['harga'], 0, ',', '.'); ?></strong>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="card">
            <h3>3. Pilih Metode Pembayaran</h3>
            <div class="radio-group">
                <?php
                // Memanggil daftar metode pembayaran dari database
                $query_metode = mysqli_query($conn, "SELECT * FROM metode_pembayaran");
                while($metode = mysqli_fetch_assoc($query_metode)) {
                ?>
                    <label>
                        <input type="radio" name="id_metode" value="<?= $metode['id_metode']; ?>">
                        <?= $metode['nama_metode']; ?>
                    </label>
                <?php } ?>
            </div>
        </div>

        <button type="button" class="btn-beli" onclick="konfirmasiPesanan()">Pesan Sekarang</button>
    </form>
</div>

<script>
    function konfirmasiPesanan() {
        // Mengambil data dari form
        const targetId = document.getElementById('target_id').value;
        const produk = document.querySelector('input[name="id_produk"]:checked');
        const metode = document.querySelector('input[name="id_metode"]:checked');

        // 1. Peringatan jika ada form yang kosong
        if (!targetId || !produk || !metode) {
            Swal.fire({
                title: 'Data Belum Lengkap!',
                text: 'Pastikan Target ID, Nominal Top Up, dan Metode Pembayaran sudah dipilih semua.',
                icon: 'warning',
                confirmButtonColor: '#ffaa00',
                confirmButtonText: 'Oke, Saya Lengkapi',
                background: '#1a1a2e',
                color: '#fff'
            });
            return; // Hentikan proses jika kosong
        }

        // 2. Konfirmasi jika semua form sudah diisi
        Swal.fire({
            title: 'Konfirmasi Pesanan',
            text: 'Pastikan Target ID yang Anda masukkan sudah benar. Lanjutkan proses?',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#00d2ff',
            cancelButtonColor: '#ff4a4a',
            confirmButtonText: 'Ya, Lanjut Bayar!',
            cancelButtonText: 'Batal',
            background: '#1a1a2e',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                // Jika diklik Ya, jalankan perintah submit form
                document.getElementById('formOrder').submit();
            }
        });
    }
</script>

</body>
</html>