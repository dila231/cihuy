<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <title>Document</title>
</head>
<body>
<div class="mt-3">
<a href="index.php" class="btn btn-primary">Kembali</a>

<body class="bg-light">
   
        <div class="container mt-5">
            <div class="row">
            <div class="card">
            <h3 class="mb-4 text-center">Daftar Aduan</h3>

            <table class="table table-striped table-hover">
  <table class="table">
  <thead class="table-danger">
    <tr>
      <th scope="col">No</th>
      <th scope="col">NIS</th>
      <th scope="col">id Kategori</th>
      <th scope="col">Lokasi</th>
      <th scope="col">Keterangan</th>
      <th scope="col">Feedback</th>
      <th scope="col">Status</th>
    </tr>
  </thead>
  <tbody>
    
    <?php
    $no= 1;
    $data=mysqli_query($conn, "SELECT nis, ket_kategori, lokasi, ket, status, feedback 
                               FROM input_aspirasi i
                              JOIN kategori k ON i.id_kategori = k.id_kategori");
    while ($d = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d ['nis'] ?></td>
            <td><?= $d ['ket_kategori'] ?></td>
            <td><?= $d ['lokasi'] ?></td>
            <td><?= $d ['ket'] ?></td>
            <td><?= $d ['feedback'] ?></td>
            <td><?= $d ['status'] ?></td>
        </tr>
        <?php }
    ?>
    </body>
  </tbody>
  
  </table>
</body>
</html>