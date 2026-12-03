<?php
include 'config/koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode    = mysqli_real_escape_string($koneksi, $_POST['kode_laptop']);
    $merek   = mysqli_real_escape_string($koneksi, $_POST['merek']);
    $tipe    = mysqli_real_escape_string($koneksi, $_POST['tipe']);
    $kondisi = mysqli_real_escape_string($koneksi, $_POST['kondisi']);

    $query = "INSERT INTO tb_laptop (kode_laptop, merek, tipe, kondisi) VALUES ('$kode', '$merek', '$tipe', '$kondisi')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data: Kode laptop mungkin sudah terdaftar!'); window.location='tambah.php';</script>";
    }
}
?>