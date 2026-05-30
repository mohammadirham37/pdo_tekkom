<?php require_once 'navbar.php';
require_once 'class/Prodi.php';
$prodi = new Prodi();
$dataProdi = $prodi->getProdi();
?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h1>Tambah Mahasiswa</h1>
                    <form action="proses_mahasiswa.php" method="POST">
                        <label for="nim">NIM:</label><br>
                        <input class="form-control" type="text" id="nim" name="nim" required><br><br>
                        <label for="nama_mahasiswa">Nama Mahasiswa:</label><br>
                        <input class="form-control" type="text" id="nama_mahasiswa" name="nama_mahasiswa" required><br><br>
                        <label for="jenis_kelamin">Jenis Kelamin:</label><br>
                        <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select><br><br>
                        <label for="tanggal_lahir">Tanggal Lahir:</label><br>
                        <input class="form-control" type="date" id="tanggal_lahir" name="tanggal_lahir" required><br><br>
                        <label for="alamat">Alamat:</label><br>
                        <textarea class="form-control" id="alamat" name="alamat" rows="4" required></textarea><br><br>
                        <label for="kode_prodi">Kode Prodi:</label><br>
                        <select class="form-control" id="kode_prodi" name="kode_prodi" required>
                            <option value="">Pilih Kode Prodi</option>
                            <?php foreach($dataProdi as $row): ?>
                                <option value="<?php echo $row['kode_prodi']; ?>"><?php echo $row['nama_prodi']; ?></option>
                            <?php endforeach; ?>
                        </select><br><br>
                        <input type="submit" value="Tambah Mahasiswa" name="tambah_mahasiswa" class="btn btn-primary">
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>

