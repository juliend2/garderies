<?php

require_once __DIR__ . '/../config/database.php';

class Garderie {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($name, $address, $description = null, $url = null) {
        $stmt = $this->db->prepare("
            INSERT INTO garderies (name, address, description, url, created_at, updated_at)
            VALUES (:name, :address, :description, :url, datetime('now'), datetime('now'))
        ");

        $stmt->execute([
            ':name' => $name,
            ':address' => $address,
            ':description' => $description,
            ':url' => $url
        ]);

        return $this->db->lastInsertId();
    }

    public function findAll() {
        $stmt = $this->db->query("
            SELECT * FROM garderies 
            ORDER BY created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM garderies WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function update($id, $name, $address, $description = null, $url = null) {
        $stmt = $this->db->prepare("
            UPDATE garderies 
            SET name = :name, 
                address = :address, 
                description = :description, 
                url = :url,
                updated_at = datetime('now')
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':address' => $address,
            ':description' => $description,
            ':url' => $url
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM garderies WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}

