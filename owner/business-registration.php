<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: add-business.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Save the business information
|--------------------------------------------------------------------------
*/

$_SESSION['pending_business'] = [

    'category_id'   => (int)($_POST['category_id'] ?? 0),

    'business_name' => trim($_POST['business_name'] ?? ''),

    'description'   => trim($_POST['description'] ?? ''),

    'phone'         => trim($_POST['phone'] ?? ''),

    'whatsapp'      => trim($_POST['whatsapp'] ?? ''),

    'email'         => trim($_POST['email'] ?? ''),

    'website'       => trim($_POST['website'] ?? ''),

    'facebook'      => trim($_POST['facebook'] ?? ''),

    'instagram'     => trim($_POST['instagram'] ?? ''),

    'address'       => trim($_POST['address'] ?? ''),

    'county'        => trim($_POST['county'] ?? ''),

    'city'          => trim($_POST['city'] ?? ''),

    'area'          => trim($_POST['area'] ?? ''),

    'services'      => $_POST['services'] ?? [],

    'hours'         => $_POST['hours'] ?? [],

    'payments'      => $_POST['payments'] ?? [],

    'amenities'     => $_POST['amenities'] ?? []

];

/*
|--------------------------------------------------------------------------
| Already logged in?
|--------------------------------------------------------------------------
*/

if (isset($_SESSION['user_id'])) {

    header("Location: complete-registration.php");
    exit;

}

/*
|--------------------------------------------------------------------------
| Login first
|--------------------------------------------------------------------------
*/

header("Location: " . BASE_URL . "/auth/register.php");

exit;