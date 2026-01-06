<?php

require_once __DIR__ . '/../config/database.php';

class Detail {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($valueName, $valueDescription, $valueType) {
        $stmt = $this->db->prepare("
            INSERT INTO details (value_name, value_description, value_type, created_at, updated_at)
            VALUES (:value_name, :value_description, :value_type, datetime('now'), datetime('now'))
        ");

        $stmt->execute([
            ':value_name' => $valueName,
            ':value_description' => $valueDescription,
            ':value_type' => $valueType
        ]);

        return $this->db->lastInsertId();
    }

    public function findAll() {
        $stmt = $this->db->query("
            SELECT * FROM details 
            ORDER BY created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM details WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function update($id, $valueName, $valueDescription, $valueType) {
        $stmt = $this->db->prepare("
            UPDATE details 
            SET value_name = :value_name, 
                value_description = :value_description, 
                value_type = :value_type,
                updated_at = datetime('now')
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id,
            ':value_name' => $valueName,
            ':value_description' => $valueDescription,
            ':value_type' => $valueType
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM details WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
