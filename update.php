<?php
include 'config/koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id      = intval($_POST['id']);
    $kode    = mysqli_real_escape_string($koneksi, $_POST['kode_laptop']);
    $merek   = mysqli_real_escape_string($koneksi, $_POST['merek']);
    $tipe    = mysqli_real_escape_string($koneksi, $_POST['tipe']);
    $kondisi = mysqli_real_escape_string($koneksi, $_POST['kondisi']);

    $query = "UPDATE tb_laptop SET kode_laptop='$kode', merek='$merek', tipe='$tipe', kondisi='$kondisi' WHERE id=$id";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui data!'); window.location='edit.php?id=$id';</script>";
    }
}
?>