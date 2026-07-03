<?php

include "admin-auth.php";
include "../includes/db.php";

$users =
$conn->query(
"
SELECT *
FROM users
ORDER BY id DESC
"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Users</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>
Manage Users
</h2>

<table
class="table table-bordered">

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>

</tr>

<?php while(
$user =
$users->fetch_assoc()
){ ?>

<tr>

<td>
<?php echo $user["id"]; ?>
</td>

<td>
<?php echo $user["fullname"]; ?>
</td>

<td>
<?php echo $user["email"]; ?>
</td>

<td>
<?php echo $user["role"]; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>