<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `doxaos_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;');
    echo "DATABASE_READY: doxaos_db created or already exists.\n";
} catch (Exception $e) {
    echo "DATABASE_ERROR: " . $e->getMessage() . "\n";
}
