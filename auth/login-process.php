<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../app/Services/AuthService.php';
require_once __DIR__ . '/auth.php';

use App\Services\AuthService;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

try {

    $auth = new AuthService($pdo);

    $user = $auth->login($email, $password);

    

    loginUser($user);

    /*
    |--------------------------------------------------------------------------
    | Continue Business Registration
    |--------------------------------------------------------------------------
    */

    if (isset($_SESSION['pending_business'])) {

        header("Location: " . BASE_URL . "/owner/complete-registration.php");
exit;

    }

    /*
    |--------------------------------------------------------------------------
    | Redirect by Role
    |--------------------------------------------------------------------------
    */

    switch ($user['role']) {

        case 'admin':
            header("Location: admin/dashboard.php");
            break;

        case 'owner':
            header("Location: owner/dashboard.php");
            break;

        default:
            header("Location: dashboard.php");
            break;
    }

    exit;

} catch (Exception $e) {

    $_SESSION['error'] = $e->getMessage();

    header("Location: login.php");
    exit;
}