<?php
// Proteksi halaman - hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak!',
            text: 'Hanya Admin yang dapat menghapus peminjaman.'
        }).then(() => {
            window.location = 'index.php?hal=peminjaman';
        });
    </script>";
    exit;
}

// Validasi parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'ID peminjaman tidak ditemukan.'
        }).then(() => {
            window.location = 'index.php?hal=peminjaman';
        });
    </script>";
    exit;
}

$id_peminjaman = mysqli_real_escape_string($koneksi, $_GET['id']);

// Hapus data peminjaman
$sql = "DELETE FROM peminjaman WHERE id_peminjaman='$id_peminjaman'";

if (mysqli_query($koneksi, $sql)) {
    echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data peminjaman berhasil dihapus.'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = 'index.php?hal=peminjaman';
            }
        });
    </script>
    ";
} else {
    echo "
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Error: " . mysqli_error($koneksi) . "'
        }).then(() => {
            window.location = 'index.php?hal=peminjaman';
        });
    </script>
    ";
}
?>
