<?php
/**
 * Migration: Add listing_likes table
 * Creates a table to track likes/unlikes for listings.
 * Uses IF NOT EXISTS for idempotency.
 */
$migrationName = '001_add_listing_likes';
$migrationsDir = __DIR__;

require_once __DIR__ . '/../config/database.php';

$pdo = getPDO();

$pdo->exec("
    CREATE TABLE IF NOT EXISTS listing_likes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        listing_id INT NOT NULL,
        user_id INT NULL,
        user_ip VARCHAR(100) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_like (listing_id, user_ip)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

echo "Migration {$migrationName} completed.\n";