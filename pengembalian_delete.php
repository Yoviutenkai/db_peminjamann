<?php
// Batasi akses hanya untuk admin dan petugas
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'petugas') {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Akses Ditolak!',
                text: 'Halaman ini hanya untuk admin dan petugas.'
            }).then(() => {
                window.location = 'index.php?hal=home';
            });
        </script>";
        exit;
    }
}

// Handle delete pengembalian
if (isset($_GET['id'])) {
    $id_pengembalian = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $sql = "DELETE FROM pengembalian WHERE id_pengembalian = '$id_pengembalian'";
    
    if (mysqli_query($koneksi, $sql)) {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data pengembalian berhasil dihapus.'
            }).then(() => {
                window.location = 'index.php?hal=pengembalian';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Error: " . mysqli_error($koneksi) . "'
            }).then(() => {
                window.location = 'index.php?hal=pengembalian';
            });
        </script>";
    }
} else {
    // Redirect jika tidak ada id
    header("Location: index.php?hal=pengembalian");
    exit;
}
?>
