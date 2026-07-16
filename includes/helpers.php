<?php

/**
 * -------------------------------------------------------
 * MTAA Helper Functions
 * -------------------------------------------------------
 */

/**
 * Escape HTML output
 */
function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Build URL
 */
function url($path = '')
{
    return BASE_URL . ($path ? '/' . ltrim($path, '/') : '');
}

/**
 * Redirect
 */
function redirect($url)
{
    header("Location: " . $url);
    exit;
}

/**
 * Generate SEO-friendly slug
 */
function slugify($text)
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);

    return trim($text, '-');
}

/**
 * Check if request is POST
 */
function isPost()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Check if request is GET
 */
function isGet()
{
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Format phone number
 */
function formatPhone($phone)
{
    return preg_replace('/\D/', '', $phone);
}

/**
 * Get current URL
 */
function currentUrl()
{
    return strtok($_SERVER['REQUEST_URI'], '?');
}

/**
 * Go back
 */
function back()
{
    if (isset($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }

    redirect(BASE_URL);
}

/**
 * Flash message
 */
function setFlash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Display flash message
 */
/**
 * Store flash message
 */


/**
 * Retrieve flash message once
 */
function getFlash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];

    unset($_SESSION['flash']);

    return $flash;
}
function dashboardUrl(): string
{
    if (empty($_SESSION['user'])) {
        return url('login.php');
    }

    $role = $_SESSION['user']['role'] ?? 'user';

    switch ($role) {
        case 'admin':
            return url('admin/index.php');

        case 'owner':
            return url('dashboard.php');

        default:
            return url('dashboard.php');
    }
}
/**
 * Bootstrap status badge
 */
function statusBadge(string $status): string
{
    $status = strtolower($status);

    $class = match ($status) {

        'active',
        'approved'  => 'success',

        'pending'   => 'warning',

        'inactive',
        'rejected',
        'suspended' => 'danger',

        default     => 'secondary'
    };

    return sprintf(
        '<span class="badge bg-%s">%s</span>',
        $class,
        ucfirst($status)
    );
}
/*
|--------------------------------------------------------------------------
| Role Badge
|--------------------------------------------------------------------------
*/

function roleBadge(string $role): string
{
    switch ($role) {

        case 'admin':
            return '<span class="badge bg-danger">Admin</span>';

        case 'owner':
            return '<span class="badge bg-primary">Owner</span>';

        case 'user':
            return '<span class="badge bg-secondary">User</span>';

        default:
            return '<span class="badge bg-dark">Unknown</span>';
    }
}