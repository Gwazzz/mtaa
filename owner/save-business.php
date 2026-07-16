<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../app/Services/BusinessService.php';
require_once __DIR__ . '/../app/Services/SlugService.php';

use App\Services\SlugService;

use App\Services\BusinessService;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-business.php');
    exit;
}

if (!isset($_SESSION['user_id'])) {

    $_SESSION['pending_business'] = $_POST;

    header("Location: " . BASE_URL . "/auth/login.php");

    exit;
}

$service = new BusinessService($pdo);
$slugService = new SlugService($pdo);

$data = [

    'owner_id'      => $_SESSION['user_id'],

    'category_id'   => (int)$_POST['category_id'],

    'business_name' => trim($_POST['business_name']),

    'slug'          => '',

    'description'   => trim($_POST['description']),

    'phone'         => trim($_POST['phone']),

    'whatsapp'      => trim($_POST['whatsapp']),

    'email'         => trim($_POST['email']),

    'website'       => trim($_POST['website']),

    'address'       => trim($_POST['address']),

    'county'        => trim($_POST['county']),

    'city'          => trim($_POST['city']),

    'area'          => trim($_POST['area']),

    'latitude' => $_POST['latitude'] ?: null,
	'longitude' => $_POST['longitude'] ?: null,

    'logo'          => null,

    'cover_image'   => null,

    'services'      => $_POST['services'] ?? [],

    'hours'         => $_POST['hours'] ?? [],

    'payments'      => $_POST['payments'] ?? [],

    'amenities'     => $_POST['amenities'] ?? [],

    'gallery'       => []

];

$data['slug'] = $slugService->generate(
    'businesses',
    'slug',
    $data['business_name']
);

if (!empty($_FILES['logo']['name'])) {

    $filename =
    uniqid() . '-' .
    basename($_FILES['logo']['name']);

    move_uploaded_file(

        $_FILES['logo']['tmp_name'],

        __DIR__ .
        '/../uploads/logos/' .
        $filename

    );

    $data['logo'] = $filename;
}
if (!empty($_FILES['cover_image']['name'])) {

    $filename =
    uniqid() . '-' .
    basename($_FILES['cover_image']['name']);

    move_uploaded_file(

        $_FILES['cover_image']['tmp_name'],

        __DIR__ .
        '/../uploads/covers/' .
        $filename

    );

    $data['cover_image'] = $filename;
}
try {

    $businessId = $service->create($data);

    $_SESSION['success'] =
        "Business submitted successfully.";

    header(
        "Location: dashboard.php"
    );

    exit;

}
catch(Exception $e){

    die($e->getMessage());

}
use App\Services\UploadService;

$upload = new UploadService();

$data['logo'] =
    $upload->upload($_FILES['logo'], 'logos');

$data['cover_image'] =
    $upload->upload($_FILES['cover_image'], 'covers');
	
	$gallery = [];

foreach ($_FILES['gallery']['tmp_name'] as $i => $tmp) {

    $gallery[] = $upload->upload([
        'name' => $_FILES['gallery']['name'][$i],
        'type' => $_FILES['gallery']['type'][$i],
        'tmp_name' => $tmp,
        'error' => $_FILES['gallery']['error'][$i],
        'size' => $_FILES['gallery']['size'][$i]
    ], 'gallery');

}

$data['gallery'] = $gallery;