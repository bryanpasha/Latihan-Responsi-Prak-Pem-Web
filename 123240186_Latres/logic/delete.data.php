<?php
session_start();
require "../config/koneksi.php";

$id_user    = $_SESSION['id_user'];
$id_peserta = $_POST['id_peserta'];
$id_tim     = $_POST['id_tim'];

// Ambil data peserta
$q = mysqli_query($koneksi, "SELECT * FROM peserta WHERE id_peserta='$id_peserta'");
$data = mysqli_fetch_assoc($q);

// Jika data tidak ada → balik ke pendaftaran
if (!$data) {
    header("Location: ../pendaftaran.php?id_tim=$id_tim");
    exit;
}

// Kalau bukan user yang punya data → BALIK KE PENDAFTARAN
if ($data['id_user'] != $id_user) {
    header("Location: ../pendaftaran.php?id_tim=$id_tim");
    exit;
}

// Kalau lolos otoritas → hapus
mysqli_query($koneksi, "DELETE FROM peserta WHERE id_peserta='$id_peserta'");

// Balik lagi ke pendaftaran
header("Location: ../pendaftaran.php?id_tim=$id_tim");
exit;
