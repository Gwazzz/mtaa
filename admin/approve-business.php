<?php

include "admin-auth.php";
require_once "../includes/bootstrap.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid business ID.");
}

$stmt = $pdo->prepare("
    UPDATE businesses
    SET status = 'approved'
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location: businesses.php");
exit();