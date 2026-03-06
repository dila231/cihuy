<?php
include "koneksi.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $hapus = mysqli_query($conn, 
        "DELETE FROM input_aspirasi WHERE id_pelaporan='$id'"
    );

    if($hapus){
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location='lihat_aduanAdmin.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal dihapus!');
                window.location='lihat_aduanAdmin.php';
              </script>";
    }

}else{
    echo "<script>
            alert('ID tidak ditemukan!');
            window.location='lihat_aduanAdmin.php';
          </script>";
}
?>