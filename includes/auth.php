<?php

/**
 * MTAA Authentication
 */

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        redirect(BASE_URL . '/login.php');
    }
}

function logout()
{
    session_destroy();

    redirect(BASE_URL);
}