<?php

include "admin-auth.php";
include "../includes/db.php";

$id =
(int)$_GET["id"];

$stmt =
$conn->prepare(
"
UPDATE businesses
SET status='approved'
WHERE id=?
"
);

$stmt->bind_param(
"i",
$id
);

$stmt->execute();

header(
"Location: businesses.php"
);

exit();