<?php
// classes/Database.php
class Database {
    private $host = "127.0.0.1";
    private $dbname = "db_tugas7";
    private $username = "root";
    private $password = "";

    public function getConnection() {
        try {
            $pdo = new PDO("mysql:host=".$this->host.";dbname=".$this->dbname.";charset=utf8mb4",
                           $this->username,
                           $this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die("Koneksi gagal: " . $e->getMessage());
        }
    }
}