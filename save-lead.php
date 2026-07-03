<?php

include "includes/db.php";

$slug = $_POST['business_slug'];

$name = trim($_POST['name']);

$phone = trim($_POST['phone']);

$message = trim($_POST['message']);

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
INSERT INTO leads
(
business_id,
name,
phone,
message
)
VALUES
(?,?,?,?)
");

$stmt->bind_param(
"isss",
$business_id,
$name,
$phone,
$message
);

$stmt->execute();

$conn->query("
UPDATE business_analytics
SET leads = leads + 1
WHERE business_id = $business_id
");

header("Location: business.php?slug=".$slug);
exit;