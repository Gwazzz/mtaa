<?php

/**
 * ----------------------------------------------------
 * MTAA Configuration
 * ----------------------------------------------------
 */

// Detect local or live server
$isLocal = in_array($_SERVER['HTTP_HOST'], [
    'localhost',
    '127.0.0.1'
]);

if ($isLocal) {

    define('SITE_URL', 'http://localhost/mtaa');

} else {

    define('SITE_URL', 'https://mtaa.co.ke');   // Change to your real domain

}

define('BASE_URL', SITE_URL);

define('SITE_NAME', 'MTAA');
define('SITE_TAGLINE', 'Find Trusted Businesses in Kenya');

date_default_timezone_set('Africa/Nairobi');