<?php

include 'includes/db.php';

$businessId =
(int)($_POST['business_id'] ?? 0);

$reviewerName =
trim($_POST['reviewer_name'] ?? '');

$rating =
(int)($_POST['rating'] ?? 0);

$reviewText =
trim($_POST['review_text'] ?? '');

if(
    $businessId <= 0 ||
    $rating < 1 ||
    $rating > 5
){
    die("Invalid review.");
}

$stmt = $conn->prepare(
"INSERT INTO reviews
(
business_id,
reviewer_name,
rating,
review_text
)
VALUES
(
?,
?,
?,
?
)"
);

$stmt->bind_param(
"isis",
$businessId,
$reviewerName,
$rating,
$reviewText
);

if($stmt->execute()){

header(
"Location: business.php?id="
. $businessId
);

exit();

}

echo "Failed to save review.";

?>