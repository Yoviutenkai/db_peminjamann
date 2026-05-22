<?php

// Handle tambah alat
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $nama_alat = mysqli_real_escape_string($koneksi, $_POST['nama_alat']);
    $harga_sewa = mysqli_real_escape_string($koneksi, $_POST['harga_sewa']);
    $kuantitas = mysqli_real_escape_string($koneksi, $_POST['kuantitas']);
    $gambar = mysqli_real_escape_string($koneksi, $_POST['gambar']);

    if (empty($nama_alat) || empty($harga_sewa) || empty($kuantitas)) {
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
        $sql = "INSERT INTO alat (nama_alat, stok, harga_sewa, foto) 
                VALUES ('$nama_alat', '$kuantitas', '$harga_sewa', '$gambar')";

        if (mysqli_query($koneksi, $sql)) {
            echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data alat camping berhasil disimpan'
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
                    text: 'Data gagal disimpan',
                    footer: '" . mysqli_error($koneksi) . "'
                });
            </script>
            ";
        }
    }
}

// Cek apakah user biasa atau admin/petugas
$role = $_SESSION['role'] ?? null;
$isUser = !($role === 'admin' || $role === 'petugas');

// Handle sewa alat (untuk pelanggan)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sewa'])) {
    // Check if user is logged in as pelanggan
    if (!isset($_SESSION['pelanggan_id'])) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Silakan login terlebih dahulu untuk melakukan sewa.'
            });
        </script>";
    } else {
        $id_alat = mysqli_real_escape_string($koneksi, $_POST['id_alat']);
        $tanggal_pinjam = date('Y-m-d');
        $tanggal_kembali = mysqli_real_escape_string($koneksi, $_POST['tanggal_kembali']);
        $jumlah = mysqli_real_escape_string($koneksi, $_POST['jumlah']);

        if (empty($tanggal_kembali) || empty($jumlah)) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Tanggal kembali dan jumlah harus diisi!'
                });
            </script>";
        } else {
            // Get harga alat
            $alat = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT harga_sewa FROM alat WHERE id_alat = '$id_alat'"));
            
            // Hitung hari
            $datetime1 = new DateTime($tanggal_pinjam);
            $datetime2 = new DateTime($tanggal_kembali);
            $interval = $datetime1->diff($datetime2);
            $hari = $interval->days;
            
            if ($hari <= 0) {
                echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Tanggal kembali harus lebih dari hari ini!'
                    });
                </script>";
            } else {
                $total_harga = $jumlah * $alat['harga_sewa'] * $hari;
                
                $sql = "INSERT INTO peminjaman (id_pelanggan, tanggal_pinjam, tanggal_kembali, status, total_harga) 
                        VALUES ('{$_SESSION['pelanggan_id']}', '$tanggal_pinjam', '$tanggal_kembali', 'menunggu', '$total_harga')";
                
                if (mysqli_query($koneksi, $sql)) {
                    // Get last inserted peminjaman ID
                    $id_peminjaman = mysqli_insert_id($koneksi);
                    
                    // Insert ke detail_peminjaman
                    $sql_detail = "INSERT INTO detail_peminjaman (id_peminjaman, id_alat, jumlah) 
                                   VALUES ('$id_peminjaman', '$id_alat', '$jumlah')";
                    
                    if (mysqli_query($koneksi, $sql_detail)) {
                        echo "<script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Permintaan sewa berhasil dibuat. Menunggu persetujuan admin.'
                            }).then(() => {
                                window.location = 'index.php?hal=stok';
                            });
                        </script>";
                    } else {
                        echo "<script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Error insert detail: " . mysqli_error($koneksi) . "'
                            });
                        </script>";
                    }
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
}
?>

<div class="mb-4"></div>

<!-- Modal Tambah Alat -->
<?php if (!$isUser): ?>
<div class="modal fade" id="modalTambahAlat" tabindex="-1" aria-labelledby="modalTambahAlatLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalTambahAlatLabel">Tambah Alat Camping</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?hal=stok" method="post">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="nama_alat" class="form-label">Nama Alat</label>
                            <input type="text" name="nama_alat" class="form-control" id="nama_alat" placeholder="Tenda, Sleeping Bag, dll" required>
                        </div>

                        <div class="col-12">
                            <label for="gambar" class="form-label">URL Gambar</label>
                            <input type="url" name="gambar" class="form-control" id="gambar" placeholder="https://example.com/gambar.jpg">
                        </div>

                        <div class="col-12">
                            <label for="harga_sewa" class="form-label">Harga Sewa Per Hari (Rp)</label>
                            <input type="number" name="harga_sewa" class="form-control" id="harga_sewa" placeholder="50000" required>
                        </div>

                        <div class="col-12">
                            <label for="kuantitas" class="form-label">Stok</label>
                            <input type="number" name="kuantitas" class="form-control" id="kuantitas" placeholder="1" required min="1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Keluar</button>
                    <button type="submit" name="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Sewa Alat -->
