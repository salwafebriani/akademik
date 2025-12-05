<?php
// Include file koneksi
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $nim        = $_POST['nim'];
    $nama_mhs   = $_POST['nama_mhs'];
    $tgl_lahir  = $_POST['tgl_lahir'];
    $alamat     = $_POST['alamat'];

    $query = "INSERT INTO mahasiswa (nim, nama_mhs, tgl_lahir, alamat)
              VALUES ('$nim', '$nama_mhs', '$tgl_lahir', '$alamat')";
    $sql = $koneksi->query($query);

    if ($sql) {
        header("Location: index.php?page=datamhs");
        exit();
    } else {
        echo "Gagal menyimpan data mahasiswa!";
    }
}

if (isset($_POST['update'])) {
    $no         = $_POST['no'];
    $nim        = $_POST['nim'];
    $nama_mhs   = $_POST['nama_mhs'];
    $tgl_lahir  = $_POST['tgl_lahir'];
    $alamat     = $_POST['alamat'];

    $query = "UPDATE mahasiswa 
              SET nim='$nim', nama_mhs='$nama_mhs', tgl_lahir='$tgl_lahir', alamat='$alamat'
              WHERE no='$no'";
    $sql = $koneksi->query($query);

    if ($sql) {
        header("Location: index.php?page=datamhs");
        exit();
    } else {
        echo "Gagal mengupdate data mahasiswa!";
    }
}


if (isset($_GET['delete'])) {
    $no = $_GET['delete'];

    $query = "DELETE FROM mahasiswa WHERE no='$no'";
    $sql = $koneksi->query($query);

    if ($sql) {
        header("Location: index.php?page=datamhs");
        exit();
    } else {
        echo "Gagal menghapus data mahasiswa!";
    }
}
