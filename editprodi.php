<?php require_once 'navbar.php';
require_once 'class/Prodi.php';
$prodi = new Prodi();
if (isset($_GET['kode_prodi'])) {
    $kode_prodi = $_GET['kode_prodi'];
    $dataProdi = $prodi->getProdiById($kode_prodi);
} else {
    header("Location: data_prodi.php");
    exit();
}
?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h1>Edit Prodi</h1>
                    <form action="proses_prodi.php" method="POST">
                        <label for="kode_prodi">Kode Prodi:</label><br>
                        <input type="text" id="kode_prodi" name="kode_prodi" value="<?= $dataProdi['kode_prodi'] ?>" required><br><br>
                        <label for="nama_prodi">Nama Prodi:</label><br>
                        <input type="text" id="nama_prodi" name="nama_prodi" value="<?= $dataProdi['nama_prodi'] ?>" required><br><br>
                        <input type="hidden" name="kode_prodi_old" value="<?= $dataProdi['kode_prodi'] ?>">
                        <input type="submit" value="Update Prodi" name="update_prodi" class="btn btn-primary">
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>
