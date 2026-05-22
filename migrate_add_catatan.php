<?php
// One-shot migration: safe add of `catatan_kondisi` column to peminjaman
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'sewa_alat_camping';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    echo "Koneksi gagal: " . $mysqli->connect_error;
    exit;
}

$check = $mysqli->query("SELECT COUNT(*) AS cnt FROM information_schema.COLUMNS \
    WHERE TABLE_SCHEMA = '{$db}' AND TABLE_NAME = 'peminjaman' AND COLUMN_NAME = 'catatan_kondisi'");
$row = $check->fetch_assoc();

if ($row['cnt'] > 0) {
    echo "Kolom catatan_kondisi sudah ada. Tidak ada yang diubah.";
    exit;
}

$sql = "ALTER TABLE peminjaman ADD COLUMN catatan_kondisi TEXT AFTER status";
if ($mysqli->query($sql)) {
    echo "Berhasil menambahkan kolom catatan_kondisi ke tabel peminjaman.";
} else {
    echo "Gagal menambahkan kolom: " . $mysqli->error;
}

$mysqli->close();
?>