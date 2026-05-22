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

// --- HANDLE TAMBAH USER ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $role = mysqli_real_escape_string($koneksi, $_POST['role']);

    $sql = "INSERT INTO user (username, password, role) VALUES ('$username', '$password', '$role')";
    if (mysqli_query($koneksi, $sql)) {
        echo "<script>Swal.fire('Berhasil!', 'User ditambahkan', 'success').then(()=> {window.location='index.php?hal=user'});</script>";
    }
}

// --- HANDLE EDIT USER ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $id_user = $_POST['id_user'];
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $role = mysqli_real_escape_string($koneksi, $_POST['role']);
    
    // Cek apakah password diganti atau tidak
    if (!empty($_POST['password'])) {
        $password = mysqli_real_escape_string($koneksi, $_POST['password']);
        $sql = "UPDATE user SET username='$username', password='$password', role='$role' WHERE id_user='$id_user'";
    } else {
        $sql = "UPDATE user SET username='$username', role='$role' WHERE id_user='$id_user'";
    }

    if (mysqli_query($koneksi, $sql)) {
        echo "<script>Swal.fire('Berhasil!', 'Data user diperbarui', 'success').then(()=> {window.location='index.php?hal=user'});</script>";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="h1 mb-0">Data User</div>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
        Tambah User
    </button>
</div>

<table class="table table-hover">
    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id_user ASC");
        $no = 1;
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['username'] ?></td>
                <td><span class="badge bg-success"><?= ucfirst($row['role']) ?></span></td>
                <td>
                    <button class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_user'] ?>">Edit</button>
                    <a href="?hal=user_delete&id=<?= $row['id_user'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus user ini?');">Delete</a>
                </td>
            </tr>

            <div class="modal fade" id="modalEdit<?= $row['id_user'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit User: <?= $row['username'] ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="" method="post">
                            <input type="hidden" name="id_user" value="<?= $row['id_user'] ?>">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" value="<?= $row['username'] ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password <small class="text-muted">(Kosongkan jika tidak diubah)</small></label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Role</label>
                                    <select name="role" class="form-select" required>
                                        <option value="admin" <?= $row['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                        <option value="petugas" <?= $row['role'] == 'petugas' ? 'selected' : '' ?>>Petugas</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="edit_user" class="btn btn-warning text-white">Update Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php } ?>
    </tbody>
</table>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="petugas">Petugas</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add_user" class="btn btn-success">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>