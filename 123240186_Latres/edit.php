<?php
session_start();
require "components/components.php";
require "components/session_protected.php";
require "config/koneksi.php";

// Pastikan parameter lengkap
if (!isset($_GET['id_peserta']) || !isset($_GET['id_tim'])) {
    header("Location: index.php");
    exit;
}

$id_peserta = $_GET['id_peserta'];
$id_tim     = $_GET['id_tim'];

// Ambil data peserta
$q = mysqli_query($koneksi, "SELECT * FROM peserta WHERE id_peserta='$id_peserta'");
$data = mysqli_fetch_assoc($q);

// Jika data tidak ada
if (!$data) {
    header("Location: pendaftaran.php?id_tim=$id_tim");
    exit;
}

// Cek otoritas data (id_user harus sama)
if ($data['id_user'] != $_SESSION['id_user']) {
    header("Location: index.php?status=danger&message=Tidak boleh edit data orang lain!");
    exit;
}

// Ambil data tim untuk ditampilkan
$qTim = mysqli_query($koneksi, "SELECT * FROM tim WHERE id_tim='$id_tim'");
$tim = mysqli_fetch_assoc($qTim);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head('Pilih Tim') ?> 
</head>

<body>

  <?php navbar() ?>

  <section class="container mt-3 w-100">
    <div class="d-flex gap-3 bg-body-secondary p-3">

      <!-- SISI KIRI -->
      <div class="w-35">
        <div class="mb-2">
          <img src="<?= $tim['gambar_url'] ?>" 
               alt="<?= $tim['nama'] ?>" 
               class="object-fit-cover w-100 rounded mb-2 border">
          <p class="m-0 fw-semibold fs-4"><?= $tim['nama'] ?></p>
        </div>
      </div>

      <!-- SISI KANAN -->
      <div class="flex-grow-1">

        <a href="pendaftaran.php?id_tim=<?= $id_tim ?>">
            <button class="btn btn-dark mb-3">Kembali</button>
        </a>

        <h3 class="mb-2">Update Data Peserta Tim <?= $tim['nama'] ?></h3>

        <form action="logic/update.data.php" method="POST">

          <!-- HIDDEN INPUT -->
          <input type="hidden" name="id_peserta" value="<?= $data['id_peserta'] ?>">
          <input type="hidden" name="id_tim" value="<?= $id_tim ?>">

          <div class="mb-3">
            <label class="form-label">Nama Peserta :</label>
            <input type="text" class="form-control" name="nama" 
                   value="<?= $data['nama'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Nomer Handphone :</label>
            <input type="text" class="form-control" name="nomer_hp" 
                   value="<?= $data['nomer_hp'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email :</label>
            <input type="email" class="form-control" name="email" 
                   value="<?= $data['email'] ?>" required>
          </div>

          <button type="submit" class="btn btn-dark">Update Data Peserta</button>

        </form>
      </div>

    </div>
  </section>

</body>

</html>
