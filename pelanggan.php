<?php
// Batasi akses hanya untuk admin dan petugas
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'petugas') {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Akses Ditolak!',
                text: 'Halaman ini hanya untuk admin dan petugas.'
            }).then(() => {
                window.location = 'index.php?hal=home';
            });
        </script>";
        exit;
    }
}

// Handle tambah pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_pelanggan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    if (empty($nama) || empty($no_hp)) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Nama dan nomor HP harus diisi.'
            });
        </script>";
    } else {
        // Cek apakah no_hp sudah ada
        $check = mysqli_query($koneksi, "SELECT id_pelanggan FROM pelanggan WHERE no_hp = '$no_hp'");
        if (mysqli_num_rows($check) > 0) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Nomor HP sudah terdaftar.'
                });
            </script>";
        } else {
            $sql = "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES ('$nama', '$no_hp', '$alamat')";
            
            if (mysqli_query($koneksi, $sql)) {
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Pelanggan baru berhasil ditambahkan.'
                    }).then(() => {
                        window.location = 'index.php?hal=pelanggan';
                    });
                </script>";
            } else {
                echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Error: " . mysqli_error($koneksi) . "'
                    });
                </script>";
            }
        }
    }
}

// Handle edit pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_pelanggan'])) {
    $id_pelanggan = mysqli_real_escape_string($koneksi, $_POST['id_pelanggan']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    if (empty($nama) || empty($no_hp)) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Nama dan nomor HP harus diisi.'
            });
        </script>";
    } else {
        // Cek apakah no_hp sudah digunakan pelanggan lain
        $check = mysqli_query($koneksi, "SELECT id_pelanggan FROM pelanggan WHERE no_hp = '$no_hp' AND id_pelanggan != '$id_pelanggan'");
        if (mysqli_num_rows($check) > 0) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Nomor HP sudah digunakan pelanggan lain.'
                });
            </script>";
        } else {
            $sql = "UPDATE pelanggan SET nama = '$nama', no_hp = '$no_hp', alamat = '$alamat' WHERE id_pelanggan = '$id_pelanggan'";
            
            if (mysqli_query($koneksi, $sql)) {
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data pelanggan berhasil diperbarui.'
                    }).then(() => {
                        window.location = 'index.php?hal=pelanggan';
                    });
                </script>";
            } else {
                echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Error: " . mysqli_error($koneksi) . "'
                    });
                </script>";
            }
        }
    }
}

// Query untuk mengambil data pelanggan
$query = mysqli_query($koneksi, "SELECT id_pelanggan, nama, no_hp, alamat FROM pelanggan ORDER BY id_pelanggan ASC");
if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}

?>

<!-- Modal Tambah Pelanggan -->
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalLabel">Tambah Pelanggan</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" id="nama" required>
                        </div>

                        <div class="col-md-12">
                            <label for="no_hp" class="form-label">Nomor HP</label>
                            <input type="text" name="no_hp" class="form-control" id="no_hp" placeholder="08xxxxxxxxxx" required>
                        </div>

                        <div class="col-md-12">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" id="alamat" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" name="add_pelanggan" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<div class="modal fade" id="modalEditPelanggan" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalEditLabel">Edit Pelanggan</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post">
                <input type="hidden" name="id_pelanggan" id="edit_id_pelanggan">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="edit_nama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" id="edit_nama" required>
                        </div>

                        <div class="col-md-12">
                            <label for="edit_no_hp" class="form-label">Nomor HP</label>
                            <input type="text" name="no_hp" class="form-control" id="edit_no_hp" required>
                        </div>

                        <div class="col-md-12">
                            <label for="edit_alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" id="edit_alamat" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" name="edit_pelanggan" class="btn btn-success">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Header dan Tombol Tambah Pelanggan -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="h1 mb-0">Data Pelanggan</div>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-plus-fill" viewBox="0 0 16 16">
            <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
            <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5Z"/>
        </svg> Tambah Pelanggan
    </button>
</div>

<!-- Tabel Data Pelanggan -->
<table class="table table-hover">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($query) == 0) {
            echo "<tr><td colspan='5' class='text-center'>Belum ada data pelanggan.</td></tr>";
        } else {
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['no_hp'] ?></td>
                <td><?= substr($row['alamat'], 0, 30) . (strlen($row['alamat']) > 30 ? '...' : '') ?></td>
                <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditPelanggan" 
                        onclick="editPelanggan(<?= $row['id_pelanggan'] ?>, '<?= addslashes($row['nama']) ?>', '<?= $row['no_hp'] ?>', '<?= addslashes($row['alamat']) ?>')">
                        Edit
                    </button>
                    <a href="?hal=pelanggan_delete&id=<?= $row['id_pelanggan'] ?>" class="btn btn-sm btn-danger" 
                        onclick="return confirm('Yakin ingin menghapus pelanggan ini?');">
                        Delete
                    </a>
                </td>
            </tr>
            <?php
            }
        }
        ?>
    </tbody>
</table>

<script>
function editPelanggan(id, nama, no_hp, alamat) {
    document.getElementById('edit_id_pelanggan').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_no_hp').value = no_hp;
    document.getElementById('edit_alamat').value = alamat;
}
</script>
