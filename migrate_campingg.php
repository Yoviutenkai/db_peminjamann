<?php
// Migration untuk database sewa_alat_campingg (yang sebenarnya digunakan)
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'sewa_alat_campingg';  // database yang sebenarnya

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    echo "❌ Koneksi gagal ke database '{$db}': " . $mysqli->connect_error;
    exit;
}

// Cek apakah kolom catatan_kondisi sudah ada
$check = $mysqli->query("SELECT COUNT(*) AS cnt FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = '{$db}' AND TABLE_NAME = 'peminjaman' AND COLUMN_NAME = 'catatan_kondisi'");
$row = $check->fetch_assoc();

if ($row['cnt'] > 0) {
    echo "✅ Kolom catatan_kondisi sudah ada di tabel peminjaman (database: {$db})";
} else {
    // Tambahkan kolom
    $sql = "ALTER TABLE peminjaman ADD COLUMN catatan_kondisi TEXT AFTER status";
    if ($mysqli->query($sql)) {
        echo "✅ Berhasil menambahkan kolom catatan_kondisi ke tabel peminjaman (database: {$db})";
    } else {
        echo "❌ Gagal menambahkan kolom: " . $mysqli->error;
    }
}

$mysqli->close();
?>