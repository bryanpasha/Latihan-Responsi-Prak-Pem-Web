<?php
session_start();
require "../config/koneksi.php";

$id_user = $_SESSION['id_user'];
$id_tim  = $_POST['id_tim'];

$nama      = $_POST['nama'];
$nomer_hp  = $_POST['nomer_hp']; 
$email     = $_POST['email'];

$sql = "INSERT INTO peserta(nama, nomer_hp, email, id_user, id_tim)
        VALUES('$nama', '$nomer_hp', '$email', '$id_user', '$id_tim')";

mysqli_query($koneksi, $sql);

header("Location: ../pendaftaran.php?id_tim=$id_tim");
exit;
