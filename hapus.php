<?php
include 'config/koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    mysqli_query($koneksi, "DELETE FROM tb_laptop WHERE id = $id");
}

header("Location: index.php");
exit;
?>