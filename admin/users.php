<?php

require_once "../includes/bootstrap.php";
require_once "admin-auth.php";

$stmt = $pdo->query("
    SELECT
        id,
        fullname,
        email,
        role,
        created_at
    FROM users
    ORDER BY id DESC
");

$users = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Manage Users</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Manage Users</h2>

<span class="badge bg-primary">

<?= count($users) ?> Users

</span>

</div>

<?php if (empty($users)): ?>

<div class="alert alert-info">

No users found.

</div>

<?php else: ?>

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Full Name</th>

<th>Email</th>

<th>Role</th>

<th>Joined</th>

</tr>

</thead>

<tbody>

<?php foreach ($users as $user): ?>

<tr>

<td><?= $user['id']; ?></td>

<td><?= htmlspecialchars($user['fullname']); ?></td>

<td><?= htmlspecialchars($user['email']); ?></td>

<td>

<?php

switch ($user['role']) {

    case 'admin':
        echo '<span class="badge bg-danger">Admin</span>';
        break;

    case 'owner':
        echo '<span class="badge bg-success">Business Owner</span>';
        break;

    default:
        echo '<span class="badge bg-secondary">User</span>';

}

?>

</td>

<td>

<?= !empty($user['created_at'])
    ? date('d M Y', strtotime($user['created_at']))
    : '-'; ?>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php endif; ?>

</div>

</body>

</html>