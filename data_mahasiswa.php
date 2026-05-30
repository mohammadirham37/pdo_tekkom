<?php require_once 'navbar.php';
require_once 'class/Mahasiswa.php';
$mahasiswa = new Mahasiswa();
$dataMahasiswa = $mahasiswa->getMahasiswa();
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1>Data Mahasiswa</h1>
            <a class="btn btn-primary" href="tambahmahasiswa.php">Tambah Mahasiswa</a><br><br>
            <table class="table table-bordered">
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>Kode Prodi</th>
                    <th>Aksi</th>
                </tr>
                <?php foreach($dataMahasiswa as $row): ?>
                <tr>
                    <td><?php echo $row['NIM']; ?></td>
                    <td><?php echo $row['nama_mahasiswa']; ?></td>
                    <td><?php echo $row['jenis_kelamin']; ?></td>
                    <td><?php echo $row['tanggal_lahir']; ?></td>
                    <td><?php echo $row['alamat']; ?></td>
                    <td><?php echo $row['kode_prodi']; ?></td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="editmahasiswa.php?nim=<?php echo $row['NIM']; ?>">Edit</a>
                        <a class="btn btn-sm btn-danger" href="proses_mahasiswa.php?nim=<?php echo $row['NIM']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
