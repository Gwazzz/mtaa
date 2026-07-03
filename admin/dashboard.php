<?php

include "admin-auth.php";
include "../includes/db.php";

$users =
$conn->query(
"SELECT COUNT(*) total FROM users"
)->fetch_assoc()["total"];

$businesses =
$conn->query(
"SELECT COUNT(*) total FROM businesses"
)->fetch_assoc()["total"];

$pending =
$conn->query(
"
SELECT COUNT(*) total
FROM businesses
WHERE status='pending'
"
)->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h1>
Admin Dashboard
</h1>

<div class="row mt-4">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h5>Total Users</h5>

<h2>
<?php echo $users; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h5>Total Businesses</h5>

<h2>
<?php echo $businesses; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h5>Pending Approval</h5>

<h2>
<?php echo $pending; ?>
</h2>

</div>

</div>

</div>

</div>

<div class="mt-5">

<a
href="businesses.php"
class="btn btn-primary">

Manage Businesses

</a>

<a
href="users.php"
class="btn btn-success">

Manage Users

</a>

</div>

</div>

</body>
</html>