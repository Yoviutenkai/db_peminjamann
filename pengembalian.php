<?php
// Proteksi: Benar-benar hanya untuk Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>location='index.php?hal=home';</script>";
    exit;
}

// --- 1. HANDLE DELETE ---
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    if (mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_peminjaman = '$id'")) {
        $_SESSION['success'] = "Data peminjaman #$id berhasil dihapus.";
    }
    echo "<script>location='index.php?hal=pengembalian';</script>";
    exit;
}

// --- 2. HANDLE EDIT (Update Denda/Status) ---
if (isset($_POST['update_pengembalian'])) {
    $id = $_POST['id_peminjaman'];
    $denda = $_POST['denda'];
    $status = $_POST['status'];
    $catatan = mysqli_real_escape_string($koneksi, $_POST['catatan']);

    $sql = "UPDATE peminjaman SET 
            denda = '$denda', 
            status = '$status', 
            catatan_kondisi = '$catatan' 
            WHERE id_peminjaman = '$id'";
    
    if (mysqli_query($koneksi, $sql)) {
        // Jika status berubah menjadi 'selesai', tambahkan stok barang kembali
        if ($status == 'selesai') {
            // Ambil detail peminjaman untuk mengetahui alat dan jumlahnya
            $detail_query = mysqli_query($koneksi, "SELECT id_alat, jumlah FROM detail_peminjaman WHERE id_peminjaman = '$id'");
            while ($detail = mysqli_fetch_assoc($detail_query)) {
                $id_alat = $detail['id_alat'];
                $jumlah = $detail['jumlah'];
                // Update stok: tambahkan kembali
                mysqli_query($koneksi, "UPDATE alat SET stok = stok + $jumlah WHERE id_alat = '$id_alat'");
            }
        }
        $_SESSION['success'] = "Data peminjaman #$id berhasil diperbarui";
        if ($status == 'selesai') {
            $_SESSION['success'] .= " dan stok barang sudah dikembalikan.";
        }
    }
    echo "<script>location='index.php?hal=pengembalian';</script>";
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mt-4 mb-4">
    <div>
        <h1 class="fw-bold">Master Pengembalian (Admin)</h1>
        <p class="text-muted">Kelola semua riwayat transaksi dan denda pelanggan.</p>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
        <?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Alat</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "SELECT p.*, pl.nama, a.nama_alat 
                        FROM peminjaman p
                        LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                        LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
                        LEFT JOIN alat a ON dp.id_alat = a.id_alat
                        ORDER BY p.id_peminjaman DESC");

                    while ($row = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td>#<?= $row['id_peminjaman'] ?></td>
                        <td><strong><?= $row['nama'] ?></strong></td>
                        <td><?= $row['nama_alat'] ?></td>
                        <td class="text-danger fw-bold">Rp <?= number_format($row['denda']) ?></td>
                        <td>
                            <?php
                            $badge = 'secondary';
                            if($row['status'] == 'selesai') $badge = 'success';
                            if($row['status'] == 'proses denda') $badge = 'danger';
                            if($row['status'] == 'menunggu pengecekan') $badge = 'warning text-dark';
                            ?>
                            <span class="badge bg-<?= $badge ?>"><?= strtoupper($row['status']) ?></span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_peminjaman'] ?>">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <a href="index.php?hal=pengembalian&hapus=<?= $row['id_peminjaman'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEdit<?= $row['id_peminjaman'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form method="post" class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Transaksi #<?= $row['id_peminjaman'] ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_peminjaman" value="<?= $row['id_peminjaman'] ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Status Transaksi</label>
                                        <select name="status" class="form-select">
                                            <option value="menunggu pengecekan" <?= $row['status'] == 'menunggu pengecekan' ? 'selected' : '' ?>>Menunggu Pengecekan</option>
                                            <option value="proses denda" <?= $row['status'] == 'proses denda' ? 'selected' : '' ?>>Proses Denda</option>
                                            <option value="selesai" <?= $row['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                            <option value="dibatalkan" <?= $row['status'] == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nominal Denda (Rp)</label>
                                        <input type="number" name="denda" class="form-control" value="<?= $row['denda'] ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Catatan Kondisi</label>
                                        <textarea name="catatan" class="form-control" rows="3"><?= $row['catatan_kondisi'] ?></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="update_pengembalian" class="btn btn-primary w-100">Simpan Perubahan</button>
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