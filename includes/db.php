<?php

// Detect local or live server
$isLocal = in_array($_SERVER['HTTP_HOST'], [
    'localhost',
    '127.0.0.1'
]);

if ($isLocal) {

    $host = "localhost";
    $database = "mtaa";
    $user = "root";
    $password = "";

} else {

    // Change these when you upload to your hosting
    $host = "localhost";
    $database = "mtaa";
    $user = "YOUR_DATABASE_USER";
    $password = "YOUR_DATABASE_PASSWORD";

}

$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

$options = [

    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    PDO::ATTR_EMULATE_PREPARES => false,

];

try {

    $pdo = new PDO(
        $dsn,
        $user,
        $password,
        $options
    );

} catch (PDOException $e) {

    die("Database connection failed: " . $e->getMessage());

}