<?php
/**
 * =========================================================
 * MTAA DIRECTORY
 * Configuration File
 * =========================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| Timezone
|--------------------------------------------------------------------------
*/

date_default_timezone_set('Africa/Nairobi');

/*
|--------------------------------------------------------------------------
| Site Settings
|--------------------------------------------------------------------------
*/

define('SITE_NAME', 'MTAA');

/*
|--------------------------------------------------------------------------
| Base URL
|--------------------------------------------------------------------------
| Change this ONLY when moving the website.
|
| Localhost:
| http://localhost/mtaa
|
| Live:
| https://yourdomain.com
|--------------------------------------------------------------------------
*/

define('BASE_URL', 'http://localhost/mtaa');

/*
|--------------------------------------------------------------------------
| Upload Paths (Filesystem)
|--------------------------------------------------------------------------
*/

define('UPLOAD_LOGOS', __DIR__ . '/../uploads/logos/');
define('UPLOAD_COVERS', __DIR__ . '/../uploads/covers/');
define('UPLOAD_GALLERY', __DIR__ . '/../uploads/gallery/');

/*
|--------------------------------------------------------------------------
| Upload URLs (Browser)
|--------------------------------------------------------------------------
*/

define('UPLOAD_LOGOS_URL', BASE_URL . '/uploads/logos/');
define('UPLOAD_COVERS_URL', BASE_URL . '/uploads/covers/');
define('UPLOAD_GALLERY_URL', BASE_URL . '/uploads/gallery/');

/*
|--------------------------------------------------------------------------
| Default Images
|--------------------------------------------------------------------------
*/

define('DEFAULT_LOGO', BASE_URL . '/assets/images/default-business.png');
define('DEFAULT_COVER', BASE_URL . '/assets/images/default-cover.jpg');

/*
|--------------------------------------------------------------------------
| Error Reporting
|--------------------------------------------------------------------------
| During development:
*/

error_reporting(E_ALL);
ini_set('display_errors', 1);

/*
|--------------------------------------------------------------------------
| Production
|--------------------------------------------------------------------------
| When the site goes live, use:
|
| error_reporting(0);
| ini_set('display_errors', 0);
|--------------------------------------------------------------------------
*/