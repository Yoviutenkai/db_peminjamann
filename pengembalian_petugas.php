<?php
// Proteksi: Admin dan Petugas bisa akses
$role = $_SESSION['role'] ?? null;
if ($role !== 'admin' && $role !== 'petugas') {
    echo "<script>location='index.php?hal=home';</script>";
    exit;
}

// --- LOGIKA PROSES FINAL (Petugas klik Selesaikan) ---
if (isset($_POST['proses_kembali_final'])) {
    $id_peminjaman = mysqli_real_escape_string($koneksi, $_POST['id_peminjaman']);
    $denda         = mysqli_real_escape_string($koneksi, $_POST['denda'] ?? 0);
    $catatan       = mysqli_real_escape_string($koneksi, $_POST['catatan_petugas']);

    // 1. Ambil detail untuk balikkan stok (Sinkron dengan detail_peminjaman)
    $q_detail = mysqli_query($koneksi, "SELECT id_alat, jumlah FROM detail_peminjaman WHERE id_peminjaman = '$id_peminjaman'");
    
    // Pakai while kalau-kalau dalam 1 transaksi ada banyak alat
    while ($detail = mysqli_fetch_assoc($q_detail)) {
        $id_alat = $detail['id_alat'];
        $jml = $detail['jumlah'];
        mysqli_query($koneksi, "UPDATE alat SET stok = stok + $jml WHERE id_alat = '$id_alat'");
    }

    // 2. Update status jadi Selesai dan simpan denda
    $sql = "UPDATE peminjaman SET 
            status = 'selesai', 
            denda = '$denda',
            catatan_kondisi = CONCAT(catatan_kondisi, ' | Petugas: ', '$catatan')
            WHERE id_peminjaman = '$id_peminjaman'";
    
    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['success'] = "Transaksi #$id_peminjaman berhasil ditutup dan stok dikembalikan!";
    }
    echo "<script>location='index.php?hal=pengembalian';</script>";
    exit;
}
?>

<div class="mt-4 mb-4">
    <h1 class="fw-bold text-dark"><i class="bi bi-shield-check text-primary"></i> Validasi Pengembalian</h1>
    <p class="text-muted">Daftar alat yang baru saja dikembalikan oleh pelanggan dan perlu dicek fisiknya.</p>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success border-0 shadow-sm mb-4">
        <i class="bi bi-check-circle-fill me-2"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID & Pelanggan</th>
                        <th>Alat yang Dikembalikan</th>
                        <th>Laporan User</th>
                        <th>Status</th>
                        <th class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                                
                    // Ganti bagian query di dalam file pengembalian_petugas.php kamu dengan ini:
                    // Ganti query di pengembalian_petugas.php bagian ini:
                    $query = mysqli_query($koneksi, "SELECT p.*, pl.nama as nama_pelanggan, 
                        a.nama_alat, dp.jumlah 
                        FROM peminjaman p
                        LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                        LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
                        LEFT JOIN alat a ON dp.id_alat = a.id_alat
                        WHERE p.status = 'menunggu pengecekan' OR p.status = 'proses denda'
                        ORDER BY p.id_peminjaman DESC");


                    if (mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Belum ada laporan pengembalian dari user.</td></tr>";
                    }

                    while ($row = mysqli_fetch_assoc($query)) {
                        $isDenda = ($row['status'] === 'proses denda');
                    ?>
                    <tr>
                        <td class="ps-3">
                            <span class="fw-bold">#<?= $row['id_peminjaman'] ?></span><br>
                            <small class="text-dark"><?= htmlspecialchars($row['nama_pelanggan']) ?></small>
                        </td>
                        <td>
                            <div class="small">
                                <i class="bi bi-box-seam me-1"></i> <?= $row['daftar_alat'] ?> 
                                <span class="badge bg-light text-dark border">x<?= $row['daftar_qty'] ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="p-2 rounded bg-light small border-start border-3 border-<?= $isDenda ? 'danger' : 'warning' ?>">
                                <?= $row['catatan_kondisi'] ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-<?= $isDenda ? 'danger' : 'warning text-dark' ?>">
                                <?= strtoupper($row['status']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-<?= $isDenda ? 'danger' : 'primary' ?> btn-sm fw-bold px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalValidasi<?= $row['id_peminjaman'] ?>">
                                <i class="bi bi-search me-1"></i> Cek Barang
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalValidasi<?= $row['id_peminjaman'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form method="post" class="modal-content border-0 shadow">
                                <div class="modal-header bg-dark text-white">
                                    <h5 class="modal-title fw-bold">Penyelesaian Transaksi #<?= $row['id_peminjaman'] ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_peminjaman" value="<?= $row['id_peminjaman'] ?>">
                                    
                                    <p class="small text-muted mb-3">Selesaikan pengembalian setelah memastikan barang <strong><?= $row['daftar_alat'] ?></strong> dalam kondisi sesuai laporan.</p>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nominal Denda Akhir (Rp)</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">Rp</span>
                                            <input type="number" name="denda" class="form-control" 
                                                   value="<?= $isDenda ? '' : '0' ?>" 
                                                   placeholder="<?= $isDenda ? 'Masukkan total denda...' : '0' ?>" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Catatan Kondisi (Internal)</label>
                                        <textarea name="catatan_petugas" class="form-control" rows="3" 
                                                  placeholder="Contoh: Barang sudah dicek, denda sesuai karena tenda robek." required></textarea>
                                    </div>

                                    <div class="p-3 bg-light rounded border-start border-3 border-primary small">
                                        <strong>Laporan User:</strong><br>
                                        "<?= $row['catatan_kondisi'] ?>"
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="proses_kembali_final" class="btn btn-primary px-4">Selesaikan & Stok Kembali</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>