<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1">

<title><?= e($pageTitle ?? 'MTAA - Find Trusted Businesses'); ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@600;700;800&display=swap"
      rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<!-- Leaflet -->
<link rel="stylesheet"
      href="https://unpkg.com/leaflet/dist/leaflet.css">

<!-- MTAA Styles -->
<link rel="stylesheet" href="<?= url('assets/css/base.css'); ?>">
<link rel="stylesheet" href="<?= url('assets/css/style.css'); ?>">
<link rel="stylesheet" href="<?= url('assets/css/hero.css'); ?>">

</head>

<body>

<?php include __DIR__ . '/../components/navbar.php'; ?>