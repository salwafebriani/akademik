<?php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

// ambil email dari session
$email = $_SESSION['email'];

// ambil data user
$query = $koneksi->query("SELECT * FROM pengguna WHERE email='$email'");
$user = $query->fetch_assoc();

// proses update profil
if (isset($_POST['update'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $password = $_POST['password'];

    if ($password != '') {
        $pass = md5($password);
        $koneksi->query(
            "UPDATE pengguna 
             SET nama_lengkap='$nama_lengkap', password='$pass'
             WHERE email='$email'"
        );
    } else {
        $koneksi->query(
            "UPDATE pengguna 
             SET nama_lengkap='$nama_lengkap'
             WHERE email='$email'"
        );
    }

    // kembali ke halaman sebelumnya
    header("Location: index.php?success=profil");
    exit;
}
?>

<h2>Edit Profil</h2>

<form method="post">
    <!-- Email -->
    <div class="mb-3">
        <label>Email</label>
        <input type="email" class="form-control"
               value="<?= $user['email']; ?>" readonly>
    </div>

    <!-- Nama Lengkap -->
    <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap"
               class="form-control"
               value="<?= $user['nama_lengkap']; ?>" required>
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label>Password Baru</label>
        <input type="password" name="password" class="form-control">
        <small class="text-muted">
            Kosongkan jika tidak ingin mengganti password
        </small>
    </div>

    <button type="submit" name="update" class="btn btn-primary">
        Simpan Perubahan
    </button>
</form>

</div>
</body>
</html>