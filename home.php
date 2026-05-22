<?php
// Halaman home - bisa diakses tanpa login
$role = $_SESSION['role'] ?? null;
$nama = $_SESSION['nama'] ?? 'Pengguna';
$username = $_SESSION['username'] ?? $nama;

// Query statistik berdasarkan role
if ($role === 'pelanggan') {
    $total_alat = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM alat"))['total'];
    $total_peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT COUNT(*) as total FROM peminjaman 
        WHERE id_pelanggan = '{$_SESSION['pelanggan_id']}'
    "))['total'];
    $peminjaman_aktif = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT COUNT(*) as total FROM peminjaman 
        WHERE id_pelanggan = '{$_SESSION['pelanggan_id']}' 
        AND status IN ('disetujui', 'dipinjam')
    "))['total'];
    $total_denda = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT COALESCE(SUM(kg.denda), 0) as total FROM pengembalian kg
        LEFT JOIN peminjaman p ON kg.id_peminjaman = p.id_peminjaman
        WHERE p.id_pelanggan = '{$_SESSION['pelanggan_id']}'
    "))['total'];
} else {
    $total_alat = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM alat"))['total'];
    $total_stok = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(stok), 0) as total FROM alat"))['total'];
    $peminjaman_menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT COUNT(*) as total FROM peminjaman WHERE status = 'menunggu'
    "))['total'];
    $total_denda = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT COALESCE(SUM(denda), 0) as total FROM pengembalian
    "))['total'];
}
?>

<div class="hero-section mb-5">
    <div class="container-fluid">
        <div class="row align-items-center py-5">
            <div class="col-md-8">
                <h1 class="display-4 fw-bold text-success mb-3">
                    <i class="bi bi-tent-fill me-3" style="font-size: 48px;"></i>
                    Selamat Datang, <?= htmlspecialchars($username) ?>!
                </h1>
                <p class="lead text-muted mb-4">Sistem Sewa Alat Camping - Petualangan outdoor dimulai dari sini</p>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge bg-success px-3 py-2">
                        <i class="bi bi-person-badge me-1"></i>
                        Role: <?= ucfirst($role) ?>
                    </span>
                    <span class="badge bg-success px-3 py-2">
                        <i class="bi bi-calendar-check me-1"></i>
                        <?= date('d F Y') ?>
                    </span>
                </div>
            </div>
            <div class="col-md-4 text-center d-none d-md-block">
                <i class="bi bi-backpack3 text-success" style="font-size: 180px; opacity: 0.1;"></i>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mb-5">
    <div class="row g-4">
        <?php if ($role === 'pelanggan'): ?>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-backpack-fill text-success" style="font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1 text-success"><?= $total_alat ?></h3>
                        <p class="text-muted mb-0 small">Alat Tersedia</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-calendar-event text-success" style="font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1 text-success"><?= $total_peminjaman ?></h3>
                        <p class="text-muted mb-0 small">Total Peminjaman</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-lightning-charge-fill text-success" style="font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1 text-success"><?= $peminjaman_aktif ?></h3>
                        <p class="text-muted mb-0 small">Peminjaman Aktif</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1 text-danger">Rp <?= number_format($total_denda, 0, ',', '.') ?></h3>
                        <p class="text-muted mb-0 small">Total Denda</p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-box-seam-fill text-success" style="font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1 text-success"><?= $total_alat ?></h3>
                        <p class="text-muted mb-0 small">Total Alat</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
    </div>
</div>

<div class="container-fluid pb-5">
    <div class="row g-4 align-items-stretch"> <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="card-title fw-bold mb-4">
                        <i class="bi bi-lightning-fill text-success me-2"></i>Aksi Cepat
                    </h5>
                    <div class="d-grid gap-3 mt-auto"> <?php if ($role === 'pelanggan'): ?>
                            <a href="index.php?hal=stok" class="btn btn-success btn-lg py-3" style="border-radius: 10px;">
                                <i class="bi bi-bag-check me-2"></i> Jelajahi Alat Sekarang
                            </a>
                            <a href="index.php?hal=transaksi_saya" class="btn btn-outline-success btn-lg py-3" style="border-radius: 10px;">
                                <i class="bi bi-clock-history me-2"></i> Riwayat Sewa
                            </a>
                        <?php else: ?>
                            <a href="index.php?hal=peminjaman" class="btn btn-warning btn-lg py-3 fw-bold" style="border-radius: 10px;">
                                <i class="bi bi-bell-fill me-2"></i> Cek Sewaan Menunggu (<?= $peminjaman_menunggu ?>)
                            </a>
                            <a href="index.php?hal=stok" class="btn btn-success btn-lg py-3" style="border-radius: 10px;">
                                <i class="bi bi-box me-2"></i> Kelola Inventaris
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; background: linear-gradient(135deg, #f8fdfa 0%, #eef9f2 100%);">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3 text-success">
                        <i class="bi bi-info-circle-fill me-2"></i>Tentang Sistem
                    </h5>
                    <div class="info-content">
                        <p class="text-muted">
                            Selamat datang di manajemen <strong>Sewa Alat Camping SMK Negeri 2 Magelang</strong>. 
                            Gunakan sistem ini untuk melakukan peminjaman alat dengan praktis.
                        </p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i> Katalog alat terupdate real-time</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i> Pengajuan sewa otomatis</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i> Notifikasi denda & keterlambatan</li>
                            <li><i class="bi bi-check2-circle text-success me-2"></i> Cetak invoice transaksi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>