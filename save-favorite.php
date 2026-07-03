<?php

session_start();

include "includes/db.php";

if(!isset($_SESSION["user_id"])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$slug = $_GET['slug'] ?? '';

$stmt = $conn->prepare("
SELECT id
FROM businesses
WHERE slug = ?
");

$stmt->bind_param("s",$slug);
$stmt->execute();

$result = $stmt->get_result();
$business = $result->fetch_assoc();

$stmt->close();

if(!$business){
    die("Business not found");
}

$business_id = $business['id'];

$stmt = $conn->prepare("
INSERT INTO favorites
(
user_id,
business_id
)
VALUES
(?,?)
");

$stmt->bind_param(
"ii",
$user_id,
$business_id
);

$stmt->execute();

header("Location: business.php?slug=".$slug);
exit;