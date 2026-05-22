<?php
session_start();

$koneksi = new mysqli("localhost", "root", "", "sewa_alat_campingg");

// Jika halaman login atau register atau admin login, tampilkan langsung tanpa layout utama
if (isset($_GET['hal']) && ($_GET['hal'] === 'pages-login' || $_GET['hal'] === 'pages-register' || $_GET['hal'] === 'pages-admin')) {
    if ($_GET['hal'] === 'pages-login') {
        include "pages-login.php";
    } else if ($_GET['hal'] === 'pages-register') {
        include "pages-register.php";
    } else if ($_GET['hal'] === 'pages-admin') {
        include "pages-admin.php";
    }
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>APP SEWA ALAT CAMPING</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .navbar-brand {
            font-weight: 600;
            letter-spacing: 1px;
        }
        .nav-link {
            font-weight: 400;
            transition: 0.3s;
        }
        .nav-link:hover {
            color: #ffc107 !important; /* Warna kuning saat hover agar lebih hidup */
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg bg-success shadow-sm" data-bs-theme="dark">
        <div class="container-fluid"> 
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample11"> 
                <span class="navbar-toggler-icon"></span> 
            </button>
            
            <div class="collapse navbar-collapse d-lg-flex" id="navbarsExample11"> 
                <a class="navbar-brand col-lg-3 me-0" href="?hal=home">🏕️ Sewa Alat Camping</a>
                
                <ul class="navbar-nav col-lg-6 justify-content-lg-center">
                    <li class="nav-item"> <a class="nav-link" href="?hal=home">Home</a> </li>
                    <li class="nav-item"> <a class="nav-link" href="?hal=stok">Produk</a> </li>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): // Jika yang login adalah Admin atau Petugas ?>
                        <li class="nav-item"> <a class="nav-link" href="?hal=pelanggan">Pelanggan</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="?hal=peminjaman">Peminjaman</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="?hal=pengembalian">Pengembalian</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="?hal=user">User</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="?hal=kategori">Kategori</a></li>

                    <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'petugas'): // MENU PETUGAS ?>
                        <li class="nav-item"> <a class="nav-link" href="?hal=peminjaman">Peminjaman</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="?hal=pengembalian_petugas">Pengembalian</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="?hal=laporan">Cetak Laporan</a> </li>
                    
                    <?php elseif (isset($_SESSION['pelanggan_id'])): // Jika yang login adalah Pelanggan ?>
                        <li class="nav-item"> <a class="nav-link" href="?hal=transaksi_saya">Transaksi Saya</a> </li>

                    <?php elseif($_SESSION['role'] == 'petugas'): ?>
                        <a href="index.php?hal=pengembalian_petugas">Proses Pengembalian</a>

                    <?php elseif($_SESSION['role'] == 'admin'): ?>
                        <a href="index.php?hal=pengembalian">Monitoring Kembali</a>
                    

                    <?php elseif($_SESSION['role'] == 'admin'): ?>
                        <a href="index.php?hal=pengembalian">Monitoring Kembali</a>

                        <?php endif; ?>
                    
                </ul>

                <div class="d-lg-flex col-lg-3 justify-content-lg-end">
                    <?php if (isset($_SESSION['user_id']) || isset($_SESSION['pelanggan_id'])): ?>
                        <a class="btn btn-outline-light rounded-pill px-4" href="?hal=logout">Logout</a>
                    <?php else: ?>
                        <a class="btn btn-warning text-dark fw-bold rounded-pill px-4" href="?hal=pages-login">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-12 mt-4">
                <?php
                if (isset($_GET['hal'])) {
                    $hal = $_GET['hal'];
                    // Gunakan array untuk whitelist agar lebih rapi
                    $pages = [
                        'home', 'stok', 'stok_delete', 'stok_edit', 'pelanggan', 
                        'pelanggan_delete', 'peminjaman', 'peminjaman_edit', 
                        'peminjaman_delete', 'pengembalian', 'pengembalian_delete', 
                        'user', 'user_delete', 'logout', 'transaksi_saya', 'kategori', 'laporan',
                        'pengembalian_petugas'
                    ];

                    if (in_array($hal, $pages)) {
                        include $hal . ".php";
                    } else {
                        echo "<center><h3>Maaf. Halaman tidak ditemukan!</h3></center>";
                    }
                } else {
                    include "home.php";
                }
                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>