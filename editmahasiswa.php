<?php require_once 'navbar.php';
require_once 'class/Prodi.php';
require_once 'class/Mahasiswa.php';
$prodi = new Prodi();
$dataProdi = $prodi->getProdi();
$mahasiswa = new Mahasiswa();
if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];
    $dataMahasiswa = $mahasiswa->getMahasiswaById($nim);
} else {
    header("Location: data_mahasiswa.php");
    exit();
}
?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h1>Edit Mahasiswa</h1>
                    <form action="proses_mahasiswa.php" method="POST">
                        <input type="hidden" name="nim_old" value="<?php echo $dataMahasiswa['NIM']; ?>">
                        <label for="nim">NIM:</label><br>
                        <input class="form-control" type="text" id="nim" name="nim" value="<?php echo $dataMahasiswa['NIM']; ?>" required><br><br>
                        <label for="nama_mahasiswa">Nama Mahasiswa:</label><br>
                        <input class="form-control" type="text" id="nama_mahasiswa" name="nama_mahasiswa" value="<?php echo $dataMahasiswa['nama_mahasiswa']; ?>" required><br><br>
                        <label for="jenis_kelamin">Jenis Kelamin:</label><br>
                        <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" <?php echo ($dataMahasiswa['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?php echo ($dataMahasiswa['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                        </select><br><br>
                        <label for="tanggal_lahir">Tanggal Lahir:</label><br>
                        <input class="form-control" type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo $dataMahasiswa['tanggal_lahir']; ?>" required><br><br>
                        <label for="alamat">Alamat:</label><br>
                        <textarea class="form-control" id="alamat" name="alamat" rows="4" required><?php echo $dataMahasiswa['alamat']; ?></textarea><br><br>
                        <label for="kode_prodi">Kode Prodi:</label><br>
                        <select class="form-control" id="kode_prodi" name="kode_prodi" required>
                            <option value="">Pilih Kode Prodi</option>
                            <?php foreach($dataProdi as $row): ?>
                                <option value="<?php echo $row['kode_prodi']; ?>" <?php echo ($row['kode_prodi'] == $dataMahasiswa['kode_prodi']) ? 'selected' : ''; ?>><?php echo $row['nama_prodi']; ?></option>
                            <?php endforeach; ?>
                        </select><br><br>
                        <input type="submit" value="Update Mahasiswa" name="update_mahasiswa" class="btn btn-primary">
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>

