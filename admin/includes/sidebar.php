<?php

$current = basename($_SERVER['PHP_SELF']);

$menu = [

    [
        'title' => 'Dashboard',
        'icon'  => 'bi-speedometer2',
        'url'   => BASE_URL . '/admin/dashboard.php',
        'pages' => ['dashboard.php']
    ],

    [
        'title' => 'Businesses',
        'icon'  => 'bi-building',
        'url'   => BASE_URL . '/admin/businesses/index.php',
        'pages' => [
            'index.php',
            'pending.php',
            'approved.php',
            'rejected.php',
            'suspended.php'
        ]
    ],

    [
        'title' => 'Categories',
        'icon'  => 'bi-grid',
        'url'   => BASE_URL . '/admin/categories/index.php',
        'pages' => [
            'index.php',
            'create.php',
            'edit.php'
        ]
    ],

    [
        'title' => 'Users',
        'icon'  => 'bi-people',
        'url'   => BASE_URL . '/admin/users/index.php',
        'pages' => [
            'index.php'
        ]
    ],

    [
        'title' => 'Locations',
        'icon'  => 'bi-geo-alt',
        'url'   => BASE_URL . '/admin/locations/index.php',
        'pages' => [
            'index.php'
        ]
    ],

    [
        'title' => 'Reviews',
        'icon'  => 'bi-star',
        'url'   => BASE_URL . '/admin/reviews/index.php',
        'pages' => [
            'index.php'
        ]
    ],

    [
        'title' => 'Reports',
        'icon'  => 'bi-bar-chart',
        'url'   => BASE_URL . '/admin/reports/index.php',
        'pages' => [
            'index.php'
        ]
    ],

    [
        'title' => 'Settings',
        'icon'  => 'bi-gear',
        'url'   => BASE_URL . '/admin/settings/index.php',
        'pages' => [
            'index.php'
        ]
    ]

];

?>

<aside class="sidebar">

    <div class="sidebar-header">

        <h3>MTAA</h3>

        <small class="text-light">
            Admin Panel
        </small>

    </div>

    <ul>

        <?php foreach ($menu as $item): ?>

            <?php
            $active = in_array($current, $item['pages']) ? 'active' : '';
            ?>

            <li>

                <a
                    href="<?= $item['url'] ?>"
                    class="<?= $active ?>">

                    <i class="bi <?= $item['icon'] ?>"></i>

                    <span class="ms-2">

                        <?= e($item['title']) ?>

                    </span>

                </a>

            </li>

        <?php endforeach; ?>

        <hr class="text-secondary">

        <li>

            <a href="<?= BASE_URL ?>/owner/dashboard.php">

                <i class="bi bi-person-workspace"></i>

                <span class="ms-2">

                    Owner Dashboard

                </span>

            </a>

        </li>

        <li>

            <a href="<?= BASE_URL ?>/auth/logout.php">

                <i class="bi bi-box-arrow-right"></i>

                <span class="ms-2">

                    Logout

                </span>

            </a>

        </li>

    </ul>

</aside>

<div class="main-content">

    <div class="topbar">

        <div>

            <h4 class="mb-0">

                <?= e($pageTitle) ?>

            </h4>

        </div>

        <div>

            <strong>

                <?= e($_SESSION['fullname'] ?? 'Administrator') ?>

            </strong>

            <br>

            <small class="text-muted">

                <?= ucfirst($_SESSION['role'] ?? 'Admin') ?>

            </small>

        </div>

    </div>

    <div class="page-content">