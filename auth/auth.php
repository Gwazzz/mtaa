<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function loginUser(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
}

function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
	session_regenerate_id(true);
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

function currentUserRole(): ?string
{
    return $_SESSION['role'] ?? null;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {

        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];

        header("Location: " . BASE_URL . "/login.php");

        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();

    if (currentUserRole() !== $role) {

        http_response_code(403);

        exit('Access denied.');
    }
}
/**

/**
 * Require Administrator access
 */
function requireAdmin(): void
{
    requireRole('admin');
}

/**
 * Check if current user is an administrator
 */
function isAdmin(): bool
{
    return currentUserRole() === 'admin';
}

/**
 * Check if current user is a business owner
 */
function isOwner(): bool
{
    return currentUserRole() === 'owner';
}

/**
 * Current user's full name
 */
function currentUserName(): ?string
{
    return $_SESSION['fullname'] ?? null;
}

/**
 * Current user's email
 */
function currentUserEmail(): ?string
{
    return $_SESSION['email'] ?? null;
}