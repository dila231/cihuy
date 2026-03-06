<?php
include "koneksi.php";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $cek = mysqli_query($conn,
        "SELECT * FROM admin 
         WHERE username='$user' AND password='$pass'"
    );

    if (mysqli_num_rows($cek) > 0) {
        header("location:lihat_aduanAdmin.php");
    } else {
        $error = "Login gagal";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <title>Login</title>
</head>
<body class="bg-light">
   
        <div class="container mt-5">
            <div class="row">
            <div class="card">

            <h3 class="mb-4 text-center">Login</h3>

            <form method="post">
            <div class="mb-3">
            <div class="form-floating mb-4">

    
  <input type="text" class="form-control" id="floatingInput" name="username" placeholder="name@example.com">
  <label for="floatingInput">Username</label>
</div>
<div class="form-floating">
  <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password">
  <label for="floatingPassword">Password</label>
  <div class="d-grid">
<button type="submit" name="login" class="btn btn-success  mt-4">Login</button>

</div>
</div>
</form>

 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

</body>
</html>