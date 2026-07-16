<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/functions.php';

require_once __DIR__ . '/../app/Services/CategoryService.php';
require_once __DIR__ . '/../app/Services/SearchService.php';
require_once __DIR__ . '/../app/Services/BusinessService.php';
require_once __DIR__ . '/../app/Services/AdminService.php';
require_once __DIR__ . '/../app/Services/UploadService.php';
require_once __DIR__ . '/../app/Services/GalleryService.php';
require_once __DIR__ . '/../app/Services/StatisticsService.php';
require_once __DIR__ . '/../app/Services/LocationService.php';
require_once __DIR__ . '/../app/Core/BaseService.php';
require_once __DIR__ . '/../app/Services/SlugService.php';
require_once __DIR__ . '/../app/Services/UserService.php';

require_once __DIR__ . '/../auth/auth.php';
