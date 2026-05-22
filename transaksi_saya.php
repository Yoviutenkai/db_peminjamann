<?php
// Pastikan hanya pelanggan yang bisa akses
if (!isset($_SESSION['pelanggan_id'])) {
    header("Location: login.php");
    exit;
}

$id_pelanggan = $_SESSION['pelanggan_id'];

// --- LOGIKA PROSES PENGEMBALIAN DARI PELANGGAN ---
if (isset($_POST['ajukan_kembali'])) {
    $id_pinjam = $_POST['id_peminjaman'];
    $kondisi   = trim($_POST['kondisi']); 
    $alasan    = mysqli_real_escape_string($koneksi, $_POST['alasan_lainnya']);
    
    // Logika penentuan status berdasarkan input user
    if ($kondisi !== 'baik') {
        // Jika rusak, hilang, dsb -> langsung masuk kategori 'proses denda'
        $status_kondisi = ucfirst($kondisi) . ": " . ($alasan ?: '-');
        $status_baru = 'proses denda';
    } else {
        // Jika laporannya baik -> masuk kategori 'menunggu pengecekan' petugas
        $status_kondisi = 'Baik / Normal';
        $status_baru = 'menunggu pengecekan';
    }

    // Eksekusi Update
    $sql = "UPDATE peminjaman SET 
            status = '$status_baru', 
            catatan_kondisi = '$status_kondisi' 
            WHERE id_peminjaman = '$id_pinjam' AND id_pelanggan = '$id_pelanggan'";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['success'] = "Laporan dikirim! Status sekarang: " . ucwords($status_baru);
    } else {
        $_SESSION['error'] = "Gagal mengirim laporan: " . mysqli_error($koneksi);
    }
    
    echo "<script>location='index.php?hal=transaksi_saya';</script>";
    exit;
}

// Ambil data transaksi milik pelanggan
$query = mysqli_query($koneksi, "SELECT p.*, a.nama_alat, dp.jumlah 
    FROM peminjaman p 
    JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
    JOIN alat a ON dp.id_alat = a.id_alat
    WHERE p.id_pelanggan = '$id_pelanggan' 
    ORDER BY p.id_peminjaman DESC");
?>

<div class="mt-4 mb-4">
    <h1 class="fw-bold">Transaksi Saya</h1>
    <p class="text-muted">Pantau status peminjaman dan kembalikan alat di sini.</p>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
        <i class="bi bi-check-circle-fill me-2"></i><?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="row">
    <?php if (mysqli_num_rows($query) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($query)): ?>
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($row['nama_alat']) ?></h5>
                            <p class="text-muted small mb-0">Jumlah: <?= $row['jumlah'] ?> pcs</p>
                        </div>
                        <?php
                            $badgeColor = 'secondary';
                            if($row['status'] == 'dipinjam') $badgeColor = 'primary';
                            if($row['status'] == 'proses denda') $badgeColor = 'danger';
                            if($row['status'] == 'menunggu pengecekan') $badgeColor = 'warning text-dark';
                            if($row['status'] == 'selesai') $badgeColor = 'success';
                        ?>
                        <span class="badge bg-<?= $badgeColor ?>">
                            <?= strtoupper($row['status']) ?>
                        </span>
                    </div>
                    <hr>
                    <div class="small mb-3">
                        <div class="text-muted">Batas Kembali: <span class="text-dark fw-bold"><?= date('d M Y', strtotime($row['tanggal_kembali'])) ?></span></div>
                    </div>
                    
                    <?php if ($row['status'] === 'dipinjam' || $row['status'] === 'disetujui'): ?>
                        <button class="btn btn-success w-100 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalKembali<?= $row['id_peminjaman'] ?>">
                            <i class="bi bi-arrow-return-left me-2"></i>Kembalikan Sekarang
                        </button>
                    <?php else: ?>
                        <div class="p-2 bg-light text-center rounded border small">
                            <i class="bi bi-info-circle me-1"></i> Status: <strong><?= ucwords($row['status']) ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalKembali<?= $row['id_peminjaman'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="" method="post" class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title fw-bold">Form Pengembalian</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_peminjaman" value="<?= $row['id_peminjaman'] ?>">
                        
                        <div class="mb-4 text-center border-bottom pb-3">
                            <p class="mb-1 text-muted small">Anda mengembalikan:</p>
                            <h4 class="fw-bold text-dark"><?= htmlspecialchars($row['nama_alat']) ?></h4>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Bagaimana kondisi alat?</label>
                            <select name="kondisi" class="form-select select-kondisi" data-id="<?= $row['id_peminjaman'] ?>" required>
                                <option value="baik">Kondisi Baik & Lengkap</option>
                                <option value="rusak">Rusak / Sobek</option>
                                <option value="hilang">Hilang / Tidak Lengkap</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3 d-none" id="kolomAlasan<?= $row['id_peminjaman'] ?>">
                            <label class="form-label fw-bold text-danger">Jelaskan Kerusakan/Kendala</label>
                            <textarea name="alasan_lainnya" class="form-control" rows="3" placeholder="Contoh: Pasak hilang 1 atau kain tenda robek sedikit..."></textarea>
                        </div>

                        <div class="alert alert-warning small py-2 mb-0">
                            <i class="bi bi-exclamation-triangle me-1"></i> 
                            Pengecekan fisik akan dilakukan oleh petugas setelah laporan ini dikirim.
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" name="ajukan_kembali" class="btn btn-success w-100 fw-bold py-2">Kirim Laporan Pengembalian</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <p class="text-muted italic">Belum ada alat yang dipinjam.</p>
        </div>
    <?php endif; ?>
</div>

<script>
// Logika untuk menampilkan textarea alasan jika kondisi bukan 'baik'
document.querySelectorAll('.select-kondisi').forEach(select => {
    select.addEventListener('change', function() {
        const id = this.getAttribute('data-id');
        const kolomAlasan = document.getElementById('kolomAlasan' + id);
        const textarea = kolomAlasan.querySelector('textarea');
        
        if (this.value !== 'baik') {
            kolomAlasan.classList.remove('d-none');
            textarea.setAttribute('required', 'required');
        } else {
            kolomAlasan.classList.add('d-none');
            textarea.removeAttribute('required');
        }
    });
});
</script>