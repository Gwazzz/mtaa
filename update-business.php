<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit();
}

$userId = $_SESSION['user_id'];

$businessId   = (int)($_POST['business_id'] ?? 0);
$businessName = trim($_POST['business_name'] ?? '');
$category     = trim($_POST['category'] ?? '');
$description  = trim($_POST['description'] ?? '');
$phone        = trim($_POST['phone'] ?? '');
$email        = trim($_POST['email'] ?? '');
$website      = trim($_POST['website'] ?? '');
$location     = trim($_POST['location'] ?? '');

// Verify ownership
$check = $conn->prepare(
    "SELECT image
     FROM businesses
     WHERE id = ? AND user_id = ?"
);

$check->bind_param("ii", $businessId, $userId);
$check->execute();

$result = $check->get_result();

if ($result->num_rows === 0) {
    die("Access denied.");
}

$business = $result->fetch_assoc();
$currentImage = $business['image'];

$newImagePath = $currentImage;

/*
|--------------------------------------------------------------------------
| Upload New Image (Optional)
|--------------------------------------------------------------------------
*/

if (
    isset($_FILES['image']) &&
    $_FILES['image']['error'] === 0
) {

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

    $mimeType = mime_content_type(
        $_FILES['image']['tmp_name']
    );

    if (!in_array($mimeType, $allowedTypes)) {
        die("Only JPG, PNG and WEBP images are allowed.");
    }

    $extension = pathinfo(
        $_FILES['image']['name'],
        PATHINFO_EXTENSION
    );

    $newFileName =
        uniqid('business_', true)
        . '.'
        . $extension;

    $targetFile =
        $uploadDir . $newFileName;

    if (
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $targetFile
        )
    ) {

        // Delete old image if it exists
        if (
            !empty($currentImage) &&
            file_exists($currentImage)
        ) {
            unlink($currentImage);
        }

        $newImagePath = $targetFile;
    }
}

/*
|--------------------------------------------------------------------------
| Update Business
|--------------------------------------------------------------------------
*/

$update = $conn->prepare(
    "UPDATE businesses
     SET
        business_name = ?,
        category = ?,
        description = ?,
        phone = ?,
        email = ?,
        website = ?,
        location = ?,
        image = ?
     WHERE id = ? AND user_id = ?"
);

$update->bind_param(
    "ssssssssii",
    $businessName,
    $category,
    $description,
    $phone,
    $email,
    $website,
    $location,
    $newImagePath,
    $businessId,
    $userId
);

if ($update->execute()) {

    header(
        "Location: dashboard.php?updated=1"
    );
    exit();

} else {

    echo "Error updating business.";

}

$update->close();
$conn->close();

?>