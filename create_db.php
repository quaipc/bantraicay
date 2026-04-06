<?php
$hostname = "127.0.0.1";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$hostname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "CREATE DATABASE IF NOT EXISTS Food";
    $pdo->exec($sql);
    echo "Database created successfully";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
