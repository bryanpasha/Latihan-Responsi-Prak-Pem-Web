<?php
session_start();
require "components/components.php";
require "components/session_protected.php";
require "config/koneksi.php";

$tim = mysqli_query($koneksi, "SELECT * FROM tim");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?= head('Pilih Tim') ?>
</head>

<body>

  <?php navbar() ?>

  <section class="container my-5">
    <main class="d-flex justify-content-center gap-5 flex-wrap">

      <?php while ($row = mysqli_fetch_assoc($tim)) { ?>

        <div class="card" style="width: 22rem;">
          <img src="<?= $row['gambar_url'] ?>" 
               class="card-img-top size-card object-fit-cover">

          <div class="card-body">
            <h5 class="card-title text-center mb-3">
              <?= $row['nama'] ?>
            </h5>

            <div class="d-flex justify-content-center">
              <form action="pendaftaran.php" method="POST" class="w-100 d-flex justify-content-center">
                <input type="hidden" name="id_tim" value="<?= $row['id_tim'] ?>">
                <button type="submit" class="btn btn-dark w-100">Tambahkan Peserta</button>
              </form>
            </div>
          </div>
        </div>

      <?php } ?>

    </main>
  </section>

  <?php footer() ?>
</body>

</html>
