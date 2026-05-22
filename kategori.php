<?php
// --- LOGIKA DATABASE (Sama seperti sebelumnya) ---
if (isset($_POST['add_kategori'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
    echo "<script>window.location='index.php?hal=kategori';</script>";
}
if (isset($_POST['edit_kategori'])) {
    $id = $_POST['id_kategori'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    mysqli_query($koneksi, "UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori='$id'");
    echo "<script>window.location='index.php?hal=kategori';</script>";
}
if (isset($_POST['add_alat'])) {
    $id_kat = $_POST['id_kategori'];
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama_alat']);
    $stok   = $_POST['stok'];
    $harga  = $_POST['harga_sewa'];
    mysqli_query($koneksi, "INSERT INTO alat (nama_alat, id_kategori, stok, harga_sewa) VALUES ('$nama', '$id_kat', '$stok', '$harga')");
    echo "<script>window.location='index.php?hal=kategori';</script>";
}
if (isset($_POST['edit_alat'])) {
    $id_alat = $_POST['id_alat'];
    $nama    = mysqli_real_escape_string($koneksi, $_POST['nama_alat']);
    $stok    = $_POST['stok'];
    $harga   = $_POST['harga_sewa'];
    mysqli_query($koneksi, "UPDATE alat SET nama_alat='$nama', stok='$stok', harga_sewa='$harga' WHERE id_alat='$id_alat'");
    echo "<script>window.location='index.php?hal=kategori';</script>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold">Manajemen Kategori & Produk</h1>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahKat">+ Kategori Baru</button>
</div>

<div class="accordion" id="accordionKategori">
    <?php
    $q_kat = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
    while ($kat = mysqli_fetch_assoc($q_kat)) {
        $id_kat = $kat['id_kategori'];
    ?>
    <div class="accordion-item mb-3 shadow-sm border-0">
        <div class="accordion-header d-flex align-items-center bg-white p-2 border">
            <button class="accordion-button collapsed fw-bold text-success" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $id_kat ?>">
                <?= $kat['nama_kategori'] ?>
                <span class="badge bg-secondary ms-2">
                    <?php 
                    $res = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM alat WHERE id_kategori = '$id_kat'");
                    $count = mysqli_fetch_assoc($res);
                    echo $count['total']; 
                    ?> Alat
                </span>
            </button>
            <div class="d-flex px-3">
                <button class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEditKat<?= $id_kat ?>"><i class="bi bi-pencil"></i></button>
                <a href="?hal=kategori_delete&id=<?= $id_kat ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kategori?')"><i class="bi bi-trash"></i></a>
            </div>
        </div>

        <div id="collapse<?= $id_kat ?>" class="accordion-collapse collapse" data-bs-parent="#accordionKategori">
            <div class="accordion-body border-start border-end border-bottom">
                <button class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addAlat<?= $id_kat ?>">+ Tambah Produk</button>
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Alat</th>
                            <th>Stok</th>
                            <th>Harga Sewa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q_alat = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_kategori = '$id_kat'");
                        while ($alat = mysqli_fetch_assoc($q_alat)) {
                        ?>
                        <tr>
                            <td><?= $alat['nama_alat'] ?></td>
                            <td><?= $alat['stok'] ?></td>
                            <td>Rp <?= number_format($alat['harga_sewa'], 0, ',', '.') ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" data-bs-target="#editAlat<?= $alat['id_alat'] ?>">Edit</button>
                                <a href="?hal=alat_delete&id=<?= $alat['id_alat'] ?>" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php } ?>
</div>

<?php
// Ulangi loop untuk merender semua modal edit di bagian paling bawah
mysqli_data_seek($q_kat, 0); 
while ($kat = mysqli_fetch_assoc($q_kat)) {
    $id_kat = $kat['id_kategori'];
?>
    <div class="modal fade" id="modalEditKat<?= $id_kat ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog"><form action="" method="post" class="modal-content">
            <div class="modal-header"><h5>Ubah Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id_kategori" value="<?= $id_kat ?>">
                <input type="text" name="nama_kategori" class="form-control" value="<?= $kat['nama_kategori'] ?>" required>
            </div>
            <div class="modal-footer"><button type="submit" name="edit_kategori" class="btn btn-warning text-white">Simpan</button></div>
        </form></div>
    </div>

    <div class="modal fade" id="addAlat<?= $id_kat ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog"><form action="" method="post" class="modal-content">
            <div class="modal-header"><h5>Tambah Alat ke <?= $kat['nama_kategori'] ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id_kategori" value="<?= $id_kat ?>">
                <div class="mb-2"><label>Nama</label><input type="text" name="nama_alat" class="form-control" required></div>
                <div class="mb-2"><label>Stok</label><input type="number" name="stok" class="form-control" required></div>
                <div class="mb-2"><label>Harga</label><input type="number" name="harga_sewa" class="form-control" required></div>
            </div>
            <div class="modal-footer"><button type="submit" name="add_alat" class="btn btn-success">Simpan</button></div>
        </form></div>
    </div>

    <?php 
    $q_alat2 = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_kategori = '$id_kat'");
    while ($alat = mysqli_fetch_assoc($q_alat2)) { 
    ?>
    <div class="modal fade" id="editAlat<?= $alat['id_alat'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog"><form action="" method="post" class="modal-content">
            <div class="modal-header"><h5>Edit Alat</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body text-dark">
                <input type="hidden" name="id_alat" value="<?= $alat['id_alat'] ?>">
                <div class="mb-2"><label>Nama Alat</label><input type="text" name="nama_alat" class="form-control" value="<?= $alat['nama_alat'] ?>" required></div>
                <div class="mb-2"><label>Stok</label><input type="number" name="stok" class="form-control" value="<?= $alat['stok'] ?>" required></div>
                <div class="mb-2"><label>Harga</label><input type="number" name="harga_sewa" class="form-control" value="<?= $alat['harga_sewa'] ?>" required></div>
            </div>
            <div class="modal-footer"><button type="submit" name="edit_alat" class="btn btn-warning text-white">Update</button></div>
        </form></div>
    </div>
    <?php } ?>
<?php } ?>

<div class="modal fade" id="modalTambahKat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><form action="" method="post" class="modal-content">
        <div class="modal-header"><h5>Tambah Kategori Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><input type="text" name="nama_kategori" class="form-control" placeholder="Nama Kategori..." required></div>
        <div class="modal-footer"><button type="submit" name="add_kategori" class="btn btn-success">Tambah</button></div>
    </form></div>
</div>