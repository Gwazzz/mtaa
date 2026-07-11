<?php

require_once "../includes/bootstrap.php";
require_once "../includes/auth.php";

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM businesses
    WHERE owner_id = ?
    ORDER BY id DESC
");

$stmt->execute([$user_id]);

$businesses = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>My Businesses</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">My Businesses</h2>

<?php if (empty($businesses)): ?>

<div class="alert alert-info">

You haven't added any businesses yet.

</div>

<a href="add-business.php" class="btn btn-primary">

Add Your First Business

</a>

<?php else: ?>

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>Logo</th>

<th>Business</th>

<th>City</th>

<th>Status</th>

<th>Views</th>

<th width="180">Actions</th>

</tr>

</thead>

<tbody>

<?php foreach ($businesses as $row): ?>

<tr>

<td>

<?php if (!empty($row['logo'])): ?>

<img
src="../uploads/logos/<?= htmlspecialchars($row['logo']) ?>"
width="60"
class="rounded">

<?php else: ?>

<span class="text-muted">No Logo</span>

<?php endif; ?>

</td>

<td>

<?= htmlspecialchars($row['business_name']) ?>

</td>

<td>

<?= htmlspecialchars($row['city']) ?>

</td>

<td>

<span class="badge bg-<?=
$row['status'] == 'approved'
? 'success'
: ($row['status'] == 'pending'
? 'warning text-dark'
: 'secondary')
?>">

<?= ucfirst(htmlspecialchars($row['status'])) ?>

</span>

</td>

<td>

<?= number_format($row['views']) ?>

</td>

<td>

<a
href="gallery.php?business_id=<?= $row['id'] ?>"
class="btn btn-primary btn-sm">

Gallery

</a>

<a
href="edit-business.php?id=<?= $row['id'] ?>"
class="btn btn-warning btn-sm">

Edit

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php endif; ?>

</div>

</body>

</html>