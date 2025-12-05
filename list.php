<h1 class="text-center">List Data Mahasiswa</h1>
    <table class="table table-bordered text-center border-dark">
        <thead class="table-secondary">
            <tr>
                <th scope="col">No</th>
                <th scope="col">NIM</th>
                <th scope="col">Nama Mahasiswa</th>
                <th scope="col">Tanggal Lahir</th>
                <th scope="col">Alamat</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            require 'koneksi.php';
            $tampil = $koneksi->query("SELECT * FROM mahasiswa");
            $no = 1;

            while ($data = $tampil->fetch_assoc()) {
            ?>
                <tr>
                    <th><?= $no++ ?></th>
                    <td><?= $data['nim'] ?></td>
                    <td><?= $data['nama_mhs'] ?></td>
                    <td><?= $data['tgl_lahir'] ?></td>
                    <td><?= $data['alamat'] ?></td>
                    <td>
                        <a href="index.php?page=edit&no=<?= $data['no']; ?>" 
                            class="btn btn-warning btn-sm">Edit
                        </a>
                        <a href="proses.php?delete=<?= $data['no']; ?>" 
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus
                        </a>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

<a href="index.php?page=create" class="btn btn-primary">Input Data Mahasiswa</a>
