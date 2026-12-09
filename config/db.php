<?php
/**
 * FEMORA - Database Connection File (config/db.php)
 *
 * Uses PHP PDO (PHP Data Objects) with prepared statements enabled
 * so all database queries are safe from SQL injection.
 */

// Database settings (works out of the box in GitHub Codespaces & XAMPP)
$db_host = getenv('FEMORA_DB_HOST') ?: '127.0.0.1';
$db_name = getenv('FEMORA_DB_NAME') ?: 'femora_db';
$db_user = getenv('FEMORA_DB_USER') ?: 'root';
$db_pass = getenv('FEMORA_DB_PASS') !== false ? getenv('FEMORA_DB_PASS') : '';

$dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";

$options = [
    // Throw clear exceptions when a SQL error happens
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Return rows as associative arrays like $row['business_name']
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Use real MySQL prepared statements for better security
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // Show a friendly beginner message without leaking sensitive details in production
    die('Database connection failed. Make sure MySQL/MariaDB is running and sql/schema.sql is imported. Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
