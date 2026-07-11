<?php

require_once 'includes/bootstrap.php';

$_SESSION['success'] =
"Thank you for contacting us. We will respond shortly.";

header("Location: contact.php");

exit;