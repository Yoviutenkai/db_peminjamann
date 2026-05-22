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

// Handle delete pelanggan
if (isset($_GET['id'])) {
    $id_pelanggan = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $sql = "DELETE FROM pelanggan WHERE id_pelanggan = '$id_pelanggan'";
    
    if (mysqli_query($koneksi, $sql)) {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Pelanggan berhasil dihapus.'
            }).then(() => {
                window.location = 'index.php?hal=pelanggan';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Error: " . mysqli_error($koneksi) . "'
            }).then(() => {
                window.location = 'index.php?hal=pelanggan';
            });
        </script>";
    }
} else {
    // Redirect jika tidak ada id
    header("Location: index.php?hal=pelanggan");
    exit;
}
?>
