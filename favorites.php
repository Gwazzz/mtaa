<?php

session_start();

include "includes/db.php";
include "includes/header.php";

if(!isset($_SESSION["user_id"])){

    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$result = $conn->query("
SELECT
businesses.*
FROM favorites
LEFT JOIN businesses
ON favorites.business_id = businesses.id
WHERE favorites.user_id = $user_id
ORDER BY favorites.id DESC
");

?>

<div class='container mt-5'>

<h2>My Favorites</h2>

<?php while($row = $result->fetch_assoc()){ ?>

<div class='card mb-3 shadow'>

<div class='card-body'>

<h4>

<a href='business.php?slug=<?php echo $row["slug"]; ?>'>

<?php echo htmlspecialchars($row["business_name"]); ?>

</a>

</h4>

<p>

<?php echo htmlspecialchars($row["city"]); ?>

</p>

</div>

</div>

<?php } ?>

</div>

<?php include "includes/footer.php"; ?>