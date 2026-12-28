<?php
$host = 'db';
$db   = 'espace_membres';
$user = 'root';
$pass = 'rootpass';

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('DB Connection Error: ' . $e->getMessage());
    die('Database connection failed.');
}