<?php

include 'includes/db.php';

$fullname = trim($_POST['fullname']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

if($password !== $confirm){
    die("Passwords do not match.");
}

$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$stmt = $conn->prepare(
"INSERT INTO users
(fullname,email,phone,password)
VALUES (?,?,?,?)"
);

$stmt->bind_param(
"ssss",
$fullname,
$email,
$phone,
$hashedPassword
);

if($stmt->execute()){

    header("Location: login.php");

}else{

    echo "Registration failed.";

}

$stmt->close();
$conn->close();
?>