<?php
// Proteksi halaman - hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak!',
            text: 'Hanya Admin yang dapat menghapus pengguna.'
        }).then(() => {
            window.location = 'index.php?hal=user';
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
            text: 'ID pengguna tidak ditemukan.'
        }).then(() => {
            window.location = 'index.php?hal=user';
        });
    </script>";
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

$sql = "DELETE FROM user WHERE id_user='$id'";

if (mysqli_query($koneksi, $sql)) {
    echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data pengguna berhasil dihapus.'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = 'index.php?hal=user';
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
            window.location = 'index.php?hal=user';
        });
    </script>
    ";
}
?>
