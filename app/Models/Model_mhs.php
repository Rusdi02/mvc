<?php

    /**
     * Model mahasiswa berfungsi untuk menjalankan query
     * Sebelum menggunakan query, load dulu library database
     */

    namespace Models;
    use Libraries\Database;

    class Model_mhs
    {
        private $dbh;

        public function __construct()
        {
            $db = new Database();
            $this->dbh = $db->getInstance();
        }

        function simpanData($nim,$nama)
        {
            $rs = $this->dbh->prepare("INSERT INTO mahasiswa (nim,nama) VALUES (?,?)");
            $rs->execute([$nim,$nama]);
        }

        function lihatData()
        {

            $rs = $this->dbh->query("SELECT * FROM mahasiswa");
            return $rs;
        }

        function lihatDataDetail($id)
        {

            $rs = $this->dbh->prepare("SELECT * FROM mahasiswa WHERE id=?");
            $rs->execute([$id]);
            return $rs->fetch();// kalau hasil query hanya satu, gunakan method fetch() bawaan PDO
        }

        // Fungsi untuk mengupdate data mahasiswa berdasarkan ID
        function updateData($id, $nim, $nama)
        {
            // Menggunakan prepared statement untuk keamanan (menghindari SQL injection)
            $sql = "UPDATE mahasiswa SET nim=?, nama=? WHERE id=?";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$nim, $nama, $id]);
        }

        // Fungsi untuk menghapus data mahasiswa berdasarkan ID
        function deleteData($id)
        {
            // Menggunakan prepared statement untuk keamanan
            $sql = "DELETE FROM mahasiswa WHERE id=?";
            $stmt = $this->dbh->prepare($sql);
            $stmt->execute([$id]);
        }

    }