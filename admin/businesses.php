<?php

include "admin-auth.php";
include "../includes/db.php";

$result =
$conn->query(
"
SELECT
businesses.*,
categories.name category_name

FROM businesses

LEFT JOIN categories
ON businesses.category_id =
categories.id

ORDER BY businesses.id DESC
"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Businesses</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>
Manage Businesses
</h2>

<table
class="table table-bordered">

<tr>

<th>ID</th>

<th>Name</th>

<th>Category</th>

<th>Status</th>

<th>Verified</th>

<th>Featured</th>

<th>Actions</th>

</tr>

<?php while(
$row =
$result->fetch_assoc()
){ ?>

<tr>

<td>
<?php echo $row["id"]; ?>
</td>

<td>
<?php echo $row["business_name"]; ?>
</td>

<td>
<?php echo $row["category_name"]; ?>
</td>

<td>
<?php echo $row["status"]; ?>
</td>

<td>
<?php echo $row["verified"]; ?>
</td>

<td>
<?php echo $row["featured"]; ?>
</td>

<td>

<a
href="approve-business.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">

Approve

</a>

<a
href="verify-business.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">

Verify

</a>

<a
href="feature-business.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Feature

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>