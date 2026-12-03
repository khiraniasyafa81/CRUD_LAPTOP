<?php
include 'config/koneksi.php';

$error = '';
if (isset($_POST['login'])) {
    // Langsung set session sukses tanpa cek password database
    $_SESSION['login'] = true;
    $_SESSION['username'] = 'admin';
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Manajemen Laptop (Absen 18)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card p-4 shadow-sm">
                    <div class="card-body">
                        <h3 class="text-center fw-bold text-primary mb-3">Login Admin</h3>
                        <p class="text-center text-muted small mb-3">Mode Bypass Aktif (Klik Masuk)</p>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Username</label>
                                <input type="text" name="username" class="form-control" value="admin" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" value="admin123" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-primary w-100 py-2">Masuk Sistem</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>