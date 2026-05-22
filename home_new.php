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

<!-- Hero Section -->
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
            <div class="col-md-4 text-center">
                <i class="bi bi-backpack3 text-success" style="font-size: 180px; opacity: 0.2;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards Section -->
<div class="container-fluid mb-5">
    <div class="row g-4">
        <?php if ($role === 'pelanggan'): ?>
            <!-- Stats Pelanggan -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-backpack-fill" style="color: #198754; font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1" style="color: #198754; font-size: 32px;"><?= $total_alat ?></h3>
                        <p class="text-muted mb-0 small">Alat Tersedia</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-calendar-event" style="color: #198754; font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1" style="color: #198754; font-size: 32px;"><?= $total_peminjaman ?></h3>
                        <p class="text-muted mb-0 small">Total Peminjaman</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-lightning-charge-fill" style="color: #198754; font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1" style="color: #198754; font-size: 32px;"><?= $peminjaman_aktif ?></h3>
                        <p class="text-muted mb-0 small">Peminjaman Aktif</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-exclamation-triangle-fill" style="color: #dc3545; font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1" style="color: #dc3545; font-size: 32px;">Rp <?= number_format($total_denda, 0, ',', '.') ?></h3>
                        <p class="text-muted mb-0 small">Total Denda</p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Stats Admin/Petugas -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-box-seam-fill" style="color: #198754; font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1" style="color: #198754; font-size: 32px;"><?= $total_alat ?></h3>
                        <p class="text-muted mb-0 small">Total Alat</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-stack" style="color: #198754; font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1" style="color: #198754; font-size: 32px;"><?= $total_stok ?></h3>
                        <p class="text-muted mb-0 small">Total Stok</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-hourglass-split" style="color: #ffc107; font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1" style="color: #ffc107; font-size: 32px;"><?= $peminjaman_menunggu ?></h3>
                        <p class="text-muted mb-0 small">Menunggu Persetujuan</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-cash-coin" style="color: #dc3545; font-size: 28px;"></i>
                        </div>
                        <h3 class="fw-bold mb-1" style="color: #dc3545; font-size: 32px;">Rp <?= number_format($total_denda, 0, ',', '.') ?></h3>
                        <p class="text-muted mb-0 small">Total Denda</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Quick Actions Section -->
<div class="container-fluid">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4">
                        <i class="bi bi-lightning-fill text-success me-2"></i>Aksi Cepat
                    </h5>
                    <div class="d-grid gap-2">
                        <?php if ($role === 'pelanggan'): ?>
                            <a href="index.php?hal=stok" class="btn btn-success btn-lg" style="border-radius: 8px;">
                                <i class="bi bi-bag-check me-2"></i> Jelajahi Alat
                            </a>
                        <?php else: ?>
                            <?php if ($peminjaman_menunggu > 0): ?>
                            <a href="index.php?hal=peminjaman" class="btn btn-warning btn-lg" style="border-radius: 8px;">
                                <i class="bi bi-check-circle me-2"></i> Sewaan Menunggu (<?= $peminjaman_menunggu ?>)
                            </a>
                            <?php endif; ?>
                            <a href="index.php?hal=stok" class="btn btn-success btn-lg" style="border-radius: 8px;">
                                <i class="bi bi-box me-2"></i> Kelola Alat
                            </a>
                            <a href="index.php?hal=peminjaman" class="btn btn-success btn-lg" style="border-radius: 8px;">
                                <i class="bi bi-calendar-check me-2"></i> Kelola Peminjaman
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, rgba(25, 135, 84, 0.05) 0%, rgba(25, 135, 84, 0.1) 100%);">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="bi bi-info-circle text-success me-2"></i>Tentang Sistem
                    </h5>
                    <p class="small text-muted mb-3">
                        <strong style="color: #198754;">🏕️ Sewa Alat Camping</strong><br>
                        Platform manajemen sewa alat camping yang mudah, cepat, dan terpercaya.
                    </p>
                    <p class="small text-muted mb-0">
                        <strong>✨ Fitur Unggulan:</strong><br>
                        • Katalog alat camping lengkap<br>
                        • Sistem peminjaman otomatis<br>
                        • Tracking sewa real-time<br>
                        • Perhitungan denda transparan<br>
                        • Layanan pelanggan responsif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
