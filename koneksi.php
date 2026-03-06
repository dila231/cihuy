<?php
$conn = mysqli_connect("localhost", "root", "", "try_out_buRury");
    if (!$conn) {
        die ("Koneksi gagal :" . mysqli_connect_error());
    }
?>