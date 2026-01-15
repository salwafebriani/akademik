<?php
//session | cookies
session_start();
//cek login sudah ada atau belum
if(!isset($_SESSION['login'])){
    header("Location: login.php");
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-info navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">Akademik</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=datamhs">Data Mahasiswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=prodi">Data Prodi</a>
                    </li>
                </ul>
                <!-- Tombol Logout -->
                <div class="ms-auto">
                    <a href="index.php?page=profil" class="btn btn-warning btn-sm">
                        Edit Profil
                    </a>
                    <a href="logout.php"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin logout?')">
                    Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <?php
            $page = isset($_GET['page']) ? $_GET['page'] : 'home';
            switch ($page) {
                case 'home':
                    include 'home.php';
                    break;
                case 'datamhs':
                    include 'mahasiswa/list.php';
                    break;
                case 'mahasiswa_create':
                    include 'mahasiswa/create.php';
                    break;
                case 'mahasiswa_update':
                    include 'mahasiswa/edit.php';
                    break;
                case 'prodi':
                    include 'prodi/list.php';
                    break;
                case 'prodi_create':
                    include 'prodi/create.php';
                    break;
                case 'prodi_update':
                    include 'prodi/edit.php';
                    break;
                case 'profil':
                    include 'edit-profil.php';
                    break;
                default:
                    include 'home.php';
            }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>