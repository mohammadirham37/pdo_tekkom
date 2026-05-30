<?php

class Mahasiswa {

    private $db;

    public function __construct()
    {
        $this->db = require 'koneksi.php';
    }

    public function getMahasiswa()
    {
        $stmt = $this->db->prepare("SELECT * FROM mahasiswa");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addMahasiswa($NIM, $nama_mahasiswa, $jenis_kelamin, $tanggal_lahir, $alamat, $kode_prodi)
    {
        $stmt = $this->db->prepare("INSERT INTO mahasiswa (NIM, nama_mahasiswa, jenis_kelamin, tanggal_lahir, alamat, kode_prodi) VALUES (:NIM, :nama_mahasiswa, :jenis_kelamin, :tanggal_lahir, :alamat, :kode_prodi)");
        $stmt->bindParam(':NIM', $NIM);
        $stmt->bindParam(':nama_mahasiswa', $nama_mahasiswa);
        $stmt->bindParam(':jenis_kelamin', $jenis_kelamin);
        $stmt->bindParam(':tanggal_lahir', $tanggal_lahir);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':kode_prodi', $kode_prodi);
        $stmt->execute();
    }

    public function getMahasiswaById($NIM)
    {
        $stmt = $this->db->prepare("SELECT * FROM mahasiswa WHERE NIM = :NIM");
        $stmt->bindParam(':NIM', $NIM);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateMahasiswa($NIM, $nama_mahasiswa, $jenis_kelamin, $tanggal_lahir, $alamat, $kode_prodi)
    {
        $stmt = $this->db->prepare("UPDATE mahasiswa SET nama_mahasiswa = :nama_mahasiswa, jenis_kelamin = :jenis_kelamin, tanggal_lahir = :tanggal_lahir, alamat = :alamat, kode_prodi = :kode_prodi WHERE NIM = :NIM");
        $stmt->bindParam(':NIM', $NIM);
        $stmt->bindParam(':nama_mahasiswa', $nama_mahasiswa);
        $stmt->bindParam(':jenis_kelamin', $jenis_kelamin);
        $stmt->bindParam(':tanggal_lahir', $tanggal_lahir);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':kode_prodi', $kode_prodi);
        $stmt->execute();
    }

    public function deleteMahasiswa($NIM)
    {
        $stmt = $this->db->prepare("DELETE FROM mahasiswa WHERE NIM = :NIM");
        $stmt->bindParam(':NIM', $NIM);
        $stmt->execute();
    }
}