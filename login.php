<?php
session_start();
// Kalau user sudah login, tidak usah ke halaman login lagi, langsung ke index
if (isset($_SESSION['username'])) {
    header("location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk / Daftar - ZIWAN</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { 
            background: #0f2027; color: #fff; min-height: 100vh; 
            display: flex; justify-content: center; align-items: center;
            background-image: radial-gradient(white, rgba(255,255,255,.1) 2px, transparent 40px);
            background-size: 550px 550px; opacity: 0.9;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 210, 255, 0.3); border-radius: 15px;
            padding: 40px; width: 100%; max-width: 400px; text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .login-container h2 { color: #00d2ff; margin-bottom: 20px; font-size: 2rem; }
        .login-container p { margin-bottom: 20px; color: #aaa; }
        input {
            width: 100%; padding: 15px; margin-bottom: 15px; border-radius: 8px;
            border: 1px solid #ccc; background: rgba(255,255,255,0.1); color: white; font-size: 1rem;
        }
        button {
            width: 100%; padding: 15px; border: none; border-radius: 8px;
            font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        .btn-login { background: #00d2ff; color: #000; margin-bottom: 10px; }
        .btn-login:hover { background: #ffd700; }
        .btn-register { background: transparent; color: #00d2ff; border: 1px solid #00d2ff; }
        .btn-register:hover { background: rgba(0, 210, 255, 0.1); }
        .btn-home { display: block; margin-top: 20px; color: #ccc; text-decoration: none; font-size: 0.9rem; }
        .btn-home:hover { color: #fff; }
        
        /* Menyembunyikan form daftar di awal */
        #form-register { display: none; }
    </style>
    <link rel="stylesheet" href="responsive.css">
</head>
<body>

<div class="login-container">
    <h2>ZIWAN ⭐</h2>
    <?php if (isset($_SESSION['pending_order'])): ?>
        <div style="background: rgba(0, 210, 255, 0.15); border: 1px solid #00d2ff; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 0.9rem; color: #00d2ff;">
            🛒 Pesananmu tersimpan sementara. Silakan <strong>Masuk</strong> atau <strong>Daftar</strong> untuk langsung melanjutkan ke pembayaran.
        </div>
    <?php endif; ?>

    <!-- FORM LOGIN -->
    <div id="form-login">
        <p>Silakan masuk ke akun kamu</p>
        <form action="proses_login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn-login">Masuk</button>
        </form>
        <button onclick="toggleForm()" class="btn-register">Belum punya akun? Daftar</button>
    </div>

    <!-- FORM DAFTAR -->
    <div id="form-register">
        <p>Buat akun baru kamu</p>
        <form action="proses_login.php" method="POST">
            <input type="text" name="username" placeholder="Buat Username Baru" required>
            <input type="password" name="password" placeholder="Buat Password Baru" required>
            <button type="submit" name="register" class="btn-login">Daftar Sekarang</button>
        </form>
        <button onclick="toggleForm()" class="btn-register">Sudah punya akun? Masuk</button>
    </div>

    <a href="katalog.php" class="btn-home">← Kembali ke Katalog Game</a>
</div>

<script>
    // Script sederhana untuk ganti-gantian nampilin form Login / Daftar
    function toggleForm() {
        var loginForm = document.getElementById('form-login');
        var registerForm = document.getElementById('form-register');
        
        if (loginForm.style.display === 'none') {
            loginForm.style.display = 'block';
            registerForm.style.display = 'none';
        } else {
            loginForm.style.display = 'none';
            registerForm.style.display = 'block';
        }
    }
</script>

</body>
</html>
