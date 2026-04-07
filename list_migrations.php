<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'ujikom';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT migration FROM migrations");
    $migrations = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Current Migrations in Database:\n";
    foreach ($migrations as $m) {
        echo "- $m\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
