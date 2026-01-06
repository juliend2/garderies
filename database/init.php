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

echo "Database initialized successfully!\n";

