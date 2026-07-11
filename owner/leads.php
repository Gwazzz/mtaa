<?php

require_once "../includes/bootstrap.php";
require_once "../includes/auth.php";

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT
        leads.*,
        businesses.business_name
    FROM leads
    INNER JOIN businesses
        ON leads.business_id = businesses.id
    WHERE businesses.owner_id = ?
    ORDER BY leads.id DESC
");

$stmt->execute([$user_id]);

$leads = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Customer Leads</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">Customer Leads</h2>

<?php if (empty($leads)): ?>

<div class="alert alert-info">

No customer leads yet.

</div>

<?php else: ?>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>Business</th>

<th>Name</th>

<th>Phone</th>

<th>Message</th>

</tr>

</thead>

<tbody>

<?php foreach ($leads as $row): ?>

<tr>

<td><?= htmlspecialchars($row['business_name']) ?></td>

<td><?= htmlspecialchars($row['name']) ?></td>

<td><?= htmlspecialchars($row['phone']) ?></td>

<td><?= nl2br(htmlspecialchars($row['message'])) ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php endif; ?>

</div>

</body>

</html>