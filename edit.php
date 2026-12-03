<?php
include 'config/koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$result = mysqli_query($koneksi, "SELECT * FROM tb_laptop WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Laptop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container mt-5 pb-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card p-4">
                    <div class="card-body">
                        <h4 class="mb-3 text-primary fw-bold">Edit Data Laptop</h4>
                        <p class="text-muted small mb-4">Perbarui informasi detail laptop di bawah ini.</p>
                        
                        <form action="update.php" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Kode Laptop</label>
                                <input type="text" name="kode_laptop" class="form-control" value="<?= htmlspecialchars($row['kode_laptop']); ?>" required autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Merek</label>
                                <input type="text" name="merek" class="form-control" value="<?= htmlspecialchars($row['merek']); ?>" required autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tipe</label>
                                <input type="text" name="tipe" class="form-control" value="<?= htmlspecialchars($row['tipe']); ?>" required autocomplete="off">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Kondisi</label>
                                <select name="kondisi" class="form-select" required>
                                    <option value="Baru" <?= $row['kondisi'] == 'Baru' ? 'selected' : ''; ?>>Baru</option>
                                    <option value="Baik" <?= $row['kondisi'] == 'Baik' ? 'selected' : ''; ?>>Baik</option>
                                    <option value="Rusak Ringan" <?= $row['kondisi'] == 'Rusak Ringan' ? 'selected' : ''; ?>>Rusak Ringan</option>
                                    <option value="Rusak Berat" <?= $row['kondisi'] == 'Rusak Berat' ? 'selected' : ''; ?>>Rusak Berat</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary px-4">Kembali</a>
                                <button type="submit" class="btn btn-warning px-4 text-white shadow-sm">Perbarui Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>