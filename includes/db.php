<?php

$isLocal = in_array($_SERVER['HTTP_HOST'], [
    'localhost',
    '127.0.0.1'
]);

if ($isLocal) {

    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "mtaa";

} else {

    // Replace these with your hosting details
    $host = "localhost";
    $user = "YOUR_DATABASE_USER";
    $password = "YOUR_DATABASE_PASSWORD";
    $database = "YOUR_DATABASE_NAME";

}

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");