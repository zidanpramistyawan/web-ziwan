<?php
session_start();
if (!isset($_SESSION['admin_username'])) { header("Location: login_admin.php"); exit; }
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi ZIWAN</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { padding: 40px; background: #fff; color: #000; }
        .header-laporan { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #000; padding-bottom: 10px; }
        .header-laporan h1 { font-size: 24px; margin-bottom: 5px; }
        .header-laporan p { color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #f2f2f2; }
        .total-pendapatan { text-align: right; font-size: 18px; font-weight: bold; margin-top: 20px; }
        
        /* Menyembunyikan elemen saat proses cetak PDF berjalan */
        @media print {
            .btn-cetak { display: none; }
        }
        
        .btn-cetak { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px; font-weight: bold; }

        @media screen and (max-width: 768px) {
            body { padding: 15px; }
            .header-laporan h1 { font-size: 18px; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
            .total-pendapatan { font-size: 15px; text-align: left; }
        }
    </style>
</head>
<body>

    <button class="btn-cetak" onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button>

    <div class="header-laporan">
        <h1>LAPORAN TRANSAKSI - ZIWAN STORE</h1>
        <p>Dicetak pada: <?= date('d-m-Y H:i:s'); ?> WIB</p>
        <p>Admin Bertugas: <?= htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Invoice</th>
                <th>Pembeli</th>
                <th>Produk Layanan</th>
                <th>Total Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_uang = 0;
            // Mengambil semua transaksi, diurutkan dari yang terbaru
            $query = mysqli_query($conn, "
                SELECT t.*, u.username, p.nama_item 
                FROM transaksi t 
                LEFT JOIN users u ON t.id_user = u.id_user 
                LEFT JOIN produk p ON t.id_produk = p.id_produk
                ORDER BY t.tanggal_transaksi DESC
            ");

            if (mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_assoc($query)) {
                    // Menjumlahkan total pendapatan HANYA untuk pesanan yang SUKSES
                    if($row['status_pesanan'] == 'Sukses') {
                        $total_uang += $row['total_bayar'];
                    }
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= date('d-m-Y', strtotime($row['tanggal_transaksi'])); ?></td>
                <td><?= $row['invoice']; ?></td>
                <td><?= $row['username'] ? htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') : 'User Terhapus'; ?></td>
                <td><?= $row['nama_item'] ? htmlspecialchars($row['nama_item'], ENT_QUOTES, 'UTF-8') : 'Item Terhapus'; ?></td>
                <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                <td><?= $row['status_pesanan']; ?></td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Belum ada transaksi.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="total-pendapatan">
        Total Pendapatan (Status Sukses): Rp <?= number_format($total_uang, 0, ',', '.'); ?>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>

</body>
</html>
