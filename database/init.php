<?php

require_once __DIR__ . '/../config/database.php';

$db = Database::getInstance()->getConnection();

// Create garderies table
$db->exec("
    CREATE TABLE IF NOT EXISTS garderies (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        address TEXT NOT NULL,
        description TEXT,
        url TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Create details table
$db->exec("
    CREATE TABLE IF NOT EXISTS details (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        value_name TEXT NOT NULL,
        value_description TEXT,
        value_type TEXT NOT NULL CHECK(value_type IN ('yes/no', 'text', 'date')),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Create garderie_details table
$db->exec("
    CREATE TABLE IF NOT EXISTS garderie_details (
        detail_id INTEGER NOT NULL,
        garderie_id INTEGER NOT NULL,
        value TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (detail_id, garderie_id),
        FOREIGN KEY (detail_id) REFERENCES details(id) ON DELETE CASCADE,
        FOREIGN KEY (garderie_id) REFERENCES garderies(id) ON DELETE CASCADE
    )
");

echo "Database initialized successfully!\n";

