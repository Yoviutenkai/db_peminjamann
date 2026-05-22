<?php


// Redirect jika file ini diakses langsung, kecuali di-include dari index.php
if (!isset($_GET['hal']) || $_GET['hal'] !== 'pages-register') {
    header('Location: index.php?hal=pages-register');
    exit;
}

// Tangani POST register pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $koneksi = new mysqli("localhost", "root", "", "sewa_alat_camping");
    
    $nama = $koneksi->real_escape_string($_POST['nama'] ?? '');
    $no_hp = $koneksi->real_escape_string($_POST['no_hp'] ?? '');
    $alamat = $koneksi->real_escape_string($_POST['alamat'] ?? '');

    if (empty($nama) || empty($no_hp)) {
        $_SESSION['error'] = "Nama dan nomor HP harus diisi!";
    } else {
        // Check apakah pelanggan sudah ada
        $check_query = "SELECT * FROM pelanggan WHERE no_hp = '$no_hp'";
        $check_result = $koneksi->query($check_query);

        if ($check_result->num_rows > 0) {
            $_SESSION['error'] = "Nomor HP sudah terdaftar! Silakan login dengan nomor ini.";
        } else {
            // Insert pelanggan baru
            $insert_query = "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES ('$nama', '$no_hp', '$alamat')";
            if ($koneksi->query($insert_query)) {
                $_SESSION['success'] = "Pendaftaran berhasil! Silakan login dengan nomor HP Anda.";
            } else {
                $_SESSION['error'] = "Registrasi gagal: " . $koneksi->error;
            }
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

  <title>Daftar Pelanggan - Sewa Alat Camping</title>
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
                    <h5 class="card-title text-center pb-0 fs-4">Daftar Pelanggan</h5>
                    <p class="text-center small">Buat akun baru untuk memulai</p>
                  </div>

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
                  if (isset($_SESSION['success'])) {
                      echo '<div class="col-12">
                              <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-1"></i>
                                ' . htmlspecialchars($_SESSION['success']) . '
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>
                            </div>';
                      unset($_SESSION['success']);
                  }
                  ?>

                  <form class="row g-3 needs-validation" method="post" action="index.php?hal=pages-register" novalidate>
                    <div class="col-12">
                      <label for="yourName" class="form-label">Nama Lengkap</label>
                      <input type="text" name="nama" class="form-control" id="yourName" placeholder="Masukkan nama Anda" required>
                      <div class="invalid-feedback">Masukkan nama Anda!</div>
                    </div>

                    <div class="col-12">
                      <label for="yourPhone" class="form-label">Nomor HP</label>
                      <input type="text" name="no_hp" class="form-control" id="yourPhone" placeholder="08xxxxxxxxxx" required>
                      <div class="invalid-feedback">Masukkan nomor HP Anda!</div>
                    </div>

                    <div class="col-12">
                      <label for="yourAlamat" class="form-label">Alamat</label>
                      <textarea name="alamat" class="form-control" id="yourAlamat" rows="3" placeholder="Masukkan alamat Anda" required></textarea>
                      <div class="invalid-feedback">Masukkan alamat Anda!</div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-success w-100" type="submit">Daftar</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0">Sudah punya akun? <a href="index.php?hal=pages-login">Login di sini</a></p>
                      <p class="small mb-0">Admin / Petugas? <a href="index.php?hal=pages-admin">Login di sini</a></p>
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
  <script src="../asset/NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../asset/NiceAdmin/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <!-- Template Main JS File -->
  <script src="../asset/NiceAdmin/assets/js/main.js"></script>

</body>

</html>