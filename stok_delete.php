<?php
// Validasi parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'ID alat tidak ditemukan.'
        }).then(() => {
            window.location = 'index.php?hal=stok';
        });
    </script>";
    exit;
}

$id_alat = mysqli_real_escape_string($koneksi, $_GET['id']);

// Hapus data di tabel alat
$sql = "DELETE FROM alat WHERE id_alat='$id_alat'";

if (mysqli_query($koneksi, $sql)) {
    echo "
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data alat camping berhasil dihapus.'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = 'index.php?hal=stok';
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
            window.location = 'index.php?hal=stok';
        });
    </script>
    ";
}
?>
