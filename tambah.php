<?php
include 'config/koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Laptop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container mt-5 pb-5">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card p-4">
                    <div class="card-body">
                        <h4 class="mb-3 text-primary fw-bold">Tambah Data Laptop</h4>
                        <p class="text-muted small mb-4">Silakan isi formulir di bawah ini dengan benar.</p>
                        
                        <form action="simpan.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Kode Laptop</label>
                                <input type="text" name="kode_laptop" class="form-control" placeholder="Contoh: LPT-001" required autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Merek</label>
                                <input type="text" name="merek" class="form-control" placeholder="Contoh: ASUS / Lenovo / Dell" required autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Tipe</label>
                                <input type="text" name="tipe" class="form-control" placeholder="Contoh: ROG Strix / ThinkPad X1" required autocomplete="off">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Kondisi</label>
                                <select name="kondisi" class="form-select" required>
                                    <option value="">-- Pilih Kondisi Laptop --</option>
                                    <option value="Baru">Baru</option>
                                    <option value="Baik">Baik</option>
                                    <option value="Rusak Ringan">Rusak Ringan</option>
                                    <option value="Rusak Berat">Rusak Berat</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary px-4">Kembali</a>
                                <button type="submit" class="btn btn-success px-4 shadow-sm">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>