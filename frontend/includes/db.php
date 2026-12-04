<?php
/**
 * Connects to MySQL using PDO. Other pages include this file to get $pdo.
 * If the connection fails, visitors see a friendly message and the real
 * error goes to the server log.
 * @author Franca
 */
require_once __DIR__ . '/../config/config.php';

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('Sorry, the site cannot reach its database right now. Please try again in a few minutes.');
}
