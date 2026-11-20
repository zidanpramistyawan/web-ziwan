<?php
session_start();
// Menghapus semua sesi / kunci masuk
session_destroy();

// Memunculkan pesan dan mengarahkan kembali ke halaman login
echo "<script>
    alert('Anda telah berhasil logout!');
    window.location='login_admin.php';
</script>";
exit;
?>