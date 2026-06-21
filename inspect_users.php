<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'edubridge';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query('SELECT id, name, email, username, role, password FROM users');
    foreach ($stmt as $row) {
        echo implode(' | ', [
            $row['id'], 
            $row['email'], 
            $row['username'], 
            $row['role'], 
            substr($row['password'], 0, 10),
            strlen($row['password']),
        ]) . PHP_EOL;
    }
} catch (Exception $e) {
    echo 'ERROR: ' . $e->getMessage() . PHP_EOL;
}
