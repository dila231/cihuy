<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nis = ( $_POST['nis']);
    $kategori =( $_POST['kategori']);
    $lokasi =( $_POST['lokasi']);
    $ket = ($_POST['keterangan']);

    $query = "INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket, status, feedback) 
              VALUES ('$nis', '$kategori', '$lokasi', '$ket', 'menunggu', '-')";

   $simpan = mysqli_query($conn, $query);

   if ($simpan) {
    echo "data Berhasil Disimpan";
   }else {
    echo "Gagal :" . mysqli_error($conn);
   }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>From Pelaporan</title>
  </head>
  
  <body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container justify-content-center">
    <a class="navbar-brand" href="index.php">SARANA PENGADUAN SEKOLAH</a>
  </div>
</nav>
        <div class="container mt-5">
            <div class="row">
            <div class="card">
            <h3 class="mb-4 text-center">From Pengaduan</h3>

    <form method="post">        
  <div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">NIS</label>
  <input type="text" class="form-control" name="nis" placeholder="nis" required>
  


  <label for="exampleFormControlInput1" class="form-label">Kategori</label>
    <select name="kategori"class="form-select" id="">
      <option value="1">sarana</option>
      <option value="2">prasarana</option>
    </select>


  <label for="exampleFormControlInput1" class="form-label">Lokasi</label>
  <input type="text" class="form-control" name="lokasi" placeholder="lokasi" required>
  </div>
  
<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">Keterangan</label>
  <textarea class="form-control" id="exampleFormControlTextarea1" name="keterangan" rows="3"></textarea>
</div>

<button type="submit" name="simpan" class="btn btn-warning mb-3">Kirim</button>
</form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    </div>
    </body>
</html>
