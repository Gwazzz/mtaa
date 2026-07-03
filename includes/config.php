<?php

/**
 * ---------------------------------------------------------
 * MTAA Configuration
 * ---------------------------------------------------------
 */

define('SITE_NAME', 'MTAA');

define('SITE_TAGLINE', 'Find Trusted Businesses');

define('SITE_URL', 'http://localhost/mtaa');

define('BASE_URL', SITE_URL);

define('COUNTRY', 'Kenya');

define('DEFAULT_CITY', 'Nairobi');

/*
|--------------------------------------------------------------------------
| Upload Directories
|--------------------------------------------------------------------------
*/

define('LOGO_UPLOAD_PATH', __DIR__ . '/../uploads/logos/');
define('COVER_UPLOAD_PATH', __DIR__ . '/../uploads/covers/');
define('GALLERY_UPLOAD_PATH', __DIR__ . '/../uploads/gallery/');

/*
|--------------------------------------------------------------------------
| Upload URLs
|--------------------------------------------------------------------------
*/

define('LOGO_UPLOAD_URL', BASE_URL . '/uploads/logos/');
define('COVER_UPLOAD_URL', BASE_URL . '/uploads/covers/');
define('GALLERY_UPLOAD_URL', BASE_URL . '/uploads/gallery/');