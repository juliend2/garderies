<?php

require_once __DIR__ . '/../config/database.php';

class GarderieDetail {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function setValue($detailId, $garderieId, $value) {
        // Check if record exists
        $stmt = $this->db->prepare("
            SELECT * FROM garderie_details 
            WHERE detail_id = :detail_id AND garderie_id = :garderie_id
        ");
        $stmt->execute([
            ':detail_id' => $detailId,
            ':garderie_id' => $garderieId
        ]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update existing record
            $stmt = $this->db->prepare("
                UPDATE garderie_details 
                SET value = :value, updated_at = datetime('now')
                WHERE detail_id = :detail_id AND garderie_id = :garderie_id
            ");
            return $stmt->execute([
                ':detail_id' => $detailId,
                ':garderie_id' => $garderieId,
                ':value' => $value
            ]);
        } else {
            // Insert new record
            $stmt = $this->db->prepare("
                INSERT INTO garderie_details (detail_id, garderie_id, value, created_at, updated_at)
                VALUES (:detail_id, :garderie_id, :value, datetime('now'), datetime('now'))
            ");
            return $stmt->execute([
                ':detail_id' => $detailId,
                ':garderie_id' => $garderieId,
                ':value' => $value
            ]);
        }
    }

    public function getValue($detailId, $garderieId) {
        $stmt = $this->db->prepare("
            SELECT value FROM garderie_details 
            WHERE detail_id = :detail_id AND garderie_id = :garderie_id
        ");
        $stmt->execute([
            ':detail_id' => $detailId,
            ':garderie_id' => $garderieId
        ]);
        $result = $stmt->fetch();
        return $result ? $result['value'] : null;
    }

    public function getValuesForGarderie($garderieId) {
        $stmt = $this->db->prepare("
            SELECT gd.detail_id, gd.value, d.value_name, d.value_type, d.value_description
            FROM garderie_details gd
            INNER JOIN details d ON gd.detail_id = d.id
            WHERE gd.garderie_id = :garderie_id
        ");
        $stmt->execute([':garderie_id' => $garderieId]);
        return $stmt->fetchAll();
    }

    public function deleteValue($detailId, $garderieId) {
        $stmt = $this->db->prepare("
            DELETE FROM garderie_details 
            WHERE detail_id = :detail_id AND garderie_id = :garderie_id
        ");
        return $stmt->execute([
            ':detail_id' => $detailId,
            ':garderie_id' => $garderieId
        ]);
    }
}
