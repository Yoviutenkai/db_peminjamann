<?php
// Validasi parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'ID peminjaman tidak ditemukan.'
        }).then(() => {
            window.location = 'index.php?hal=peminjaman';
        });
    </script>";
    exit;
}

$id_peminjaman = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = mysqli_query($koneksi, "
    SELECT 
        p.id_peminjaman,
        p.id_pelanggan,
        p.id_user,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        p.status,
        p.total_harga,
        pl.nama AS nama_pelanggan,
        u.nama AS nama_user
    FROM peminjaman p
    LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
    LEFT JOIN user u ON p.id_user = u.id_user
    WHERE p.id_peminjaman='$id_peminjaman'
");

if (!$query || mysqli_num_rows($query) == 0) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Data peminjaman tidak ditemukan di database.'
        }).then(() => {
            window.location = 'index.php?hal=peminjaman';
        });
    </script>";
    exit;
}

$data = mysqli_fetch_assoc($query);

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $id_pelanggan = mysqli_real_escape_string($koneksi, $_POST['id_pelanggan']);
    $tanggal_pinjam = mysqli_real_escape_string($koneksi, $_POST['tanggal_pinjam']);
    $tanggal_kembali = mysqli_real_escape_string($koneksi, $_POST['tanggal_kembali']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $total_harga = mysqli_real_escape_string($koneksi, $_POST['total_harga']);

    if (empty($id_pelanggan) || empty($tanggal_pinjam) || empty($tanggal_kembali) || empty($status)) {
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Semua field harus diisi!'
            });
        </script>
        ";
    } else {
        $sql = "UPDATE peminjaman SET id_pelanggan='$id_pelanggan', tanggal_pinjam='$tanggal_pinjam', tanggal_kembali='$tanggal_kembali', status='$status', total_harga='$total_harga' WHERE id_peminjaman='$id_peminjaman'";

        if (mysqli_query($koneksi, $sql)) {
            echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data peminjaman berhasil diupdate'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = 'index.php?hal=peminjaman';
                    }
                });
            </script>
            ";
        } else {
            echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Data gagal diupdate',
                    footer: '" . mysqli_error($koneksi) . "'
                });
            </script>
            ";
        }
    }
}
?>

<h3>Edit Data Peminjaman</h3>

<form action="index.php?hal=peminjaman_edit&id=<?php echo $id_peminjaman; ?>" method="post">
    <div class="mb-3">
        <div class="row g-3">
            <div class="col-12">
                <label for="id_pelanggan" class="form-label">Pelanggan</label>
                <select name="id_pelanggan" class="form-select" id="id_pelanggan" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php
                    $pelanggan_query = mysqli_query($koneksi, "SELECT id_pelanggan, nama FROM pelanggan");
                    while ($row_pelanggan = mysqli_fetch_assoc($pelanggan_query)) {
                        $selected = $row_pelanggan['id_pelanggan'] == $data['id_pelanggan'] ? 'selected' : '';
                        echo "<option value='" . $row_pelanggan['id_pelanggan'] . "' $selected>" . htmlspecialchars($row_pelanggan['nama']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-6">
                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="<?php echo $data['tanggal_pinjam']; ?>" class="form-control" id="tanggal_pinjam" required>
            </div>

            <div class="col-md-6">
                <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" value="<?php echo $data['tanggal_kembali']; ?>" class="form-control" id="tanggal_kembali" required>
            </div>

            <div class="col-12">
                <label for="status" class="form-label">Status</label>
                <select name="status" class="form-select" id="status" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="menunggu" <?php echo $data['status'] === 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                    <option value="disetujui" <?php echo $data['status'] === 'disetujui' ? 'selected' : ''; ?>>Disetujui</option>
                    <option value="dipinjam" <?php echo $data['status'] === 'dipinjam' ? 'selected' : ''; ?>>Dipinjam</option>
                    <option value="selesai" <?php echo $data['status'] === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                    <option value="dibatalkan" <?php echo $data['status'] === 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                </select>
            </div>

            <div class="col-12">
                <label for="total_harga" class="form-label">Total Harga (Rp)</label>
                <input type="number" name="total_harga" value="<?php echo $data['total_harga']; ?>" class="form-control" id="total_harga">
            </div>
        </div>
    </div>
    <div class="mt-3">
        <a href="index.php?hal=peminjaman" class="btn btn-success">Kembali</a>
        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
    </div>
</form>