<?php if ($isUser): ?>
<div class="modal fade" id="modalSewa" tabindex="-1" aria-labelledby="modalSewaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalSewaLabel">Sewa Alat</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?hal=stok" method="post">
                <input type="hidden" name="id_alat" id="sewa_id_alat">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="sewa_nama_alat" class="form-label">Nama Alat</label>
                        <input type="text" class="form-control" id="sewa_nama_alat" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="sewa_harga" class="form-label">Harga Sewa/Hari</label>
                        <input type="text" class="form-control" id="sewa_harga" disabled>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="jumlah" class="form-label">Jumlah (Unit)</label>
                            <input type="number" name="jumlah" class="form-control" id="jumlah" placeholder="1" min="1" required>
                        </div>

                        <div class="col-12">
                            <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali" class="form-control" id="tanggal_kembali" required>
                            <small class="text-muted">Estimasi total: <strong id="total_estimate">Rp. 0</strong></small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="sewa" class="btn btn-success">Pesan Sewa</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="h1 mb-0">Data Alat Camping</div>
    <?php if (!$isUser): ?>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahAlat">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle-fill" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.5 6.5a.5.5 0 0 0-1 0v1.5H6a.5.5 0 0 0 0 1h1.5v1.5a.5.5 0 0 0 1 0V9h1.5a.5.5 0 0 0 0-1H8.5V6.5z"/>
        </svg> Tambah Alat
    </button>
    <?php endif; ?>
</div>

<!-- Card View Data Alat -->
<div class="row">
    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM alat ORDER BY id_alat ASC");

    if (mysqli_num_rows($query) == 0) {
        echo "<div class='col-12'><div class='alert alert-info text-center'>Belum ada data alat camping.</div></div>";
    } else {
        while ($row = mysqli_fetch_assoc($query)) {
            $statusColor = $row['stok'] > 0 ? 'success' : 'danger';
            $statusText = $row['stok'] > 0 ? 'Tersedia' : 'Habis';
            $gambar = !empty($row['foto']) ? $row['foto'] : 'https://via.placeholder.com/300x200?text=No+Image';
    ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-light overflow-hidden">
                    <!-- Card Image -->
                    <div style="height: 200px; overflow: hidden; background: #f8f9fa;">
                        <img src="<?= htmlspecialchars($gambar) ?>" alt="<?= htmlspecialchars($row['nama_alat']) ?>" 
                             class="w-100 h-100 object-fit-cover" style="object-fit: cover;"
                             onerror="this.src='https://via.placeholder.com/300x200?text=Gambar+Tidak+Tersedia'">
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-1"><?= htmlspecialchars($row['nama_alat']) ?></h5>
                                <small class="text-muted">ID: <?= $row['id_alat'] ?></small>
                            </div>
                            <span class="badge bg-<?= $statusColor ?>"><?= $statusText ?></span>
                        </div>

                        <div class="row mb-3 text-center">
                            <div class="col-6">
                                <small class="text-muted d-block">Harga/Hari</small>
                                <h6 class="text-success">Rp. <?= number_format($row['harga_sewa'], 0, ',', '.') ?></h6>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Stok</small>
                                <h6 class="text-success"><?= $row['stok'] ?> unit</h6>
                            </div>
                        </div>
                    </div>

                    <?php if (!$isUser): ?>
                    <div class="card-footer bg-white border-top pt-3">
                        <div class="btn-group w-100" role="group">
                            <a href="?hal=stok_edit&id=<?= $row['id_alat'] ?>" class="btn btn-sm btn-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                    <path d="M12.146.292a.5.5 0 0 1 .708 0l3.854 3.852a.5.5 0 0 1 0 .708l-10.851 10.851a.5.5 0 0 1-.242.131l-4.244.424a.5.5 0 0 1-.538-.538l.424-4.244a.5.5 0 0 1 .131-.242l10.851-10.851zM11.6 1.427L5.803 7.224l6.846 6.846 5.796-5.796-6.846-6.846z"/>
                                </svg> Edit
                            </a>
                            <a href="?hal=stok_delete&id=<?= $row['id_alat'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus alat ini?');">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                    <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 1v1h11V1h-11z"/>
                                </svg> Hapus
                            </a>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="card-footer bg-white border-top pt-3">
                        <?php if ($row['stok'] > 0): ?>
                        <button class="btn btn-success w-100" onclick="bukaSewa(<?= $row['id_alat'] ?>, '<?= addslashes($row['nama_alat']) ?>', <?= $row['harga_sewa'] ?>)" data-bs-toggle="modal" data-bs-target="#modalSewa">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bag-check-fill" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M10.5 1a.5.5 0 0 0-.5.5v.006l-.717 4.3H4.413l-.717-4.3V1.5a.5.5 0 0 0-1 0v.006a.5.5 0 0 0 .493.495l.385 2.308a2.5 2.5 0 0 0 2.466 2.181h5.718a2.5 2.5 0 0 0 2.466-2.18l.385-2.309a.5.5 0 0 0 .493-.494V1.5a.5.5 0 0 0-.5-.5zM13.5 13a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1 0-1h11a.5.5 0 0 1 .5.5z"/>
                                <path d="m1.885.511a1.745 1.745 0 1 1 2.61.163A6.5 6.5 0 0 1 6.29 1 7.5 7.5 0 1 1 .5 7.468A.5.5 0 0 1 1.885.51Z"/>
                            </svg> Sewa Sekarang
                        </button>
                        <?php else: ?>
                        <button class="btn btn-success w-100" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bag-x-fill" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M10.5 1a.5.5 0 0 0-.5.5v.006l-.717 4.3H4.413l-.717-4.3V1.5a.5.5 0 0 0-1 0v.006a.5.5 0 0 0 .493.495l.385 2.308a2.5 2.5 0 0 0 2.466 2.181h5.718a2.5 2.5 0 0 0 2.466-2.18l.385-2.309a.5.5 0 0 0 .493-.494V1.5a.5.5 0 0 0-.5-.5zM13.5 13a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1 0-1h11a.5.5 0 0 1 .5.5Z"/>
                            </svg> Habis / Tidak Tersedia
                        </button>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
    <?php
        }
    }
    ?>
