<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../app/Services/BusinessService.php';
require_once __DIR__ . '/../app/Services/UploadService.php';

use App\Services\BusinessService;
use App\Services\UploadService;

if (!isset($_SESSION['user_id'])) {

    header("Location: " . BASE_URL . "/auth/login.php");
    exit;

}

if (empty($_SESSION['pending_business'])) {

    die("No pending business registration found.");

}

$data = $_SESSION['pending_business'];

$data['owner_id'] = $_SESSION['user_id'];

$upload = new UploadService();

/*
|--------------------------------------------------------------------------
| Logo
|--------------------------------------------------------------------------
*/

$data['logo'] = null;

if (!empty($_FILES['logo']['name'])) {

    $data['logo'] = $upload->upload($_FILES['logo'], 'logos');

}

/*
|--------------------------------------------------------------------------
| Cover
|--------------------------------------------------------------------------
*/

$data['cover_image'] = null;

if (!empty($_FILES['cover_image']['name'])) {

    $data['cover_image'] = $upload->upload($_FILES['cover_image'], 'covers');

}

/*
|--------------------------------------------------------------------------
| Gallery
|--------------------------------------------------------------------------
*/

$data['gallery'] = [];

if (!empty($_FILES['gallery']['name'][0])) {

    foreach ($_FILES['gallery']['tmp_name'] as $i => $tmp) {

        $data['gallery'][] = $upload->upload([

            'name' => $_FILES['gallery']['name'][$i],
            'type' => $_FILES['gallery']['type'][$i],
            'tmp_name' => $_FILES['gallery']['tmp_name'][$i],
            'error' => $_FILES['gallery']['error'][$i],
            'size' => $_FILES['gallery']['size'][$i]

        ], 'gallery');

    }

}

/*
|--------------------------------------------------------------------------
| Slug
|--------------------------------------------------------------------------
*/

$data['slug'] = strtolower(

    preg_replace(

        '/[^a-z0-9]+/',

        '-',

        $data['business_name']

    )

) . '-' . time();

/*
|--------------------------------------------------------------------------
| Coordinates
|--------------------------------------------------------------------------
*/

$data['latitude'] = null;
$data['longitude'] = null;

/*
|--------------------------------------------------------------------------
| Save
|--------------------------------------------------------------------------
*/

$service = new BusinessService($pdo);

$service->create($data);

unset($_SESSION['pending_business']);

$_SESSION['success'] = "Business submitted successfully.";

header("Location: dashboard.php");

exit;