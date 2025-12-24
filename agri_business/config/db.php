<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_HOST = "firstlink.cluster-czkcra7iguxq.eu-west-1.rds.amazonaws.com";
$DB_NAME = "temp_devdb";
$DB_USER = "puneadmin";
$DB_PASS = "4ptDJfkGCDm3omqN";
$DB_PORT = "3306";

try {
    $dsn = "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4";

    $conn = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false
    ]);

} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}
