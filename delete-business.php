<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid business ID.");
}

$businessId = (int)$_GET['id'];
$userId = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| Verify ownership and get image path
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare(
    "SELECT image
     FROM businesses
     WHERE id = ? AND user_id = ?"
);

$stmt->bind_param("ii", $businessId, $userId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Business not found or access denied.");
}

$business = $result->fetch_assoc();
$imagePath = $business['image'];

$stmt->close();

/*
|--------------------------------------------------------------------------
| Delete database record
|--------------------------------------------------------------------------
*/

$delete = $conn->prepare(
    "DELETE FROM businesses
     WHERE id = ? AND user_id = ?"
);

$delete->bind_param("ii", $businessId, $userId);

if ($delete->execute()) {

    // Delete image file if it exists
    if (
        !empty($imagePath) &&
        file_exists($imagePath)
    ) {
        unlink($imagePath);
    }

    header("Location: dashboard.php?deleted=1");
    exit();

} else {

    echo "Error deleting business.";

}

$delete->close();
$conn->close();

?>