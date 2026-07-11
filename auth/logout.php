<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/auth.php';

logoutUser();

header("Location: " . BASE_URL . "/auth/login.php");
exit;