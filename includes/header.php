<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= SITE_NAME ?></title>

    <meta name="description" content="Find trusted local businesses in your area.">

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Custom CSS -->

    <link rel="stylesheet"
          href="<?= url('assets/css/style.css'); ?>">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">

    <div class="container">

        <a class="navbar-brand fw-bold text-success"
           href="<?= url(); ?>">

            <?= SITE_NAME ?>

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbar">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">

                    <a class="nav-link <?= activeMenu('index.php'); ?>"
                       href="<?= url(); ?>">

                        Home

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="<?= url('search.php'); ?>">

                        Browse Businesses

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="<?= url('category.php'); ?>">

                        Categories

                    </a>

                </li>

            </ul>

            <ul class="navbar-nav ms-auto">

                <?php if (!isLoggedIn()) : ?>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="<?= url('login.php'); ?>">

                            Login

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="btn btn-success ms-lg-2"
                           href="<?= url('register.php'); ?>">

                            Register

                        </a>

                    </li>

                <?php else : ?>

                    <?php if (isAdmin()) : ?>

                        <li class="nav-item">

                            <a class="nav-link"
                               href="<?= url('admin/dashboard.php'); ?>">

                                Admin Dashboard

                            </a>

                        </li>

                    <?php elseif (isOwner()) : ?>

                        <li class="nav-item">

                            <a class="nav-link"
                               href="<?= url('owner/dashboard.php'); ?>">

                                Owner Dashboard

                            </a>

                        </li>

                    <?php endif; ?>

                    <li class="nav-item">

                        <a class="nav-link text-danger"
                           href="<?= url('logout.php'); ?>">

                            Logout

                        </a>

                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>

<div class="container py-4">