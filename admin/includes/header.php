<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

$pageTitle = $pageTitle ?? 'Admin';

?>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | MTAA Admin</title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- Admin CSS -->

    <link
        rel="stylesheet"
        href="<?= url('assets/css/admin.css') ?>">

</head>

<body>

<div class="admin-wrapper">