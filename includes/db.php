<?php
// includes/db.php

$host = 'sql210.infinityfree.com';
$dbname = 'if0_42358868_db_aether';
$username = 'if0_42358868';
$password = 'U0SAgDjpALtlip';

try {
    // Koneksi utama ke database yang sudah dibuat di hosting/XAMPP
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>