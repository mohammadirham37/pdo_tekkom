<?php


if(isset($_POST['tambah_prodi'])) {
    require_once 'class/Prodi.php';
    $prodi = new Prodi();
    $kode_prodi = $_POST['kode_prodi'];
    $nama_prodi = $_POST['nama_prodi'];
    $prodi->addProdi($kode_prodi, $nama_prodi);
    header("Location: data_prodi.php");
}

if(isset($_POST['update_prodi'])) {
    require_once 'class/Prodi.php';
    $prodi = new Prodi();
    $kode_prodi_old = $_POST['kode_prodi_old'];
    $kode_prodi = $_POST['kode_prodi'];
    $nama_prodi = $_POST['nama_prodi'];
    if ($kode_prodi_old != $kode_prodi) {
        // Jika kode_prodi diubah, hapus data lama dan tambahkan data baru
        $prodi->deleteProdi($kode_prodi_old);
        $prodi->addProdi($kode_prodi, $nama_prodi);
    } else {
        // Jika kode_prodi tidak diubah, cukup update nama_prodi
        $prodi->updateProdi($kode_prodi, $nama_prodi);
    }
    header("Location: data_prodi.php");
}

if(isset($_GET['kode_prodi'])) {
    require_once 'class/Prodi.php';
    $prodi = new Prodi();
    $kode_prodi = $_GET['kode_prodi'];
    $prodi->deleteProdi($kode_prodi);
    header("Location: data_prodi.php");
}