<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../app/Services/AuthService.php';

use App\Services\AuthService;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}

$fullname = trim($_POST['fullname']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

if (
    empty($fullname) ||
    empty($email) ||
    empty($phone) ||
    empty($password)
) {
    $_SESSION['error'] = "Please fill in all required fields.";
    header("Location: register.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Invalid email address.";
    header("Location: register.php");
    exit;
}

if ($password !== $confirm) {
    $_SESSION['error'] = "Passwords do not match.";
    header("Location: register.php");
    exit;
}

if (strlen($password) < 8) {
    $_SESSION['error'] = "Password must be at least 8 characters.";
    header("Location: register.php");
    exit;
}

$auth = new AuthService($pdo);

if ($auth->emailExists($email)) {
    $_SESSION['error'] = "Email already exists.";
    header("Location: register.php");
    exit;
}

$userId = $auth->register([
    'fullname' => $fullname,
    'email' => $email,
    'phone' => $phone,
    'password' => $password
]);

$user = $auth->findById($userId);

session_regenerate_id(true);

$_SESSION['user_id'] = $user['id'];
$_SESSION['fullname'] = $user['fullname'];
$_SESSION['role'] = $user['role'];

if (!empty($_SESSION['pending_business'])) {
    header("Location: ../owner/complete-registration.php");
    exit;
}

header("Location: ../owner/dashboard.php");
exit;