<?php
session_start();
require "../config/koneksi.php";

// Pastikan data lengkap
if (!isset($_POST['id_peserta']) || !isset($_POST['id_tim'])) {
    header("Location: ../index.php");
    exit;
}

$id_peserta = $_POST['id_peserta'];
$id_tim     = $_POST['id_tim'];
$nama       = trim($_POST['nama']);
$nomer_hp   = trim($_POST['nomer_hp']);
$email      = trim($_POST['email']);
$id_user    = $_SESSION['id_user'];

// Cek otoritas → yang edit harus user yang sama
$q = mysqli_query($koneksi, "SELECT * FROM peserta WHERE id_peserta='$id_peserta'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    header("Location: ../pendaftaran.php?id_tim=$id_tim");
    exit;
}

// Jika bukan pemilik data → blok
if ($data['id_user'] != $id_user) {
    header("Location: ../pendaftaran.php?id_tim=$id_tim&status=danger&message=Tidak boleh edit data orang lain!");
    exit;
}

// UPDATE data
$update = mysqli_query($koneksi, "
    UPDATE peserta 
    SET nama='$nama', nomer_hp='$nomer_hp', email='$email'
    WHERE id_peserta='$id_peserta'
");

// Jika berhasil → balik ke pendaftaran
if ($update) {
    header("Location: ../pendaftaran.php?id_tim=$id_tim&status=success&message=Berhasil update data!");
    exit;
} else {
    header("Location: ../pendaftaran.php?id_tim=$id_tim&status=danger&message=Gagal update data!");
    exit;
}
?>
