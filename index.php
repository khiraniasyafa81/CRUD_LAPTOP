<?php
include 'config/koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$query = mysqli_query($koneksi, "SELECT * FROM tb_laptop ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Manajemen Data Laptop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">💻 Manajemen Laptop (Absen 18)</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3 small">Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
                <a href="logout.php" class="btn btn-danger btn-sm px-3 shadow-sm" onclick="return confirm('Keluar dari aplikasi?')">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h2>Data Inventaris Laptop</h2>
                <p class="text-muted m-0">Kelola data kode, merek, tipe, dan kondisi laptop dengan mudah.</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="tambah.php" class="btn btn-success shadow-sm">+ Tambah Laptop Baru</a>
            </div>
        </div>

        <div class="card p-3">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">No</th>
                                <th>Kode Laptop</th>
                                <th>Merek</th>
                                <th>Tipe</th>
                                <th class="text-center">Kondisi</th>
                                <th class="text-center" width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($query) > 0): ?>
                                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td class="text-center fw-semibold"><?= $no++; ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($row['kode_laptop']); ?></span></td>
                                    <td class="fw-bold text-dark"><?= htmlspecialchars($row['merek']); ?></td>
                                    <td><?= htmlspecialchars($row['tipe']); ?></td>
                                    <td class="text-center">
                                        <?php 
                                            $kondisi = $row['kondisi'];
                                            $bg = 'primary';
                                            if ($kondisi == 'Baik') $bg = 'success';
                                            elseif ($kondisi == 'Rusak Ringan') $bg = 'warning text-dark';
                                            elseif ($kondisi == 'Rusak Berat') $bg = 'danger';
                                        ?>
                                        <span class="badge bg-<?= $bg; ?>"><?= $kondisi; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm text-white shadow-sm me-1">Edit</a>
                                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data inventaris laptop yang tersimpan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>