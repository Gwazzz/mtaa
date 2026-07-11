<?php
use App\Services\UploadService;

$upload = new UploadService();
require_once "../includes/bootstrap.php";
require_once "owner-auth.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$userId = $_SESSION['user_id'];

$businessId = (int)$_POST['business_id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM businesses
    WHERE id = ?
    AND owner_id = ?
    LIMIT 1
");

$stmt->execute([$businessId, $userId]);

$business = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$business) {
    die("Business not found.");
}
$businessName = trim($_POST['business_name']);
$categoryId   = (int)$_POST['category_id'];

$description  = trim($_POST['description']);

$phone        = trim($_POST['phone']);
$whatsapp     = trim($_POST['whatsapp']);
$email        = trim($_POST['email']);
$website      = trim($_POST['website']);

$county       = trim($_POST['county']);
$city         = trim($_POST['city']);
$area         = trim($_POST['area']);
$address      = trim($_POST['address']);
$errors = [];

if ($businessName == "") {
    $errors[] = "Business name is required.";
}

if ($categoryId <= 0) {
    $errors[] = "Choose a category.";
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}

if (!empty($website) &&
    !filter_var($website, FILTER_VALIDATE_URL)) {
    $errors[] = "Invalid website URL.";
}

if ($errors) {

    $_SESSION['errors'] = $errors;

    header("Location: edit-business.php");

    exit;
}
$stmt = $pdo->prepare("
UPDATE businesses SET

business_name=?,
category_id=?,
description=?,

phone=?,
whatsapp=?,
email=?,
website=?,

county=?,
city=?,
area=?,
address=?,

logo=?,
cover_image=?

WHERE id=?
$stmt->execute([

$businessName,
$categoryId,
$description,

$phone,
$whatsapp,
$email,
$website,

$county,
$city,
$area,
$address,

$logo,
$cover,

$businessId

]);
$stmt->execute([

$businessName,
$categoryId,
$description,

$phone,
$whatsapp,
$email,
$website,

$county,
$city,
$area,
$address,

$businessId

]);
$_SESSION['success'] =
"Business updated successfully.";
try{

    // uploads
$logo = $business['logo'];

if (!empty($_FILES['logo']['name'])) {

    $upload->delete(
        "../uploads/logos",
        $business['logo']
    );

    $logo = $upload->upload(
        $_FILES['logo'],
        "../uploads/logos"
    );

}
$cover = $business['cover_image'];

if (!empty($_FILES['cover_image']['name'])) {

    $upload->delete(
        "../uploads/covers",
        $business['cover_image']
    );

    $cover = $upload->upload(
        $_FILES['cover_image'],
        "../uploads/covers"
    );

}

}catch(Exception $e){

    $_SESSION['error']=$e->getMessage();

    header("Location: edit-business.php");

    exit;

}
header("Location: edit-business.php");

exit;