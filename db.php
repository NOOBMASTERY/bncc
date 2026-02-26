<?php
// ===================================================
//  db.php – เชื่อมต่อฐานข้อมูล (PDO)
// ===================================================

require_once __DIR__ . '/config.php';

$pdo      = null;
$db_error = null;

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => true,
        PDO::ATTR_TIMEOUT            => 5,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (PDOException $e) {
    $db_error = $e->getMessage();
    // ไม่ exit() — แต่ละหน้าจะใช้ข้อมูล Mock แทนเมื่อ $pdo === null
}