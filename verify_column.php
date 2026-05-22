<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'sewa_alat_camping';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    echo "❌ Koneksi gagal: " . $mysqli->connect_error;
    exit;
}

$check = $mysqli->query("SELECT COUNT(*) AS cnt FROM information_schema.COLUMNS \
    WHERE TABLE_SCHEMA = '{$db}' AND TABLE_NAME = 'peminjaman' AND COLUMN_NAME = 'catatan_kondisi'");
$row = $check->fetch_assoc();

if ($row['cnt'] > 0) {
    echo "✅ Kolom catatan_kondisi sudah ada di tabel peminjaman!";
} else {
    echo "❌ Kolom catatan_kondisi masih belum ada. Coba jalankan migration lagi.";
}

$mysqli->close();
?>