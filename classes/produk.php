<?php
// classes/produk.php
// Gunakan path absolut relatif terhadap file ini agar require_once selalu benar
require_once __DIR__ . '/Database.php';

class Produk {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM produk ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}