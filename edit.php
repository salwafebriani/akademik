<?php
require 'koneksi.php';

$no = $_GET['no']; 
$query = $koneksi->query("SELECT * FROM mahasiswa WHERE no='$no'");
$data = $query->fetch_assoc();
?>

<h1>Edit Data Mahasiswa</h1>

<form action="proses.php" method="post">

    <!-- NO sebagai primary key -->
    <input type="hidden" name="no" value="<?= $data['no'] ?>">

    <div class="mb-3">
        <label class="form-label">NIM</label>
        <input type="text" class="form-control" name="nim" value="<?= $data['nim'] ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Mahasiswa</label>
        <input type="text" class="form-control" name="nama_mhs" value="<?= $data['nama_mhs'] ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" class="form-control" name="tgl_lahir" value="<?= $data['tgl_lahir'] ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea class="form-control" name="alamat"><?= $data['alamat'] ?></textarea>
    </div>

    <button type="submit" name="update" class="btn btn-primary">Simpan</button>
    <a href="index.php?page=mahasiswa" class="btn btn-secondary">Batal</a>
</form>
