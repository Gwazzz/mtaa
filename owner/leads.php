<?php

include "../includes/auth.php";
include "../includes/db.php";

$user_id =
$_SESSION["user_id"];

$result =
$conn->query(
"
SELECT

leads.*,
businesses.business_name

FROM leads

LEFT JOIN businesses
ON leads.business_id =
businesses.id

WHERE businesses.owner_id =
$user_id

ORDER BY leads.id DESC
"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Leads</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>
Customer Leads
</h2>

<table
class="table table-bordered">

<tr>

<th>Business</th>
<th>Name</th>
<th>Phone</th>
<th>Message</th>

</tr>

<?php while(
$row =
$result->fetch_assoc()
){ ?>

<tr>

<td>
<?php echo $row["business_name"]; ?>
</td>

<td>
<?php echo $row["name"]; ?>
</td>

<td>
<?php echo $row["phone"]; ?>
</td>

<td>
<?php echo $row["message"]; ?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>