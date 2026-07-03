<?php

include "../includes/auth.php";
include "../includes/db.php";

?>

<!DOCTYPE html>

<html>

<head>

<title>Owner Dashboard</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>
Business Owner Dashboard
</h2>

<div class="row mt-4">

<div class="col-md-4">

<a
href="add-business.php"
class="btn btn-warning w-100 p-4">

Add Business

</a>

</div>

<div class="col-md-4">

<a
href="my-businesses.php"
class="btn btn-primary w-100 p-4">

My Businesses

</a>

</div>

<div class="col-md-4">

<a
href="leads.php"
class="btn btn-success w-100 p-4">

View Leads

</a>

</div>

</div>

</div>

</body>

</html>