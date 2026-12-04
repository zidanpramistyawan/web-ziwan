<?php
session_start();
include 'koneksi.php';

// Pastikan ada nomor invoice yang diklik
if (!isset($_GET['nomor'])) {
    header("location:riwayat.php");
    exit;
}

$no_invoice = mysqli_real_escape_string($conn, $_GET['nomor']);
$username_login = $_SESSION['username'];

// Ambil data detail transaksi dari database
$query = "SELECT t.*, u.username, p.nama_item, g.nama_game, m.nama_metode 
          FROM transaksi t
          JOIN users u ON t.id_user = u.id_user
          JOIN produk p ON t.id_produk = p.id_produk
          JOIN games g ON p.id_game = g.id_game
          JOIN metode_pembayaran m ON t.id_metode = m.id_metode
          WHERE t.invoice = '$no_invoice'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan atau invoice bukan milik user ini
if (!$data || $data['username'] != $username_login) {
    echo "<script>alert('Invoice tidak valid!'); window.location='riwayat.php';</script>";
    exit;
}

// --- SETUP LINK WHATSAPP ---
$no_wa_admin = ""; // GANTI DENGAN NOMOR WA KAMU (Gunakan awalan 62)
$pesan_wa = "Halo Admin Zidan! 🌟\n\nSaya ingin konfirmasi pembayaran untuk:\nNo. Invoice: *" . $data['invoice'] . "*\nGame: " . $data['nama_game'] . "\nItem: " . $data['nama_item'] . "\nTotal Transfer: *Rp " . number_format($data['total_bayar'], 0, ',', '.') . "*\n\nMohon segera diproses ya! Terima kasih.";
$link_wa = "https://wa.me/" . $no_wa_admin . "?text=" . urlencode($pesan_wa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice <?= $data['invoice']; ?> - ZIWAN</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Courier New', Courier, monospace; }
        body { 
            background: #0f2027; color: #fff; min-height: 100vh; 
            display: flex; justify-content: center; align-items: center; padding: 20px;
        }
        
        .struk-container {
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px);
            border: 1px dashed rgba(0, 210, 255, 0.5); border-radius: 10px;
            width: 100%; max-width: 400px; padding: 30px;
            box-shadow: 0 0 20px rgba(0, 210, 255, 0.2);
        }
        
        .header { text-align: center; margin-bottom: 20px; border-bottom: 1px dashed #00d2ff; padding-bottom: 15px; }
        .header h2 { color: #00d2ff; font-family: 'Segoe UI', Tahoma, sans-serif; letter-spacing: 2px;}
        .header p { font-size: 0.9rem; color: #aaa; }
        
        .info-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.95rem; }
        .info-row span.label { color: #aaa; }
        .info-row span.value { color: #fff; font-weight: bold; text-align: right; }
        
        .divider { border-bottom: 1px dashed #00d2ff; margin: 15px 0; }
        .total { font-size: 1.2rem; color: #ffd700; }
        
        .status {
            text-align: center; margin-top: 20px; padding: 10px;
            border-radius: 5px; font-weight: bold; font-family: 'Segoe UI', Tahoma, sans-serif;
        }
        .bg-sukses { background: rgba(0, 255, 0, 0.1); color: #00ff00; border: 1px solid #00ff00; }
        .bg-pending { background: rgba(255, 170, 0, 0.1); color: #ffaa00; border: 1px solid #ffaa00; }
        
        /* Tombol WhatsApp */
        .btn-wa {
            display: block; background: #25D366; color: #fff; padding: 12px;
            text-align: center; text-decoration: none; font-family: 'Segoe UI', Tahoma, sans-serif;
            font-weight: bold; border-radius: 8px; margin-top: 20px; transition: 0.3s;
        }
        .btn-wa:hover { background: #128C7E; box-shadow: 0 5px 15px rgba(37, 211, 102, 0.4); }

        .btn-kembali {
            display: block; text-align: center; margin-top: 15px;
            color: #00d2ff; text-decoration: none; font-family: 'Segoe UI', Tahoma, sans-serif; font-size: 0.9rem;
        }
        .btn-kembali:hover { color: #fff; }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

<div class="struk-container">
    <div class="header">
        <h2>ZIWAN STORE</h2>
        <p>Tanda Bukti Transaksi Digital</p>
    </div>

    <div class="info-row">
        <span class="label">No. Invoice</span>
        <span class="value"><?= $data['invoice']; ?></span>
    </div>
    <div class="info-row">
        <span class="label">Tanggal</span>
        <span class="value"><?= date('d M Y, H:i', strtotime($data['tanggal_transaksi'])); ?> WIB</span>
    </div>
    <div class="info-row">
        <span class="label">Pembeli</span>
        <span class="value"><?= $data['username']; ?></span>
    </div>

    <div class="divider"></div>

    <div class="info-row">
        <span class="label">Game</span>
        <span class="value"><?= $data['nama_game']; ?></span>
    </div>
    <div class="info-row">
        <span class="label">Item</span>
        <span class="value" style="color: #00d2ff;"><?= $data['nama_item']; ?></span>
    </div>
    <div class="info-row">
        <span class="label">Target ID</span>
        <span class="value"><?= $data['target_id']; ?></span>
    </div>
    <div class="info-row">
        <span class="label">Metode Bayar</span>
        <span class="value"><?= $data['nama_metode']; ?></span>
    </div>

    <div class="divider"></div>

    <div class="info-row total">
        <span class="label" style="color: #ffd700;">TOTAL</span>
        <span class="value">Rp <?= number_format($data['total_bayar'], 0, ',', '.'); ?></span>
    </div>

    <?php $class_status = ($data['status_pesanan'] == 'Sukses') ? 'bg-sukses' : 'bg-pending'; ?>
    <div class="status <?= $class_status; ?>">
        STATUS: <?= strtoupper($data['status_pesanan']); ?>
    </div>

    <!-- Tombol WA hanya muncul jika statusnya masih Pending -->
    <?php if ($data['status_pesanan'] == 'Pending'): ?>
        <a href="<?= $link_wa; ?>" class="btn-wa" target="_blank">💬 Konfirmasi via WhatsApp</a>
    <?php endif; ?>

    <a href="riwayat.php" class="btn-kembali">← Kembali ke Riwayat</a>
</div>

</body>
</html>
