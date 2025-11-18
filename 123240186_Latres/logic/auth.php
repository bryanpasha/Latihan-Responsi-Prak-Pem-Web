<?php
session_start();
require "../config/koneksi.php";


if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

   
    if ($username == "" || $password == "") {
        header("Location: ../login.php?status=gagal_login"); 
        exit;
    }

   
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($query) == 0) {
        header("Location: ../login.php?status=gagal_login");
        exit;
    }

    $user = mysqli_fetch_assoc($query);

  
    if (!password_verify($password, $user['password'])) {
        header("Location: ../login.php?status=gagal_login");
        exit;
    }

    
    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['username'] = $user['username'];

    header("Location: ../index.php");
    exit;
}



if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm']);

   
    if ($username == "" || $password == "" || $confirm == "") {
        header("Location: ../register.php?status=gagal_mendaftar");
        exit;
    }

   
    if ($password !== $confirm) {
        header("Location: ../register.php?status=password_tidak_sama");
        exit;
    }

   
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: ../register.php?status=gagal_mendaftar");
        exit;
    }

  
    $hash = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($koneksi, "INSERT INTO users(username, password) VALUES('$username', '$hash')");

    header("Location: ../login.php?status=berhasil_mendaftar");
    exit;
}
?>
