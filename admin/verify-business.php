<?php

require_once "../includes/bootstrap.php";
require_once "admin-auth.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid business ID.");
}

$stmt = $pdo->prepare("
    UPDATE businesses
    SET verified = 1
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location: businesses.php");
exit;