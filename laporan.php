<?php
// Proteksi halaman
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'petugas')) {
    header("Location: index.php");
    exit;
}

// Ambil filter tanggal (jika ada)
$tgl_awal = $_POST['tgl_awal'] ?? '';
$tgl_akhir = $_POST['tgl_akhir'] ?? '';

// Query Dasar
$sql = "SELECT p.*, pl.nama AS nama_pelanggan, a.nama_alat, dp.jumlah 
        FROM peminjaman p
        LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
        LEFT JOIN detail_peminjaman dp ON p.id_peminjaman = dp.id_peminjaman
        LEFT JOIN alat a ON dp.id_alat = a.id_alat";

// Tambah Filter jika tanggal diisi
if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    $sql .= " WHERE p.tanggal_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$sql .= " ORDER BY p.id_peminjaman DESC";
$query = mysqli_query($koneksi, $sql);
?>

<div class="d-flex justify-content-between align-items-center mb-4 mt-4 no-print">
    <h1 class="fw-bold">Laporan Penyewaan</h1>
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer me-2"></i>Cetak Laporan
    </button>
</div>

<div class="card shadow-sm mb-4 no-print">
    <div class="card-body">
        <form method="post" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Dari Tanggal</label>
                <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Sampai Tanggal</label>
                <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-success w-100">Filter Data</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="text-center mb-4 only-print">
            <h2 class="fw-bold">LAPORAN PENYEWAAN ALAT CAMPING</h2>
            <p>Periode: <?= $tgl_awal ? date('d/m/Y', strtotime($tgl_awal)) : 'Semua' ?> - <?= $tgl_akhir ? date('d/m/Y', strtotime($tgl_akhir)) : 'Semua' ?></p>
            <hr>
        </div>

        <table class="table table-bordered align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>Tgl Pinjam</th>
                    <th>Pelanggan</th>
                    <th>Alat</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $grand_total = 0;
                while ($row = mysqli_fetch_assoc($query)): 
                    $grand_total += $row['total_harga'];
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($row['nama_alat']) ?></td>
                    <td class="text-center"><?= $row['jumlah'] ?></td>
                    <td class="text-end">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td class="text-center">
                        <span class="text-uppercase small fw-bold"><?= $row['status'] ?></span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot class="table-light fw-bold text-end">
                <tr>
                    <td colspan="5">GRAND TOTAL</td>
                    <td>Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        
        <div class="mt-5 text-end only-print">
            <p>Magelang, <?= date('d F Y') ?></p>
            <br><br><br>
            <p class="fw-bold">( Petugas Operasional )</p>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        .only-print { display: block !important; }
        body { padding: 0; background: white; }
        .card { border: none !important; box-shadow: none !important; }
        .container { width: 100% !important; max-width: 100% !important; }
    }
    .only-print { display: none; }
</style>