<?php

if(isset($_POST['tambah_mahasiswa'])) {
    require_once 'class/Mahasiswa.php';
    $mahasiswa = new Mahasiswa();
    $nim = $_POST['nim'];
    $nama = $_POST['nama_mahasiswa'];
    $kode_prodi = $_POST['kode_prodi'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $mahasiswa->addMahasiswa($nim, $nama, $jenis_kelamin, $tanggal_lahir, $alamat, $kode_prodi);
    header("Location: data_mahasiswa.php");
}

if(isset($_POST['update_mahasiswa'])) {
    require_once 'class/Mahasiswa.php';
    $mahasiswa = new Mahasiswa();
    $nim_old = $_POST['nim_old'];
    $nim = $_POST['nim'];
    $nama = $_POST['nama_mahasiswa'];
    $kode_prodi = $_POST['kode_prodi'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    if ($nim_old != $nim) {
        // Jika NIM diubah, hapus data lama dan tambahkan data baru
        $mahasiswa->deleteMahasiswa($nim_old);
        $mahasiswa->addMahasiswa($nim, $nama, $jenis_kelamin, $tanggal_lahir, $alamat, $kode_prodi);
    } else {
        // Jika NIM tidak diubah, cukup update data
        $mahasiswa->updateMahasiswa($nim, $nama, $jenis_kelamin, $tanggal_lahir, $alamat, $kode_prodi);
    }
    header("Location: data_mahasiswa.php");
}

if(isset($_GET['nim'])) {
    require_once 'class/Mahasiswa.php';
    $mahasiswa = new Mahasiswa();
    $nim = $_GET['nim'];
    $mahasiswa->deleteMahasiswa($nim);
    header("Location: data_mahasiswa.php");
}