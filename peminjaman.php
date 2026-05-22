<?php
// 1. Cek Akses (Admin & Petugas)
$role = $_SESSION['role'] ?? null;
if ($role !== 'admin' && $role !== 'petugas') {
    echo "<script>location='index.php?hal=home';</script>";
    exit;
}

$isAdmin = ($role === 'admin');
$isPetugas = ($role === 'petugas');

// 2. HANDLE UPDATE STATUS (ACC & AMBIL BARANG)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id_peminjaman = mysqli_real_escape_string($koneksi, $_POST['id_peminjaman']);
    $status_baru = mysqli_real_escape_string($koneksi, $_POST['status_baru']);
    
    // Potong stok otomatis saat status jadi 'dipinjam'
    if ($status_baru === 'dipinjam') {
        $detail = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_alat, jumlah FROM detail_peminjaman WHERE id_peminjaman = '$id_peminjaman'"));
        if ($detail) {
            mysqli_query($koneksi, "UPDATE alat SET stok = stok - {$detail['jumlah']} WHERE id_alat = {$detail['id_alat']}");
        }
    }
    
    $sql = "UPDATE peminjaman SET status = '$status_baru' WHERE id_peminjaman = '$id_peminjaman'";
    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['success'] = "Status berhasil diupdate ke " . strtoupper($status_baru);
    }
    echo "<script>location='index.php?hal=peminjaman';</script>";
    exit;
}

// 3. QUERY DATA LENGKAP
$query = mysqli_query($koneksi, "
    SELECT p.*, pl.nama AS nama_pelanggan, a.nama_alat, dp.jumlah
    FROM peminjaman p
    LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
    LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    LEFT JOIN alat a ON dp.id_alat = a.id_alat
    ORDER BY p.id_peminjaman DESC
");

function getBadgeStatus($status) {
    switch ($status) {
        case 'menunggu': return '<span class="badge bg-warning text-dark">Menunggu ACC</span>';
        case 'disetujui': return '<span class="badge bg-info text-white">Disetujui</span>';
        case 'dipinjam': return '<span class="badge bg-primary">Dipinjam</span>';
        case 'menunggu pengecekan': return '<span class="badge bg-warning">User Minta Balik</span>';
        case 'proses denda': return '<span class="badge bg-danger">Proses Denda</span>';
        case 'selesai': return '<span class="badge bg-success">Selesai</span>';
        default: return '<span class="badge bg-secondary">'.ucfirst($status).'</span>';
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 mt-4">
    <h1 class="fw-bold">Manajemen Peminjaman</h1>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i><?= $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Pelanggan</th>
                        <th>Alat & Qty</th>
                        <th>Status</th>
                        <th class="text-center">Aksi Petugas/Admin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($row['nama_pelanggan'] ?? 'N/A') ?></div>
                            <small class="text-muted">#<?= $row['id_peminjaman'] ?></small>
                        </td>
                        <td><?= htmlspecialchars($row['nama_alat'] ?? '-') ?> <span class="badge bg-light text-dark">x<?= $row['jumlah'] ?></span></td>
                        <td><?= getBadgeStatus($row['status']) ?></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                
                                <?php if ($row['status'] === 'menunggu'): ?>
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="id_peminjaman" value="<?= $row['id_peminjaman'] ?>">
                                        <input type="hidden" name="status_baru" value="disetujui">
                                        <button type="submit" name="update_status" class="btn btn-success">Setujui</button>
                                    </form>

                                <?php elseif ($row['status'] === 'disetujui'): ?>
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="id_peminjaman" value="<?= $row['id_peminjaman'] ?>">
                                        <input type="hidden" name="status_baru" value="dipinjam">
                                        <button type="submit" name="update_status" class="btn btn-primary">Bawa Alat</button>
                                    </form>

                                <?php elseif ($row['status'] === 'menunggu pengecekan' || $row['status'] === 'proses denda'): ?>
                                    <a href="index.php?hal=pengembalian" class="btn btn-warning fw-bold">Validasi Pengembalian</a>

                                <?php elseif ($row['status'] === 'dipinjam'): ?>
                                    <span class="badge bg-light text-muted">Sedang Dipakai</span>

                                <?php elseif ($row['status'] === 'selesai'): ?>
                                    <span class="text-success small">Selesai ✓</span>
                                <?php endif; ?>

                                <?php if ($isAdmin): ?>
                                    <a href="?hal=peminjaman_edit&id=<?= $row['id_peminjaman'] ?>" class="btn btn-outline-warning ms-1"><i class="bi bi-pencil"></i></a>
                                    <a href="?hal=peminjaman_delete&id=<?= $row['id_peminjaman'] ?>" class="btn btn-outline-danger" onclick="return confirm('Hapus permanen?')"><i class="bi bi-trash"></i></a>
                                <?php endif; ?>

                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>