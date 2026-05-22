<?php 
// Hanya jalankan session_start jika belum dimulai oleh index.php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}

// Kosongkan session
$_SESSION = [];

// Hancurkan session
session_destroy();

// Gunakan JavaScript untuk redirect agar tidak error "Headers already sent"
echo "<script>
    alert('Logout Berhasil!');
    window.location.href = 'index.php?hal=pages-login';
</script>";

exit;
?>