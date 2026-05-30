<?php require_once 'navbar.php'; 
require_once 'class/Prodi.php';
$prodi = new Prodi();
$dataProdi = $prodi->getProdi();
?>

<div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <h1>Data Prodi</h1>
                <div class="card">
                    <div class="card-body">
    <a class="btn btn-primary" href="tambahprodi.php">Tambah Prodi</a><br><br>
        <table class="table table-bordered">
            <tr>
                <th>Kode Prodi</th>
                <th>Nama Prodi</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($dataProdi as $row): ?>
            <tr>
                <td><?php echo $row['kode_prodi']; ?></td>
                <td><?php echo $row['nama_prodi']; ?></td>
                <td>
                    <a class="btn btn-sm btn-warning" href="editprodi.php?kode_prodi=<?php echo $row['kode_prodi']; ?>">Edit</a>
                    <a class="btn btn-sm btn-danger" href="proses_prodi.php?kode_prodi=<?php echo $row['kode_prodi']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        </div>
        </div>
    </div>
    </div>

<?php require_once 'footer.php'; ?>