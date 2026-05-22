<?php
// Validasi parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'ID alat tidak ditemukan.'
        }).then(() => {
            window.location = 'index.php?hal=stok';
        });
    </script>";
    exit;
}

$id_alat = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_alat='$id_alat'");

if (!$query || mysqli_num_rows($query) == 0) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Data alat tidak ditemukan di database.'
        }).then(() => {
            window.location = 'index.php?hal=stok';
        });
    </script>";
    exit;
}

$data = mysqli_fetch_assoc($query);

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $nama_alat = mysqli_real_escape_string($koneksi, $_POST['nama_alat']);
    $harga_sewa = mysqli_real_escape_string($koneksi, $_POST['harga_sewa']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);
    $foto = mysqli_real_escape_string($koneksi, $_POST['foto']);

    if (empty($nama_alat) || empty($harga_sewa) || empty($stok)) {
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Nama alat, harga sewa, dan stok harus diisi!'
            });
        </script>
        ";
    } else {
        $sql = "UPDATE alat SET nama_alat='$nama_alat', harga_sewa='$harga_sewa', stok='$stok', foto='$foto' WHERE id_alat='$id_alat'";

        if (mysqli_query($koneksi, $sql)) {
            echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data alat camping berhasil diupdate'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location = 'index.php?hal=stok';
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

<h3>Edit Data Alat Camping</h3>

<form action="index.php?hal=stok_edit&id=<?php echo $id_alat; ?>" method="post">
    <div class="mb-3">
        <div class="row g-3">
            <div class="col-md-12">
                <label for="nama_alat" class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" value="<?php echo htmlspecialchars($data['nama_alat']); ?>" class="form-control" id="nama_alat" required>
            </div>

            <div class="col-12">
                <label for="foto" class="form-label">URL Gambar</label>
                <input type="url" name="foto" value="<?php echo htmlspecialchars($data['foto']); ?>" class="form-control" id="foto" placeholder="https://example.com/gambar.jpg">
            </div>

            <div class="col-12">
                <label for="harga_sewa" class="form-label">Harga Sewa Per Hari (Rp)</label>
                <input type="number" name="harga_sewa" value="<?php echo $data['harga_sewa']; ?>" class="form-control" id="harga_sewa" required>
            </div>

            <div class="col-12">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" value="<?php echo $data['stok']; ?>" class="form-control" id="stok" required min="1">
            </div>
        </div>
    </div>
    <div class="mt-3">
        <a href="index.php?hal=stok" class="btn btn-success">Kembali</a>
        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
    </div>
</form>
