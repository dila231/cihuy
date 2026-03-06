<?php
include 'koneksi.php';

if(!isset($_GET['id'])){
    echo "<script>
            alert('ID tidak ditemukan!');
            window.location='lihat_aduanadmin.php';
          </script>";
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM input_aspirasi WHERE id_pelaporan='$id'");
$row = mysqli_fetch_assoc($data);

if(!$row){
    echo "<script>
            alert('Data tidak ditemukan!');
            window.location='lihat_aduanadmin.php';
          </script>";
    exit;
}

if(isset($_POST['simpan'])){

    $status   = $_POST['status'];
    $feedback = $_POST['feedback'];

    $update = mysqli_query($conn, "UPDATE input_aspirasi 
                                      SET status='$status',
                                          feedback='$feedback'
                                      WHERE id_pelaporan='$id'");

    if($update){
        echo "<script>
                alert('Data berhasil diupdate!');
                window.location='lihat_aduanadmin.php';
              </script>";
    } else {
        echo "<script>alert('Data gagal diupdate!');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Pengaduan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Edit Pengaduan</h3>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="menunggu" <?= ($row['status']=="menunggu")?"selected":""; ?>>Menunggu</option>
                    <option value="proses" <?= ($row['status']=="proses")?"selected":""; ?>>Proses</option>
                    <option value="selesai" <?= ($row['status']=="selesai")?"selected":""; ?>>Selesai</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Feedback</label>
                <input type="text" 
                       name="feedback" 
                       class="form-control"
                       value="<?= $row['feedback']; ?>" 
                       required>
            </div>

            <div class="d-grid">
                <button type="submit" name="simpan" class="btn btn-primary">
                    Update
                </button>
                <a href="lihat_aduanadmin.php" class="btn btn-secondary mt-2">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

</body>
</html>