<?php

// Redirect jika file ini diakses langsung, kecuali di-include dari index.php
if (!isset($_GET['hal']) || $_GET['hal'] !== 'pages-admin') {
    header('Location: index.php?hal=pages-admin');
    exit;
}

// Tangani POST login admin/petugas
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $koneksi = new mysqli("localhost", "root", "", "sewa_alat_camping");
    
    $username = $koneksi->real_escape_string($_POST['username'] ?? '');
    $password = $koneksi->real_escape_string($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username dan password harus diisi!";
    } else {
        // Query ke tabel user
        $query = "SELECT * FROM user WHERE username = '$username'";
        $result = $koneksi->query($query);

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verifikasi password (simple comparison)
            if ($user['password'] === $password) {
                // Check role adalah admin atau petugas
                if ($user['role'] === 'admin' || $user['role'] === 'petugas') {
                    // Login berhasil - set session
                    $_SESSION['user_id'] = $user['id_user'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['nama'] = $user['nama'];
                    $_SESSION['role'] = $user['role'];
                    
                    $_SESSION['success'] = "Login berhasil! Selamat datang, " . $user['nama'];
                    
                    // Redirect ke home
                    header("Location: index.php?hal=home");
                    exit;
                } else {
                    $_SESSION['error'] = "Akun Anda bukan admin atau petugas!";
                }
            } else {
                $_SESSION['error'] = "Password salah!";
            }
        } else {
            $_SESSION['error'] = "Username tidak ditemukan!";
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
  <title>Login Admin / Petugas - Sewa Alat Camping</title>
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
                    <h5 class="card-title text-center pb-0 fs-4">Login Admin / Petugas</h5>
                    <p class="text-center small">Masukkan username dan password Anda</p>
                  </div>
                  <form class="row g-3 needs-validation" method="post" action="index.php?hal=pages-admin" novalidate>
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
                      <label for="yourUsername" class="form-label">Username</label>
                      <input type="text" name="username" class="form-control" id="yourUsername" required>
                      <div class="invalid-feedback">Masukkan username Anda!</div>
                    </div>
                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" name="password" class="form-control" id="yourPassword" required>
                      <div class="invalid-feedback">Masukkan password Anda!</div>
                    </div>
                    <div class="col-12">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Ingat saya</label>
                      </div>
                    </div>
                    <div class="col-12">
                      <button class="btn btn-success w-100" type="submit">Login</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0">Bukan admin/petugas? <a href="index.php?hal=pages-login">Login sebagai pelanggan</a></p>
                    </div>
                  </form>
                </div>
              </div>
              <div class="credits">
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main><!-- End #main -->
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <!-- Vendor JS Files -->
  <script src="../asset/NiceAdmin/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="../asset/NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../asset/NiceAdmin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="../asset/NiceAdmin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="../asset/NiceAdmin/assets/vendor/quill/quill.min.js"></script>
  <script src="../asset/NiceAdmin/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="../asset/NiceAdmin/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="../asset/NiceAdmin/assets/vendor/php-email-form/validate.js"></script>
  <!-- Template Main JS File -->
  <script src="../asset/NiceAdmin/assets/js/main.js"></script>
</body>

</html>