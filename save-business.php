<?php

include 'includes/db.php';

/*
Expected table structure:

businesses
-----------
id
business_name
category
description
phone
email
website
location
image
created_at
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: add-business.php");
    exit();
}

// Collect form data
$business_name = trim($_POST['business_name'] ?? '');
$category      = trim($_POST['category'] ?? '');
$description   = trim($_POST['description'] ?? '');
$phone         = trim($_POST['phone'] ?? '');
$email         = trim($_POST['email'] ?? '');
$website       = trim($_POST['website'] ?? '');
$location      = trim($_POST['location'] ?? '');

// Basic validation
if (
    empty($business_name) ||
    empty($category) ||
    empty($description) ||
    empty($phone) ||
    empty($location)
) {
    die("Please fill in all required fields.");
}

// Default image value
$imagePath = "";

// Handle image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $allowedTypes = [
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/webp'
    ];

    $fileType = mime_content_type($_FILES['image']['tmp_name']);

    if (!in_array($fileType, $allowedTypes)) {
        die("Only JPG, PNG and WEBP images are allowed.");
    }

    $extension = pathinfo(
        $_FILES['image']['name'],
        PATHINFO_EXTENSION
    );

    $newFileName = uniqid('business_', true) . "." . $extension;

    $targetFile = $uploadDir . $newFileName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $imagePath = $targetFile;
    }
}
//before the insert statement.GET BACK
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Save to database
$sql = "INSERT INTO businesses
(
user_id,
business_name,
category,
description,
phone,
email,
website,
location,
image
)
VALUES
(
?, ?, ?, ?, ?, ?, ?, ?, ?
)";
$stmt = $conn->prepare($sql);
$stmt->bind_param(
"issssssss",
$user_id,
$business_name,
$category,
$description,
$phone,
$email,
$website,
$location,
$imagePath
);

if ($stmt->execute()) {

    header("Location: add-business.php?success=1");
    exit();

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>