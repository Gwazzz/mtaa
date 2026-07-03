<?php

include "includes/db.php";

$slug = $_GET['slug'] ?? '';

if(empty($slug)){
    die("Invalid business");
}

$stmt = $conn->prepare("
SELECT id, phone
FROM businesses
WHERE slug = ?
LIMIT 1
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

$conn->query("
UPDATE business_analytics
SET calls = calls + 1
WHERE business_id = $business_id
");

header("Location: tel:".$business['phone']);
exit;