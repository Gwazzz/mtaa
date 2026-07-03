<?php

include "../includes/auth.php";
include "../includes/db.php";

$user_id =
$_SESSION["user_id"];

$stmt =
$conn->prepare(
"
SELECT *
FROM businesses
WHERE owner_id=?
ORDER BY id DESC
"
);

$stmt->bind_param(
"i",
$user_id
);

$stmt->execute();

$result =
$stmt->get_result();

?>

<!DOCTYPE html>

<html>

<head>

<title>My Businesses</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>
My Businesses
</h2>

<table
class="table table-bordered">

<tr>

<th>Logo
<td>

<a
href="gallery.php?business_id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Gallery

</a>

</td></th>

<th>Name
<td>

<a
href="gallery.php?business_id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Gallery

</a>

</td></th>

<th>City
<td>

<a
href="gallery.php?business_id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Gallery

</a>

</td></th>

<th>Status
<td>

<a
href="gallery.php?business_id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Gallery

</a>

</td></th>

<th>Views
<td>

<a
href="gallery.php?business_id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Gallery

</a>

</td></th>
<th>Gallery
<td>

<a
href="gallery.php?business_id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">

Gallery

</a>

</td></th>

</tr>

<?php while(
$row =
$result->fetch_assoc()
){ ?>

<tr>

<td>

<?php if($row["logo"]){ ?>

<img
src="../uploads/logos/<?php echo $row['logo']; ?>"
width="60">

<?php } ?>

</td>

<td>
<?php echo $row["business_name"]; ?>
</td>

<td>
<?php echo $row["city"]; ?>
</td>

<td>
<?php echo $row["status"]; ?>
</td>

<td>
<?php echo $row["views"]; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>