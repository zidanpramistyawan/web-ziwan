<?php
session_start();
include 'koneksi.php';

// Jika admin sudah login, langsung arahkan ke halaman dashboard utama admin
if (isset($_SESSION['admin_username'])) {
    header("location:admin.php");
    exit;
}

$tampilkan_alert = false;
$status_sukses = false;

if (isset($_POST['login_admin'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek ke tabel admin
    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username' AND password = '$password'");
    
    if (mysqli_num_rows($query) === 1) {
        // Nama session diubah menjadi 'admin_username' agar cocok dengan gembok di file lain
        $_SESSION['admin_username'] = $username;
        $tampilkan_alert = true;
        $status_sukses = true;
    } else {
        $tampilkan_alert = true;
        $status_sukses = false;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - ZIWAN</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { 
            background: #0a0f16; color: #fff; min-height: 100vh; 
            display: flex; justify-content: center; align-items: center;
        }
        .login-container {
            background: rgba(20, 30, 48, 0.8); border: 1px solid rgba(255, 74, 74, 0.3);
            border-radius: 15px; padding: 40px; width: 100%; max-width: 400px; text-align: center;
            box-shadow: 0 10px 40px rgba(255, 74, 74, 0.1);
        }
        .login-container h2 { color: #ff4a4a; margin-bottom: 10px; font-size: 2rem; }
        .login-container p { color: #aaa; margin-bottom: 25px; }
        input {
            width: 100%; padding: 15px; margin-bottom: 15px; border-radius: 8px;
            border: 1px solid rgba(255, 74, 74, 0.4); background: rgba(0, 0, 0, 0.3); color: white;
        }
        button {
            width: 100%; padding: 15px; background: linear-gradient(45deg, #ff4a4a, #c0392b);
            color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        button:hover { background: linear-gradient(45deg, #c0392b, #ff4a4a); box-shadow: 0 0 15px rgba(255, 74, 74, 0.5); }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

<div class="login-container">
    <h2>PORTAL ADMIN</h2>
    <p>ZIWAN Control Panel</p> <form action="" method="POST">
        <input type="text" name="username" placeholder="Username Admin" required autocomplete="off">
        <input type="password" name="password" placeholder="Password Admin" required>
        <button type="submit" name="login_admin">Akses Sistem</button>
    </form>
    
    <a href="index.php" style="display: block; margin-top: 20px; color: #777; text-decoration: none;">← Kembali ke Web Utama</a>
</div>

<?php if ($tampilkan_alert): ?>
<script>
    Swal.fire({
        title: '<?= $status_sukses ? "Akses Diterima!" : "Akses Ditolak!" ?>',
        text: '<?= $status_sukses ? "Selamat datang, Administrator." : "Username atau Password admin salah." ?>',
        icon: '<?= $status_sukses ? "success" : "error" ?>',
        confirmButtonColor: '#ff4a4a',
        background: '#1a1a2e',
        color: '#fff'
    }).then(() => {
        // Arahkan ke admin.php jika sukses, bukan lagi ke transaksi_maintenance.php
        window.location = '<?= $status_sukses ? "admin.php" : "login_admin.php" ?>';
    });
</script>
<?php endif; ?>

</body>
</html>