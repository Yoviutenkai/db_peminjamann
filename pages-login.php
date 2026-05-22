<?php

// Redirect jika file ini diakses langsung, kecuali di-include dari index.php
if (!isset($_GET['hal']) || $_GET['hal'] !== 'pages-login') {
    header('Location: index.php?hal=pages-login');
    exit;
}

// Tangani POST login pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $koneksi = new mysqli("localhost", "root", "", "sewa_alat_camping");
    
    $nama = $koneksi->real_escape_string($_POST['nama'] ?? '');
    $no_hp = $koneksi->real_escape_string($_POST['no_hp'] ?? '');

    if (empty($nama) || empty($no_hp)) {
        $_SESSION['error'] = "Nama dan nomor HP harus diisi!";
    } else {
        // Check apakah pelanggan ada
        $check_query = "SELECT * FROM pelanggan WHERE no_hp = '$no_hp' AND nama = '$nama'";
        $check_result = $koneksi->query($check_query);

        if ($check_result->num_rows > 0) {
            $pelanggan = $check_result->fetch_assoc();
            // Login berhasil - set session
            $_SESSION['pelanggan_id'] = $pelanggan['id_pelanggan'];
            $_SESSION['nama'] = $pelanggan['nama'];
            $_SESSION['no_hp'] = $pelanggan['no_hp'];
            $_SESSION['role'] = 'pelanggan';
            
            $_SESSION['success'] = "Login berhasil! Selamat datang, " . $pelanggan['nama'];
            
            // Redirect ke home
            header("Location: index.php?hal=home");
            exit;
        } else {
            $_SESSION['error'] = "Data tidak ditemukan! Silakan daftar terlebih dahulu.";
        }
    }
    
    $koneksi->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Login Pelanggan - Sewa Alat Camping</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <!-- Favicons -->
  <link href="../asset/NiceAdmin/assets/img/favicon.png" rel="icon">
  <link href="../asset/NiceAdmin/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
  <!-- Vendor CSS Files -->
  <link href="../asset/NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../asset/NiceAdmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../asset/NiceAdmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../asset/NiceAdmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../asset/NiceAdmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../asset/NiceAdmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../asset/NiceAdmin/assets/vendor/simple-datatables/style.css" rel="stylesheet">
  <!-- Template Main CSS File -->
  <link href="../asset/NiceAdmin/assets/css/style.css" rel="stylesheet">
</head>

<body>

  <main>
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">
              <div class="d-flex justify-content-center py-4">
                <a href="index.php" class="logo d-flex align-items-center w-auto">
                  <span class="d-lg-block fs-4 fw-bold text-primary">🏕️ Sewa Alat Camping</span>
                </a>
              </div><!-- End Logo -->
              <div class="card mb-3">
                <div class="card-body">
                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Login Pelanggan</h5>
                    <p class="text-center small">Masukkan nama dan Password</p>
                  </div>
                  <form class="row g-3 needs-validation" method="post" action="index.php?hal=pages-login" novalidate>
                    <?php 
                    if (isset($_SESSION['error'])) {
                        echo '<div class="col-12">
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                  <i class="bi bi-exclamation-circle me-1"></i>
                                  ' . htmlspecialchars($_SESSION['error']) . '
                                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                              </div>';
                        unset($_SESSION['error']);
                    }
                    ?>
                    <div class="col-12">
                      <label for="yourNama" class="form-label">Nama Lengkap</label>
                      <input type="text" name="nama" class="form-control" id="yourNama" placeholder="Masukkan nama Anda" required>
                      <div class="invalid-feedback">Masukkan nama Anda!</div>
                    </div>
                    <div class="col-12">
                      <label for="yourPhone" class="form-label">Password / No Hp</label>
                      <input type="text" name="no_hp" class="form-control" id="yourPhone" placeholder="08xxxxxxxxxx" required>
                      <div class="invalid-feedback">Masukkan nomor HP Anda!</div>
                    </div>
                    <div class="col-12">
                      <button class="btn btn-success w-100" type="submit">Login</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0">Belum punya akun? <a href="index.php?hal=pages-register">Daftar di sini</a></p>
                      <p class="small mb-0">Admin / Petugas? <a href="index.php?hal=pages-admin">Login di sini</a></p>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main><!-- End #main -->
  
  <script src="../asset/NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>