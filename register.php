<?php
session_start();

// jika sudah login, tidak boleh akses register
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

require 'koneksi.php';

// proses register
if (isset($_POST['register'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    // cek email sudah terdaftar
    $cek = $koneksi->query(
        "SELECT * FROM pengguna WHERE email='$email'"
    );

    if ($cek->num_rows > 0) {
        $error = "Email sudah terdaftar";
    } else {
        $simpan = $koneksi->query(
            "INSERT INTO pengguna (nama_lengkap, email, password) 
             VALUES ('$nama_lengkap', '$email', '$pass')"
        );

        if ($simpan) {
            // redirect ke login
            header("Location: login.php?register=success");
            exit;
        } else {
            $error = "Registrasi gagal";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
    <h1>Register</h1>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <!-- Nama Lengkap -->
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input name="nama_lengkap" type="text"
                   class="form-control" required>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input name="email" type="email"
                   class="form-control" required>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input name="password" type="password"
                   class="form-control" required>
        </div>

        <button type="submit" name="register" class="btn btn-success">
            Daftar
        </button>

        <p class="mt-3">
            Sudah punya akun?
            <a href="login.php">Login</a>
        </p>
    </form>
</div>
</body>
</html>