</div>

<script>
// Function untuk open sewa modal dan populate form
function bukaSewa(idAlat, namaAlat, hargaSewa) {
    document.getElementById('sewa_id_alat').value = idAlat;
    document.getElementById('sewa_nama_alat').value = namaAlat;
    document.getElementById('sewa_harga').value = 'Rp. ' + hargaSewa.toLocaleString('id-ID');
    document.getElementById('jumlah').value = 1;
    document.getElementById('tanggal_kembali').value = '';
    updateTotalEstimate(hargaSewa);
}

// Function untuk calculate total estimate
function updateTotalEstimate(hargaSewa) {
    const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
    const tanggalKembali = document.getElementById('tanggal_kembali').value;
    
    if (!tanggalKembali) {
        document.getElementById('total_estimate').textContent = 'Rp. 0';
        return;
    }
    
    const today = new Date();
    const returnDate = new Date(tanggalKembali);
    const hari = Math.ceil((returnDate - today) / (1000 * 60 * 60 * 24));
    
    if (hari <= 0) {
        document.getElementById('total_estimate').textContent = 'Rp. 0 (Tanggal tidak valid)';
        return;
    }
    
    const total = jumlah * hargaSewa * hari;
    document.getElementById('total_estimate').textContent = 'Rp. ' + total.toLocaleString('id-ID');
}

// Event listener untuk jumlah dan tanggal kembali
document.addEventListener('DOMContentLoaded', function() {
    const jumlahInput = document.getElementById('jumlah');
    const tanggalInput = document.getElementById('tanggal_kembali');
    
    if (jumlahInput) {
        let hargaSewa = 0;
        
        // Get harga sewa dari form
        jumlahInput.addEventListener('change', function() {
            const hargaText = document.getElementById('sewa_harga').value;
            hargaSewa = parseInt(hargaText.replace(/[^0-9]/g, '')) || 0;
            updateTotalEstimate(hargaSewa);
        });
    }
    
    if (tanggalInput) {
        tanggalInput.addEventListener('change', function() {
            const hargaText = document.getElementById('sewa_harga').value;
            const hargaSewa = parseInt(hargaText.replace(/[^0-9]/g, '')) || 0;
            updateTotalEstimate(hargaSewa);
        });
    }
});
</script>

