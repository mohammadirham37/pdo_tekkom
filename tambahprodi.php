<?php require_once 'navbar.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h1>Tambah Prodi</h1>
                    <form action="proses_prodi.php" method="POST">
                        <label for="kode_prodi">Kode Prodi:</label><br>
                        <input type="text" id="kode_prodi" name="kode_prodi" required><br><br>
                        <label for="nama_prodi">Nama Prodi:</label><br>
                        <input type="text" id="nama_prodi" name="nama_prodi" required><br><br>
                        <input type="submit" value="Tambah Prodi" name="tambah_prodi" class="btn btn-success">
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>