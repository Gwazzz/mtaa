<?php

/**
 * MTAA Authentication
 */

if (!isLoggedIn()) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['role'] !== 'owner') {
    header("Location: ../index.php");
    exit;
}