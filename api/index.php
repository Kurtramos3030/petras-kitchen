<?php

$tmpDb = '/tmp/database.sqlite';
if (!file_exists($tmpDb)) {
    touch($tmpDb);
    try {
        $pdo = new PDO('sqlite:' . $tmpDb);
        $pdo->exec('CREATE TABLE IF NOT EXISTS event_bookings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(255) NOT NULL,
            phone VARCHAR(255) NOT NULL,
            email VARCHAR(255) NULL,
            event_date DATE NOT NULL,
            event_time VARCHAR(255) NULL,
            guests INTEGER NOT NULL DEFAULT 1,
            event_type VARCHAR(255) NOT NULL DEFAULT "Celebration",
            notes TEXT NULL,
            status VARCHAR(255) NOT NULL DEFAULT "pending",
            created_at DATETIME NULL,
            updated_at DATETIME NULL
        )');
    } catch (Throwable $e) {
    }
}

require __DIR__ . '/../public/index.php';
