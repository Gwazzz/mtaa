<?php

/**
 * ======================================================
 * MTAA DIRECTORY
 * Common Functions
 * ======================================================
 */

require_once __DIR__ . '/config.php';

/*
|--------------------------------------------------------------------------
| Generate Full URL
|--------------------------------------------------------------------------
*/

function url($path = '')
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

function redirect($path)
{
    header("Location: " . url($path));
    exit;
}

/*
|--------------------------------------------------------------------------
| Escape Output
|--------------------------------------------------------------------------
*/

function e($string)
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/*
|--------------------------------------------------------------------------
| Create Slug
|--------------------------------------------------------------------------
*/

function slugify($text)
{
    $text = strtolower(trim($text));

    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);

    $text = preg_replace('/[\s-]+/', '-', $text);

    return trim($text, '-');
}

/*
|--------------------------------------------------------------------------
| Login Checks
|--------------------------------------------------------------------------
*/

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['role']) &&
           $_SESSION['role'] === 'admin';
}

function isOwner()
{
    return isset($_SESSION['role']) &&
           $_SESSION['role'] === 'owner';
}

/*
|--------------------------------------------------------------------------
| Require Login
|--------------------------------------------------------------------------
*/

function requireLogin()
{
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

/*
|--------------------------------------------------------------------------
| Business URL
|--------------------------------------------------------------------------
*/

function businessUrl($slug)
{
    return url('business/' . $slug);
}

/*
|--------------------------------------------------------------------------
| Category URL
|--------------------------------------------------------------------------
*/

function categoryUrl($slug)
{
    return url('category/' . $slug);
}

/*
|--------------------------------------------------------------------------
| City URL
|--------------------------------------------------------------------------
*/

function cityUrl($city)
{
    return url('city/' . urlencode(strtolower($city)));
}

/*
|--------------------------------------------------------------------------
| Upload Image
|--------------------------------------------------------------------------
*/

function uploadImage($file, $destination)
{
    if (
        empty($file['name']) ||
        $file['error'] !== UPLOAD_ERR_OK
    ) {
        return null;
    }

    $extension = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($extension, $allowed)) {
        return null;
    }

    $filename = uniqid() . '.' . $extension;

    move_uploaded_file(
        $file['tmp_name'],
        $destination . $filename
    );

    return $filename;
}

/*
|--------------------------------------------------------------------------
| Get Site Setting
|--------------------------------------------------------------------------
*/

function getSetting($conn, $field)
{
    $allowed = [
        'site_name',
        'site_email',
        'site_phone',
        'site_logo',
        'facebook',
        'instagram',
        'twitter',
        'youtube'
    ];

    if (!in_array($field, $allowed)) {
        return null;
    }

    $result = $conn->query("SELECT * FROM settings LIMIT 1");

    if (!$result || $result->num_rows === 0) {
        return null;
    }

    $settings = $result->fetch_assoc();

    return $settings[$field] ?? null;
}

/*
|--------------------------------------------------------------------------
| Active Menu
|--------------------------------------------------------------------------
*/

function activeMenu($page)
{
    return basename($_SERVER['PHP_SELF']) === $page
        ? 'active'
        : '';
}