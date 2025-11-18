<?php
session_start();
require "components/components.php";
require "components/session_protected.php";
require "config/koneksi.php";

// Pastikan id_tim dikirim dari GET atau POST
if (!isset($_GET['id_tim']) && !isset($_POST['id_tim'])) {
    header("Location: index.php");
    exit;
}

// Ambil id_tim yang valid
$id_tim = $_GET['id_tim'] ?? $_POST['id_tim'];

// Ambil data tim
$tim = mysqli_query($koneksi, "SELECT * FROM tim WHERE id_tim = '$id_tim'");
$dataTim = mysqli_fetch_assoc($tim);

// Jika data tim tidak ditemukan
if (!$dataTim) {
    header("Location: index.php");
    exit;
}

// Ambil data peserta berdasarkan tim
$peserta = mysqli_query($koneksi, "SELECT * FROM peserta WHERE id_tim = '$id_tim'");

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

      <!-- Sisi kiri -->
      <div class="w-25">

        <div class="mb-2">
          <img src="<?= $dataTim['gambar_url'] ?>" 
               alt="<?= $dataTim['nama'] ?>" 
               class="object-fit-cover w-100 rounded mb-2 border">

          <p class="m-0 fw-semibold fs-4"><?= $dataTim['nama'] ?></p>
        </div>

        <hr>
        <h5>Tambah Data Peserta</h5>

        <form action="logic/create.data.php" method="POST">
          <input type="hidden" name="id_tim" value="<?= $id_tim ?>">

          <div class="mb-3">
            <label class="form-label">Nama Peserta:</label>
            <input type="text" class="form-control" name="nama" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Nomer Handphone:</label>
            <input type="text" class="form-control" name="nomer_hp" required>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" class="form-control" name="email" required>
          </div>

          <button type="submit" class="btn btn-dark">Tambah Data</button>
        </form>

      </div>

      <!-- Sisi kanan -->
      <div class="flex-grow-1">
        <h3 class="mb-2">Data Tim - <?= $dataTim['nama'] ?></h3>

        <table class="table table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>No Hp</th>
              <th>Email</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>

          <?php 
          $no = 1;
          while ($row = mysqli_fetch_assoc($peserta)) { 
          ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $row['nama'] ?></td>
              <td><?= $row['nomer_hp'] ?></td>
              <td><?= $row['email'] ?></td>

              <td class="d-flex gap-2">

                <!-- Tombol Edit -->
                <a href="edit.php?id_peserta=<?= $row['id_peserta'] ?>&id_tim=<?= $id_tim ?>"
                   class="btn btn-outline-secondary btn-sm">Edit</a>

                <!-- Tombol Hapus -->
                <a href="logic/delete.data.php?id_peserta=<?= $row['id_peserta'] ?>&id_tim=<?= $id_tim ?>"
                   onclick="return confirm('Yakin ingin menghapus?')"
                   class="btn btn-dark btn-sm">Hapus</a>

              </td>

            </tr>
          <?php } ?>

          </tbody>

        </table>
      </div>

    </div>
  </section>

</body>

</html>
