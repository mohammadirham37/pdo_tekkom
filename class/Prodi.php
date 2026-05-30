<?php
class Prodi {

    private $db;

    public function __construct()
    {
        $this->db = require 'koneksi.php';
    }

    public function getProdi()
    {
        $stmt = $this->db->prepare("SELECT * FROM prodi");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addProdi($kode_prodi,$nama_prodi)
    {
        $stmt = $this->db->prepare("INSERT INTO prodi (kode_prodi, nama_prodi) VALUES (:kode_prodi, :nama_prodi)");
        $stmt->bindParam(':kode_prodi', $kode_prodi);
        $stmt->bindParam(':nama_prodi', $nama_prodi);
        $stmt->execute();
    }

    public function getProdiById($kode_prodi)
    {
        $stmt = $this->db->prepare("SELECT * FROM prodi WHERE kode_prodi = :kode_prodi");
        $stmt->bindParam(':kode_prodi', $kode_prodi);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProdi($kode_prodi, $nama_prodi)
    {
        $stmt = $this->db->prepare("UPDATE prodi SET nama_prodi = :nama_prodi WHERE kode_prodi = :kode_prodi");
        $stmt->bindParam(':kode_prodi', $kode_prodi);
        $stmt->bindParam(':nama_prodi', $nama_prodi);
        $stmt->execute();
    }

    public function deleteProdi($kode_prodi)
    {
        $stmt = $this->db->prepare("DELETE FROM prodi WHERE kode_prodi = :kode_prodi");
        $stmt->bindParam(':kode_prodi', $kode_prodi);
        $stmt->execute();
    }
}