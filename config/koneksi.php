<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_laptop"; // Sesuai dengan database Anda

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>